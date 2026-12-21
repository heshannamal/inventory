<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\OrderReturnProof;
use App\Services\OrderReturnService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class OrderReturnApiController extends Controller
{
    public const MAX_PROOFS_PER_RETURN = 8;

    /**
     * GET /v1/orders/{orderId}/returns
     * List returnable items and existing RMA requests for a customer's order.
     */
    public function index(Request $request, $orderId)
    {
        $user = auth()->user();

        $order = Order::with([
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'returns.items.subProduct',
            'returns.items.sizeDetail',
            'returns.items.colorDetail',
            'returns.returnShippingLabel.uspsProfile',
            'returns.transactions',
            'returns.proofs',
        ])
            ->where('id', (int) $orderId)
            ->where('user_id', $user->id)
            ->first();

        if (!$order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Order not found.',
            ], 404);
        }

        $pendingByItem = OrderReturnService::getPendingOnlineReturnQuantities($order->id);

        $items = $order->orderItems->map(function ($oi) use ($pendingByItem) {
            $returned = (int) ($oi->returned_quantity ?? 0);
            $pending = (int) ($pendingByItem[$oi->id] ?? 0);
            $available = max(0, (int) $oi->quantity - $returned - $pending);

            return [
                'order_item_id' => $oi->id,
                'product_id' => $oi->product_id,
                'sub_product_id' => $oi->sub_product_id,
                'product_name' => $oi->subProduct->product_name ?? 'Product',
                'size' => $oi->sizeDetail->size_name ?? null,
                'color' => $oi->colorDetail->color_name ?? null,
                'quantity' => (int) $oi->quantity,
                'returned_quantity' => $returned,
                'pending_rma_quantity' => $pending,
                'available_to_return' => $available,
                'unit_price' => round((float) $oi->unit_price, 2),
                'total_price' => round((float) $oi->total_price, 2),
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'order' => [
                'id' => $order->id,
                'order_no' => sprintf('%04d', $order->id),
                'invoice_total' => round((float) $order->invoice_total, 2),
                'sales_tax' => round((float) $order->sales_tax, 2),
                'sales_tax_rate' => OrderReturnService::resolveOrderTaxRate($order),
                'return_status' => $order->return_status ?? 'none',
                'refunded_amount' => round((float) ($order->refunded_amount ?? 0), 2),
                'net_invoice_total' => (float) $order->net_invoice_total,
            ],
            'reasons' => OrderReturnService::REASONS,
            'items' => $items,
            'returns' => $order->returns->map(fn (OrderReturn $ret) => $this->formatReturn($ret))->values(),
        ]);
    }

    /**
     * POST /v1/orders/{orderId}/returns
     * Customer submits a new Online RMA request (optionally with multipart proof files).
     */
    public function store(Request $request, $orderId)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'returned_items' => 'required|array|min:1',
            'returned_items.*.order_item_id' => 'required|integer',
            'returned_items.*.quantity' => 'required|integer|min:1',
            'returned_items.*.reason' => 'nullable|string|max:100',
            'customer_notes' => 'nullable|string|max:1000',
            'proof_caption' => 'nullable|string|max:255',
            'proofs' => 'nullable|array|max:5',
            'proofs.*' => 'file|mimes:jpg,jpeg,png,webp,gif,pdf|max:5120',
        ]);

        try {
            $orderReturn = OrderReturnService::createOnlineRmaRequest(
                (int) $orderId,
                [
                    'returned_items' => $validated['returned_items'],
                    'customer_notes' => $validated['customer_notes'] ?? null,
                    'enforce_owner_user_id' => $user->id,
                ],
                $user,
                false
            );

            $uploadedFiles = $this->extractUploadedProofs($request);
            if (!empty($uploadedFiles)) {
                $caption = isset($validated['proof_caption']) && trim((string) $validated['proof_caption']) !== ''
                    ? trim((string) $validated['proof_caption'])
                    : null;

                $this->storeProofFiles($orderReturn, $uploadedFiles, $user->id, $caption);
            }

            // Dispatch RMA confirmation to customer + CC internal returns admins
            try {
                email_Notify()->sendEmailFromTemplate('key_email_online_rma_requested', [
                    'orderReturnId' => $orderReturn->id,
                    'additional_cc' => email_Notify()->getOnlineReturnAdminEmails(),
                ]);
            } catch (\Throwable $mailErr) {
                Log::warning('Failed sending online RMA requested email for #' . $orderReturn->id . ': ' . $mailErr->getMessage());
            }

            return response()->json([
                'status' => 'success',
                'message' => "Return request {$orderReturn->return_no} submitted successfully.",
                'data' => $this->formatReturn($orderReturn->fresh([
                    'items.subProduct',
                    'items.sizeDetail',
                    'items.colorDetail',
                    'returnShippingLabel.uspsProfile',
                    'transactions',
                    'proofs',
                ])),
            ], 201);
        } catch (\DomainException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Online RMA submission failed for Order #' . $orderId . ': ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to submit return request right now. Please try again.',
            ], 500);
        }
    }

    /**
     * GET /v1/orders/returns/{returnId}
     * View full details, status timeline, tracking, proofs, and downloadable return label URL for a customer's RMA.
     */
    public function show(Request $request, $returnId)
    {
        $user = auth()->user();

        $orderReturn = OrderReturn::with([
            'order',
            'items.subProduct',
            'items.sizeDetail',
            'items.colorDetail',
            'returnShippingLabel.uspsProfile',
            'transactions',
            'proofs',
        ])->find((int) $returnId);

        if (!$orderReturn || (int) ($orderReturn->user_id ?: ($orderReturn->order->user_id ?? 0)) !== (int) $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Return request not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $this->formatReturn($orderReturn),
        ]);
    }

    /**
     * POST /v1/orders/returns/{returnId}/proofs
     * Customer uploads additional proof photos/PDFs to an open (requested|approved) RMA.
     */
    public function uploadProofs(Request $request, $returnId)
    {
        $user = auth()->user();

        $orderReturn = OrderReturn::with(['order', 'proofs'])->find((int) $returnId);

        if (!$orderReturn || (int) ($orderReturn->user_id ?: ($orderReturn->order->user_id ?? 0)) !== (int) $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Return request not found.',
            ], 404);
        }

        if (!in_array($orderReturn->status, ['requested', 'approved'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Proof uploads are only available while your return is pending review or approved.',
            ], 422);
        }

        $validated = $request->validate([
            'proofs' => 'required|array|min:1|max:5',
            'proofs.*' => 'required|file|mimes:jpg,jpeg,png,webp,gif,pdf|max:5120',
            'proof_caption' => 'nullable|string|max:255',
        ]);

        $files = $this->extractUploadedProofs($request);
        if (empty($files)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please attach at least one valid photo or PDF proof file.',
            ], 422);
        }

        $existingCount = $orderReturn->proofs->count();
        if ($existingCount + count($files) > self::MAX_PROOFS_PER_RETURN) {
            $remaining = max(0, self::MAX_PROOFS_PER_RETURN - $existingCount);

            return response()->json([
                'status' => 'error',
                'message' => $remaining > 0
                    ? "You can upload up to {$remaining} more proof " . ($remaining === 1 ? 'file' : 'files') . ' for this return.'
                    : 'Maximum proof upload limit (' . self::MAX_PROOFS_PER_RETURN . ' files) reached for this return.',
            ], 422);
        }

        try {
            $caption = isset($validated['proof_caption']) && trim((string) $validated['proof_caption']) !== ''
                ? trim((string) $validated['proof_caption'])
                : null;

            $this->storeProofFiles($orderReturn, $files, $user->id, $caption);

            return response()->json([
                'status' => 'success',
                'message' => count($files) === 1
                    ? 'Proof file uploaded successfully.'
                    : count($files) . ' proof files uploaded successfully.',
                'data' => $this->formatReturn($orderReturn->fresh([
                    'items.subProduct',
                    'items.sizeDetail',
                    'items.colorDetail',
                    'returnShippingLabel.uspsProfile',
                    'transactions',
                    'proofs',
                ])),
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Online RMA proof upload failed for RMA #' . $orderReturn->id . ': ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Unable to save proof files right now. Please try again.',
            ], 500);
        }
    }

    /**
     * GET /v1/orders/returns/{returnId}/proofs/{proofId}
     * Authenticated customer streams or downloads a proof file attached to their RMA.
     */
    public function viewProof(Request $request, $returnId, $proofId)
    {
        $user = auth()->user();

        $orderReturn = OrderReturn::with('order')->find((int) $returnId);
        if (!$orderReturn || (int) ($orderReturn->user_id ?: ($orderReturn->order->user_id ?? 0)) !== (int) $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Return request not found.',
            ], 404);
        }

        $proof = OrderReturnProof::where('order_return_id', $orderReturn->id)
            ->where('id', (int) $proofId)
            ->first();

        if (!$proof) {
            return response()->json([
                'status' => 'error',
                'message' => 'Proof file not found.',
            ], 404);
        }

        $disk = Storage::disk($proof->disk ?: 'local');
        if (!$disk->exists($proof->path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Proof file is missing from storage.',
            ], 404);
        }

        $fullPath = $disk->path($proof->path);
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $proof->original_name) ?: 'return-proof';
        $download = filter_var($request->query('download', false), FILTER_VALIDATE_BOOLEAN);

        if ($download) {
            return response()->download($fullPath, $safeName, [
                'Content-Type' => $proof->mime_type ?: 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return response()->file($fullPath, [
            'Content-Type' => $proof->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $safeName . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * POST /v1/orders/returns/{returnId}/cancel
     * Customer cancels an open RMA prior to warehouse receipt.
     */
    public function cancel(Request $request, $returnId)
    {
        $user = auth()->user();

        try {
            $orderReturn = OrderReturnService::cancelOnlineRma(
                (int) $returnId,
                $user,
                $request->input('reason'),
                $user->id
            );

            return response()->json([
                'status' => 'success',
                'message' => "Return request {$orderReturn->return_no} has been cancelled.",
                'data' => $this->formatReturn($orderReturn->fresh([
                    'items.subProduct',
                    'items.sizeDetail',
                    'items.colorDetail',
                    'returnShippingLabel.uspsProfile',
                    'transactions',
                    'proofs',
                ])),
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * @return array<int, UploadedFile>
     */
    protected function extractUploadedProofs(Request $request): array
    {
        $rawFiles = $request->file('proofs', []);
        if ($rawFiles instanceof UploadedFile) {
            $rawFiles = [$rawFiles];
        }

        if (!is_array($rawFiles)) {
            return [];
        }

        return array_values(array_filter(
            $rawFiles,
            fn ($file) => $file instanceof UploadedFile && $file->isValid()
        ));
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    protected function storeProofFiles(OrderReturn $orderReturn, array $files, ?int $userId, ?string $caption = null): void
    {
        $disk = 'local';
        $directory = 'order-returns/' . $orderReturn->id . '/proofs';

        foreach ($files as $file) {
            $ext = strtolower((string) ($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin'));
            $safeExt = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'bin';
            $storedName = Str::uuid()->toString() . '.' . $safeExt;
            $storedPath = $file->storeAs($directory, $storedName, $disk);

            if ($storedPath === false) {
                throw new \RuntimeException('Failed to store return proof file.');
            }

            OrderReturnProof::create([
                'order_return_id' => $orderReturn->id,
                'uploaded_by' => $userId,
                'original_name' => mb_substr((string) ($file->getClientOriginalName() ?: $storedName), 0, 255),
                'mime_type' => mb_substr((string) ($file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream'), 0, 100),
                'file_size' => (int) ($file->getSize() ?: 0),
                'disk' => $disk,
                'path' => $storedPath,
                'caption' => $caption,
            ]);
        }
    }

    protected function formatReturn(OrderReturn $ret): array
    {
        $label = $ret->returnShippingLabel;
        $labelDownloadUrl = null;
        if ($label && $label->uspsProfile && !empty($label->uspsProfile->label_path) && Route::has('returns.label.customer-download')) {
            $labelDownloadUrl = URL::signedRoute('returns.label.customer-download', ['id' => $ret->id]);
        }

        $trackingNo = $ret->tracking_number ?: ($label->tracking_number ?? null);
        $proofs = $ret->relationLoaded('proofs') ? $ret->proofs : $ret->proofs()->get();

        return [
            'id' => $ret->id,
            'return_no' => $ret->return_no,
            'order_id' => $ret->order_id,
            'order_no' => sprintf('%04d', $ret->order_id),
            'channel' => $ret->channel,
            'return_type' => $ret->return_type,
            'status' => $ret->status,
            'status_label' => OrderReturnService::ONLINE_STATUS_LABELS[$ret->status] ?? ucfirst((string) $ret->status),
            'returned_sub_total' => round((float) $ret->returned_sub_total, 2),
            'returned_discount' => round((float) $ret->returned_discount, 2),
            'returned_tax' => round((float) $ret->returned_tax, 2),
            'sales_tax_rate' => round((float) ($ret->sales_tax_rate ?? 0), 4),
            'return_credit_total' => round((float) $ret->return_credit_total, 2),
            'refunded_amount' => round((float) $ret->refunded_amount, 2),
            'return_shipping_fee' => round((float) ($ret->return_shipping_fee ?? 0), 2),
            'carrier' => $ret->carrier ?: ($label->carrier ?? null),
            'tracking_number' => $trackingNo,
            'tracking_url' => $label->tracking_url ?? ($trackingNo ? 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . urlencode($trackingNo) : null),
            'return_label_download_url' => $labelDownloadUrl,
            'customer_notes' => $ret->customer_notes,
            'rejection_reason' => $ret->rejection_reason,
            'created_at' => optional($ret->created_at)->toIso8601String(),
            'approved_at' => optional($ret->approved_at)->toIso8601String(),
            'received_at' => optional($ret->received_at)->toIso8601String(),
            'completed_at' => optional($ret->completed_at)->toIso8601String(),
            'proofs_count' => $proofs->count(),
            'proofs' => $proofs->map(function (OrderReturnProof $proof) {
                return [
                    'id' => $proof->id,
                    'original_name' => $proof->original_name,
                    'mime_type' => $proof->mime_type,
                    'is_image' => $proof->isImage(),
                    'file_size' => (int) $proof->file_size,
                    'formatted_size' => $proof->formattedSize(),
                    'caption' => $proof->caption,
                    'created_at' => optional($proof->created_at)->toIso8601String(),
                    'created_at_formatted' => optional($proof->created_at)->format('M d, Y'),
                ];
            })->values(),
            'items' => $ret->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'order_item_id' => $item->order_item_id,
                    'product_name' => $item->subProduct->product_name ?? 'Product',
                    'size' => $item->sizeDetail->size_name ?? null,
                    'color' => $item->colorDetail->color_name ?? null,
                    'quantity' => (int) $item->quantity,
                    'inspected_quantity' => $item->inspected_quantity !== null ? (int) $item->inspected_quantity : null,
                    'unit_price' => round((float) $item->unit_price, 2),
                    'prorated_discount' => round((float) $item->prorated_discount, 2),
                    'prorated_tax' => round((float) $item->prorated_tax, 2),
                    'refund_line_total' => round((float) $item->refund_line_total, 2),
                    'reason' => $item->reason,
                    'condition' => $item->condition,
                ];
            })->values(),
            'transactions' => $ret->transactions->map(function ($tx) {
                return [
                    'id' => $tx->id,
                    'direction' => $tx->direction,
                    'payment_method' => $tx->payment_method,
                    'amount' => round((float) $tx->amount, 2),
                    'gateway_transaction_id' => $tx->gateway_transaction_id,
                    'created_at' => optional($tx->created_at)->toIso8601String(),
                ];
            })->values(),
        ];
    }
}
