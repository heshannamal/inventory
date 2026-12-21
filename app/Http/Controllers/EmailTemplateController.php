<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailTemplateRequest;
use domain\Facades\EmailTemplateFacade\EmailTemplateFacade;
use domain\Facades\UserFacade\RoleFacade;
use domain\Facades\UserFacade\UserFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;

class EmailTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('manage email templates')) {
            $emailTemplates = EmailTemplateFacade::getAllTemplates();
            $users = UserFacade::getSystemUsers();
            return view('pages.settings.email_template.index', compact('emailTemplates', 'users'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmailTemplateRequest $request)
    {
        if (auth()->user()->can('create email templates')) {
            EmailTemplateFacade::storeEmailTemplate($request->all());
            return redirect()->back()->with('success', 'Email Template Saved Successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Preview the specified email template (both rendered with sample data and raw source).
     */
    public function preview(string $id)
    {
        if (!auth()->user()->can('manage email templates')) {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $template = EmailTemplateFacade::getTemplateById($id);
            if (!$template) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Email template not found!'], 404);
            }

            $sampleData = $this->buildPreviewSampleData(
                (string) ($template->subject ?? ''),
                (string) ($template->body ?? '')
            );

            $renderWarning = null;
            $renderedSubject = (string) ($template->subject ?? '');
            $renderedBody = (string) ($template->body ?? '');

            try {
                if (trim($renderedSubject) !== '') {
                    $renderedSubject = Blade::render($renderedSubject, $sampleData);
                }
            } catch (\Throwable $e) {
                $renderWarning = 'Subject preview fell back to raw template: ' . $e->getMessage();
            }

            try {
                if (trim($renderedBody) !== '') {
                    $renderedBody = Blade::render($renderedBody, $sampleData);
                }
            } catch (\Throwable $e) {
                $renderWarning = ($renderWarning ? $renderWarning . ' | ' : '')
                    . 'Body preview fell back to raw template: ' . $e->getMessage();
            }

            return response()->json([
                'status' => 'success',
                'title'  => 'Success',
                'data'   => [
                    'id'               => $template->id,
                    'name'             => $template->name,
                    'key'              => $template->key,
                    'function_name'    => $template->function_name,
                    'controller'       => $template->controller,
                    'subject'          => $template->subject,
                    'rendered_subject' => $renderedSubject,
                    'body'             => $template->body,
                    'rendered_body'    => $renderedBody,
                    'description'      => $template->description,
                    'is_active'        => (int) $template->is_active,
                    'render_warning'   => $renderWarning,
                ],
            ]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Build sample data for safely rendering email Blade templates in preview mode.
     */
    protected function buildPreviewSampleData(string $subject, string $body): array
    {
        $messageStub = new class {
            public function embed($path): string
            {
                if (is_string($path) && file_exists($path) && is_readable($path)) {
                    $mime = @mime_content_type($path) ?: 'image/png';
                    $content = @file_get_contents($path);
                    if ($content !== false) {
                        return 'data:' . $mime . ';base64,' . base64_encode($content);
                    }
                }
                return '';
            }

            public function embedData($data, $name = '', $contentType = 'image/png'): string
            {
                return 'data:' . ($contentType ?: 'image/png') . ';base64,' . base64_encode((string) $data);
            }
        };

        $makeItem = function (string $name, string $size, string $color, int $qty, float $unitPrice, string $itemType = 'original', int $returnedQty = 0) {
            return (object) [
                'subProduct'        => (object) ['product_name' => $name],
                'subProductDetail'  => (object) ['product_name' => $name],
                'sizeDetail'        => (object) ['size_name' => $size],
                'colorDetail'       => (object) ['pantone_code' => $color],
                'quantity'          => $qty,
                'unit_price'        => $unitPrice,
                'total_price'       => $qty * $unitPrice,
                'refund_line_total' => $qty * $unitPrice,
                'item_type'         => $itemType,
                'returned_quantity' => $returnedQty,
            ];
        };

        $orderItems = collect([
            $makeItem('Encore Custom Performance Jersey', 'L', 'Black', 2, 45.00),
            $makeItem('Custom Embroidered Team Cap', 'One Size', 'Navy', 1, 25.00),
        ]);

        $returnItems = collect([
            $makeItem('Encore Custom Performance Jersey', 'L', 'Black', 1, 45.00),
        ]);

        $exchangeItems = collect([
            $makeItem('Encore Custom Performance Jersey', 'XL', 'Black', 1, 50.00, 'exchange'),
        ]);

        $nowFormatted = now()->format('d M Y, h:i a');

        $sampleData = [
            'message'                => $messageStub,
            'order'                  => (object) ['id' => 142, 'invoice_total' => 128.40, 'net_invoice_total' => 128.40],
            'orderReturn'            => (object) ['id' => 12, 'return_no' => 'RET-0012'],
            'dailyBalance'           => (object) ['id' => 7, 'date' => now()->format('Y-m-d')],
            'orderItems'             => $orderItems,
            'returnItems'            => $returnItems,
            'exchangeItems'          => $exchangeItems,
            'orderNo'                => '0142',
            'ecOrderId'              => '5089',
            'organizationName'       => 'Encore Custom Athletics',
            'inventoryType'          => 'Main Warehouse',
            'itemsCount'             => '3',
            'netItemsCount'          => '3',
            'sentBy'                 => 'Encore Cloud Admin',
            'actionUrl'              => '#',
            'customerName'           => 'Alex Morgan',
            'customerEmail'          => 'alex.morgan@example.com',
            'customerMobile'         => '(555) 234-5678',
            'paymentMethod'          => 'Card',
            'cardDetails'            => 'Visa ****4242',
            'shippingMethod'         => 'USPS Priority Mail',
            'fulfilmentStatus'       => 'PROCESSING',
            'date'                   => $nowFormatted,
            'transactionId'          => 'TXN-2026-000142',
            'subTotal'               => '115.00',
            'taxRate'                => '7.00',
            'salesTaxRate'           => '7.00',
            'tax'                    => '8.05',
            'shipping'               => '10.00',
            'otherFees'              => '0.00',
            'discount'               => '5.00',
            'processingFee'          => '0.35',
            'amountToPay'            => '128.40',
            'paidAmount'             => '128.40',
            'totalPaid'              => '128.40',
            'customerCash'           => '130.00',
            'changeBalance'          => '1.60',
            'hasReturns'             => false,
            'returnedTotal'          => '48.15',
            'exchangeTotal'          => '53.50',
            'refundedAmount'         => '0.00',
            'additionalPaidAmount'   => '5.35',
            'returnedSalesTax'       => '3.15',
            'exchangeSalesTax'       => '3.50',
            'netSalesTax'            => '8.40',
            'netTaxAdjustment'       => 0.35,
            'netInvoiceTotal'        => '133.75',
            'shippingAddress'        => 'Alex Morgan<br>742 Evergreen Terrace<br>Austin, TX 78701<br>United States<br>Phone: (555) 234-5678',
            'cashierName'            => 'Jordan Lee',
            'returnNo'               => 'RET-0012',
            'returnTypeLabel'        => 'Exchange',
            'returnDate'             => $nowFormatted,
            'processedBy'            => 'Jordan Lee',
            'returnedSubTotal'       => '45.00',
            'returnedDiscount'       => '0.00',
            'returnedTax'            => '3.15',
            'returnCreditTotal'      => '48.15',
            'exchangeSubTotal'       => '50.00',
            'exchangeTax'            => '3.50',
            'netTaxAmount'           => 0.35,
            'netTaxFormatted'        => '0.35',
            'totalAdditionalWithFee' => '5.35',
            'settlementMethod'       => 'CARD',
            'originalOrderTotal'     => '128.40',
            'netOrderTotal'          => '133.75',
            'returnNotes'            => 'Customer exchanged size L for XL.',
            'receiptUrl'             => '#',
            'businessDate'           => now()->format('Y-m-d'),
            'openingBalance'         => '250.00',
            'cashSales'              => '640.00',
            'cashExchangeIn'         => '15.00',
            'cashRefunds'            => '45.00',
            'expectedBalance'        => '860.00',
            'closingBalance'         => '860.00',
            'variance'               => 0.00,
            'varianceStatus'         => 'Matched ($0.00)',
            'cardSales'              => '1,245.50',
            'openedBy'               => 'Jordan Lee',
            'openedAuthorizedBy'     => 'Taylor Brooks',
            'openedAt'               => now()->startOfDay()->addHours(9)->format('d M Y, h:i a'),
            'closedBy'               => 'Jordan Lee',
            'closedAuthorizedBy'     => 'Taylor Brooks',
            'closedAt'               => $nowFormatted,
            'closingNotes'           => 'Drawer balanced with zero variance.',
            'dailyBalanceUrl'        => '#',
            'carrier'                => 'USPS',
            'service'                => 'USPS Ground Advantage',
            'shippingRate'           => '$8.50',
            'createdBy'              => 'Jordan Lee',
            'createdAt'              => $nowFormatted,
            'count'                  => '5',
            'performedBy'            => 'Jordan Lee',
            'adjustmentSummary'      => '3 Added / 2 Deducted',
            'adjustmentReason'       => 'Monthly physical inventory recount',
            'adjustedAt'             => $nowFormatted,
            'rejectedBy'             => 'Jordan Lee',
            'rejectedAt'             => $nowFormatted,
            'reason'                 => 'Requested items are currently out of stock.',
            'inventoryOrderNo'       => '0084',
            'orderType'              => 'Custom',
            'updatedBy'              => 'Jordan Lee',
            'updatedAt'              => $nowFormatted,
            'description'            => 'Restock request for upcoming team order.',
        ];

        // Provide safe placeholder values for any unknown custom variables in user-created templates
        $reserved = ['this', 'loop', 'item', 'exItem', 'row', 'key', 'val', 'value', 'index', 'GLOBALS', '_GET', '_POST', '_SERVER', '_SESSION', '_COOKIE', '_FILES', '_ENV', '_REQUEST'];
        if (preg_match_all('/\$([a-zA-Z_][a-zA-Z0-9_]*)/', $subject . ' ' . $body, $matches)) {
            foreach (array_unique($matches[1]) as $varName) {
                if (!array_key_exists($varName, $sampleData) && !in_array($varName, $reserved, true)) {
                    $sampleData[$varName] = '[' . $varName . ']';
                }
            }
        }

        return $sampleData;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('edit email templates')) {
            try {
                $template = EmailTemplateFacade::getTemplateById($id);
                return response()->json(['status' => 'success', 'title' => 'Success', 'data' => $template]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmailTemplateRequest $request, string $id)
    {
        if (auth()->user()->can('edit email templates')) {
            try {
                EmailTemplateFacade::updateEmailTemplate($request->all(), $id);
                return redirect()->back()->with('success', 'Email Template Updated Successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (auth()->user()->can('delete email templates')) {
            try {
                EmailTemplateFacade::destroyEmailTemplate($id);
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => 'Email Template Deleted Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    /**
     * Change active status of the template.
     */
    public function change_status(Request $request, $id)
    {
        if (auth()->user()->can('edit email templates')) {
            try {
                $templateData = EmailTemplateFacade::updateEmailTemplate($request->all(), $id);
                $activeStatus = $templateData->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => "Email Template $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    public function get_email_template_users($id)
    {
        $roles = RoleFacade::getActiveSystemRolesWithUsers();

        // Group selected users by type
        $selected = EmailTemplateFacade::getTemplateUsers($id)
            ->groupBy('type')
            ->map(function ($group) {
                return $group->pluck('user_id')->map(fn($id) => (string) $id)->toArray(); // ensure it's string for JS
            });

        $selectedUsers = [
            'to' => $selected->get(0, []),
            'cc' => $selected->get(1, []),
            'bcc' => $selected->get(2, []),
        ];

        $template = EmailTemplateFacade::getTemplateById($id);

        return response()->json([
            'groups' => $roles,
            'selectedUsers' => $selectedUsers,
            'template_id' => $id,
            'template' => $template,
        ]);
    }

    public function update_email_template_users(Request $request, $id)
    {
        if (auth()->user()->can('edit email templates')) {
            try {
                $toUserIds = $request->input('to_user_ids', []);
                $ccUserIds = $request->input('cc_user_ids', []);
                $bccUserIds = $request->input('bcc_user_ids', []);

                // Update the template itself with custom email flags
                EmailTemplateFacade::updateEmailTemplate([
                    'is_custom_to' => $request->input('is_custom_to', 0),
                    'is_custom_cc' => $request->input('is_custom_cc', 0),
                    'is_custom_bcc' => $request->input('is_custom_bcc', 0),
                ], $id);

                EmailTemplateFacade::updateTemplateUsers($id, $toUserIds, $ccUserIds, $bccUserIds);

                return redirect()->back()->with('success', 'Email Template Users Updated Successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }
}
