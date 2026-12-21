<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\OrderReturnProof;
use App\Services\OrderReturnService;
use App\Services\UspsReturnLabelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminOrderReturnController extends Controller
{
    protected UspsReturnLabelService $returnLabelService;

    public function __construct(UspsReturnLabelService $returnLabelService)
    {
        $this->returnLabelService = $returnLabelService;
    }

    protected function authorizeReturnsAccess(): void
    {
        $user = auth()->user();
        if (
            !$user ||
            (!$user->can('manage orders') && !$user->can('manage shipping labels') && !$user->can('manage pos'))
        ) {
            abort(403, 'You do not have permission to manage returns and refunds.');
        }
    }

    /**
     * GET /returns — Admin Returns & Refunds Dashboard.
     */
    public function index(Request $request)
    {
        $this->authorizeReturnsAccess();

        return view('pages.returns.index', [
            'statusLabels' => OrderReturnService::ONLINE_STATUS_LABELS,
        ]);
    }

    /**
     * GET /returns/api/list — Paginated JSON list + KPI summary cards.
     */
    public function list(Request $request)
    {
        $this->authorizeReturnsAccess();

        $channel = trim((string) $request->query('channel', 'all'));
        $status = trim((string) $request->query('status', 'all'));
        $search = trim((string) $request->query('search', ''));
        $perPage = min(50, max(10, (int) $request->query('per_page', 15)));

        $query = OrderReturn::with([
            'order.userDetails:id,name,email',
            'order.orderBillingDetail',
            'items',
            'returnShippingLabel',
            'processedByUser:id,name',
        ])->orderByDesc('id');

        if (in_array($channel, ['online', 'pos'], true)) {
            $query->where('channel', $channel);
        }

        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $numericSearch = ltrim(preg_replace('/\D/', '', $search), '0');
            $query->where(function ($q) use ($search, $numericSearch) {
                $q->where('return_no', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%")
                    ->orWhereHas('order.userDetails', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('order.orderBillingDetail', function ($bq) use ($search) {
                        $bq->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                if ($numericSearch !== '') {
                    $q->orWhere('order_id', (int) $numericSearch);
                }
            });
        }

        $paginated = $query->paginate($perPage);

        // Overall KPI counts (respecting channel filter if chosen)
        $kpiBase = OrderReturn::query();
        if (in_array($channel, ['online', 'pos'], true)) {
            $kpiBase->where('channel', $channel);
        }

        $kpis = [
            'pending_approval' => (clone $kpiBase)->where('status', 'requested')->count(),
            'awaiting_receipt' => (clone $kpiBase)->whereIn('status', ['approved', 'label_created', 'in_transit'])->count(),
            'awaiting_refund' => (clone $kpiBase)->where('status', 'received')->count(),
            'completed_count' => (clone $kpiBase)->where('status', 'completed')->count(),
            'total_refunded' => round((float) (clone $kpiBase)->where('status', 'completed')->sum('refunded_amount'), 2),
            'total_tax_refunded' => round((float) (clone $kpiBase)->where('status', 'completed')->sum('returned_tax'), 2),
        ];

        $rows = $paginated->getCollection()->map(function (OrderReturn $ret) {
            $order = $ret->order;
            $customerName = 'Walk-in / Customer';
            $customerEmail = '';
            if ($order) {
                if ($order->orderBillingDetail && trim(($order->orderBillingDetail->first_name ?? '') . ' ' . ($order->orderBillingDetail->last_name ?? '')) !== '') {
                    $customerName = trim($order->orderBillingDetail->first_name . ' ' . $order->orderBillingDetail->last_name);
                    $customerEmail = $order->orderBillingDetail->email ?? '';
                } elseif ($order->userDetails) {
                    $customerName = $order->userDetails->name;
                    $customerEmail = $order->userDetails->email ?? '';
                }
            }

            return [
                'id' => $ret->id,
                'return_no' => $ret->return_no,
                'order_id' => $ret->order_id,
                'order_no' => sprintf('%04d', $ret->order_id),
                'channel' => $ret->channel,
                'return_type' => $ret->return_type,
                'status' => $ret->status,
                'status_label' => OrderReturnService::ONLINE_STATUS_LABELS[$ret->status] ?? ucfirst((string) $ret->status),
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'items_qty' => (int) $ret->items->sum('quantity'),
                'returned_sub_total' => round((float) $ret->returned_sub_total, 2),
                'returned_tax' => round((float) $ret->returned_tax, 2),
                'return_credit_total' => round((float) $ret->return_credit_total, 2),
                'refunded_amount' => round((float) $ret->refunded_amount, 2),
                'tracking_number' => $ret->tracking_number ?: ($ret->returnShippingLabel->tracking_number ?? null),
                'created_at' => optional($ret->created_at)->format('d M Y, h:i A'),
                'show_url' => route('admin.returns.show', $ret->id),
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'kpis' => $kpis,
            'data' => $rows,
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    /**
     * GET /returns/create/{orderId} — Admin initiates a new Online RMA for an order.
     */
    public function create(Request $request, $orderId)
    {
        $this->authorizeReturnsAccess();

        $order = Order::with([
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'orderBillingDetail',
            'userDetails',
            'orderPaymentDetail',
            'returns',
        ])->findOrFail((int) $orderId);

        $pendingByItem = OrderReturnService::getPendingOnlineReturnQuantities($order->id);
        $taxRate = OrderReturnService::resolveOrderTaxRate($order);

        return view('pages.returns.create', [
            'order' => $order,
            'pendingByItem' => $pendingByItem,
            'taxRate' => $taxRate,
            'reasons' => OrderReturnService::REASONS,
        ]);
    }

    /**
     * POST /returns/store/{orderId} — Persist Admin-initiated Online RMA.
     */
    public function store(Request $request, $orderId)
    {
        $this->authorizeReturnsAccess();

        $validated = $request->validate([
            'returned_items' => 'required|array|min:1',
            'returned_items.*.order_item_id' => 'required|integer',
            'returned_items.*.quantity' => 'required|integer|min:0',
            'returned_items.*.reason' => 'nullable|string|max:100',
            'auto_approve' => 'nullable|boolean',
            'notify_customer' => 'nullable|boolean',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $selectedItems = array_values(array_filter(
            $validated['returned_items'],
            fn ($row) => (int) ($row['quantity'] ?? 0) > 0
        ));

        if (empty($selectedItems)) {
            return back()->withInput()->with('error', 'Please select at least one item with a return quantity greater than 0.');
        }

        try {
            $autoApprove = (bool) ($validated['auto_approve'] ?? true);
            $notifyCustomer = (bool) ($validated['notify_customer'] ?? true);

            $orderReturn = OrderReturnService::createOnlineRmaRequest(
                (int) $orderId,
                [
                    'returned_items' => $selectedItems,
                    'admin_notes' => $validated['admin_notes'] ?? null,
                ],
                auth()->user(),
                $autoApprove
            );

            if ($notifyCustomer) {
                try {
                    $templateKey = $autoApprove ? 'key_email_online_rma_approved' : 'key_email_online_rma_requested';
                    email_Notify()->sendEmailFromTemplate($templateKey, [
                        'orderReturnId' => $orderReturn->id,
                    ]);
                } catch (\Throwable $mailErr) {
                    Log::warning('Failed sending admin-created RMA email for #' . $orderReturn->id . ': ' . $mailErr->getMessage());
                }
            }

            return redirect()
                ->route('admin.returns.show', $orderReturn->id)
                ->with('success', "Online Return {$orderReturn->return_no} created successfully.");
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Admin RMA creation failed for Order #' . $orderId . ': ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to create RMA: ' . $e->getMessage());
        }
    }

    /**
     * GET /returns/{id} — Full RMA workflow detail page.
     */
    public function show(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        $orderReturn = OrderReturn::with([
            'order.orderItems.subProduct',
            'order.orderItems.sizeDetail',
            'order.orderItems.colorDetail',
            'order.orderBillingDetail',
            'order.customerDetails',
            'order.userDetails',
            'order.orderPaymentDetail',
            'order.shippingLabel',
            'items.subProduct',
            'items.sizeDetail',
            'items.colorDetail',
            'items.orderItem',
            'exchangeOrderItems.subProduct',
            'exchangeOrderItems.sizeDetail',
            'exchangeOrderItems.colorDetail',
            'transactions.processedByUser:id,name',
            'returnShippingLabel.uspsProfile',
            'returnShippingLabel.uspsLabelAttempts',
            'proofs',
            'processedByUser:id,name',
            'approvedByUser:id,name',
            'receivedByUser:id,name',
        ])->findOrFail((int) $id);

        $customerAddress = $orderReturn->order
            ? $this->returnLabelService->extractCustomerReturnAddress($orderReturn->order)
            : [];
        $estimatedWeightLb = $this->returnLabelService->calculateReturnWeightLb($orderReturn);
        $warehouseAddress = $this->returnLabelService->warehouseDestinationAddress();

        return view('pages.returns.show', [
            'orderReturn' => $orderReturn,
            'order' => $orderReturn->order,
            'customerAddress' => $customerAddress,
            'warehouseAddress' => $warehouseAddress,
            'estimatedWeightLb' => $estimatedWeightLb,
            'statusLabels' => OrderReturnService::ONLINE_STATUS_LABELS,
            'conditions' => OrderReturnService::CONDITIONS,
            'reasons' => OrderReturnService::REASONS,
        ]);
    }

    /**
     * POST /returns/{id}/approve
     */
    public function approve(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        try {
            $orderReturn = OrderReturnService::approveOnlineRma(
                (int) $id,
                auth()->user(),
                $request->input('admin_notes')
            );

            try {
                email_Notify()->sendEmailFromTemplate('key_email_online_rma_approved', [
                    'orderReturnId' => $orderReturn->id,
                ]);
            } catch (\Throwable $mailErr) {
                Log::warning('Failed sending RMA approved email for #' . $orderReturn->id . ': ' . $mailErr->getMessage());
            }

            return back()->with('success', "RMA {$orderReturn->return_no} approved and customer notified.");
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * POST /returns/{id}/reject
     */
    public function reject(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        try {
            $orderReturn = OrderReturnService::rejectOnlineRma(
                (int) $id,
                auth()->user(),
                $request->input('rejection_reason')
            );

            try {
                email_Notify()->sendEmailFromTemplate('key_email_online_rma_rejected', [
                    'orderReturnId' => $orderReturn->id,
                ]);
            } catch (\Throwable $mailErr) {
                Log::warning('Failed sending RMA rejected email for #' . $orderReturn->id . ': ' . $mailErr->getMessage());
            }

            return back()->with('success', "RMA {$orderReturn->return_no} rejected and customer notified.");
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * POST /returns/{id}/cancel
     */
    public function cancel(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        try {
            $orderReturn = OrderReturnService::cancelOnlineRma(
                (int) $id,
                auth()->user(),
                $request->input('reason')
            );

            return back()->with('success', "RMA {$orderReturn->return_no} cancelled.");
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * POST /returns/{id}/quote-label — AJAX USPS return postage rate quote.
     */
    public function quoteReturnLabel(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        $orderReturn = OrderReturn::with(['order', 'items'])->findOrFail((int) $id);

        try {
            $quote = $this->returnLabelService->quoteReturnLabel($orderReturn, $request->all());
            return response()->json($quote);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * POST /returns/{id}/create-label — Purchase USPS Return Shipping Label & email customer.
     */
    public function createReturnLabel(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        $orderReturn = OrderReturn::with(['order', 'items'])->findOrFail((int) $id);

        try {
            $result = $this->returnLabelService->createReturnLabel($orderReturn, $request->all());

            if (empty($result['success'])) {
                return back()->withInput()->with('error', $result['message'] ?? 'Failed to generate USPS return label.');
            }

            try {
                email_Notify()->sendEmailFromTemplate('key_email_online_return_label_sent', [
                    'orderReturnId' => $orderReturn->id,
                ]);
            } catch (\Throwable $mailErr) {
                Log::warning('Failed sending return shipping label email for #' . $orderReturn->id . ': ' . $mailErr->getMessage());
            }

            return back()->with(
                'success',
                'USPS return shipping label created (Tracking: ' . ($result['tracking_number'] ?? 'N/A') . ') and emailed to the customer.'
            );
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * POST /returns/{id}/resend-label-email
     */
    public function resendLabelEmail(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        $orderReturn = OrderReturn::with('returnShippingLabel')->findOrFail((int) $id);
        if (!$orderReturn->returnShippingLabel && empty($orderReturn->tracking_number)) {
            return back()->with('error', 'No return shipping label exists yet for this RMA.');
        }

        $sent = email_Notify()->sendEmailFromTemplate('key_email_online_return_label_sent', [
            'orderReturnId' => $orderReturn->id,
        ]);

        return back()->with(
            $sent ? 'success' : 'error',
            $sent ? 'Return shipping label email re-sent to customer.' : 'Could not send return label email (check customer email address).'
        );
    }

    /**
     * POST /returns/{id}/manual-tracking — Record manual carrier/tracking when customer self-ships.
     */
    public function recordManualTracking(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        $validated = $request->validate([
            'carrier' => 'required|string|max:50',
            'tracking_number' => 'required|string|max:100',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        try {
            OrderReturnService::recordManualReturnTracking(
                (int) $id,
                $validated['carrier'],
                $validated['tracking_number'],
                auth()->user(),
                $validated['admin_notes'] ?? null
            );

            return back()->with('success', 'Return tracking recorded and RMA marked In Transit.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * POST /returns/{id}/receive-inspect — Warehouse marks parcel received and inspects returned items.
     */
    public function receiveAndInspect(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.order_return_item_id' => 'required|integer',
            'items.*.inspected_quantity' => 'required|integer|min:0',
            'items.*.condition' => 'required|in:good,damaged,defective',
            'items.*.restock' => 'nullable',
            'items.*.inspection_notes' => 'nullable|string|max:500',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $orderReturn = OrderReturnService::receiveAndInspectOnlineRma(
                (int) $id,
                $validated['items'],
                auth()->user(),
                $validated['admin_notes'] ?? null
            );

            return back()->with(
                'success',
                "Parcel marked received & inspected. Updated refund total (incl. proportional sales tax): $" . number_format((float) $orderReturn->return_credit_total, 2) . '.'
            );
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * POST /returns/{id}/complete-refund — Issue Authorize.Net or Manual refund, restock, and close RMA.
     */
    public function completeRefund(Request $request, $id)
    {
        $this->authorizeReturnsAccess();

        $validated = $request->validate([
            'refund_mode' => 'required|in:gateway,manual',
            'manual_method' => 'nullable|string|max:50',
            'manual_reference' => 'nullable|string|max:100',
            'deduct_return_shipping' => 'nullable|boolean',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $orderReturn = OrderReturnService::completeOnlineRefund(
                (int) $id,
                $validated,
                auth()->user()
            );

            try {
                email_Notify()->sendEmailFromTemplate('key_email_online_refund_completed', [
                    'orderReturnId' => $orderReturn->id,
                ]);
            } catch (\Throwable $mailErr) {
                Log::warning('Failed sending online refund completed email for #' . $orderReturn->id . ': ' . $mailErr->getMessage());
            }

            return back()->with(
                'success',
                "Refund of $" . number_format((float) $orderReturn->refunded_amount, 2) . " completed for {$orderReturn->return_no} and customer emailed."
            );
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Online refund completion error for RMA #' . $id . ': ' . $e->getMessage());
            return back()->with('error', 'Failed to complete refund: ' . $e->getMessage());
        }
    }

    /**
     * GET /returns/{id}/label/view — Admin inline PDF viewer for return label.
     */
    public function viewReturnLabel(Request $request, $id)
    {
        $this->authorizeReturnsAccess();
        return $this->streamReturnLabelPdf((int) $id, false);
    }

    /**
     * GET /returns/{id}/proofs/{proofId} — Admin inline viewer / download for customer-submitted return proof.
     */
    public function viewProof(Request $request, $id, $proofId)
    {
        $this->authorizeReturnsAccess();

        $proof = OrderReturnProof::where('order_return_id', (int) $id)
            ->where('id', (int) $proofId)
            ->firstOrFail();

        $disk = Storage::disk($proof->disk ?: 'local');
        if (!$disk->exists($proof->path)) {
            abort(404, 'Return proof file not found.');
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
     * GET /returns/{id}/label/download — Signed public download link sent to customer in email.
     */
    public function customerDownloadReturnLabel(Request $request, $id)
    {
        return $this->streamReturnLabelPdf((int) $id, true);
    }

    protected function streamReturnLabelPdf(int $returnId, bool $download)
    {
        $orderReturn = OrderReturn::with('returnShippingLabel.uspsProfile')->findOrFail($returnId);
        $profile = $orderReturn->returnShippingLabel?->uspsProfile;

        if (!$profile || empty($profile->label_path) || !Storage::disk('local')->exists($profile->label_path)) {
            abort(404, 'Return shipping label PDF not found.');
        }

        $filename = 'USPS-Return-' . preg_replace('/[^A-Za-z0-9_-]/', '', (string) $orderReturn->return_no) . '.pdf';
        $fullPath = Storage::disk('local')->path($profile->label_path);

        if ($download) {
            return response()->download($fullPath, $filename, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
