<?php
namespace App\Services;

use App\Models\DailyBalance;
use App\Models\EmailTemplate;
use App\Models\EmailTemplateUser;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Organization;
use App\Models\UserLeave;
use App\Models\Project;
use App\Models\PmSectionDiscussion;
use App\Models\PmSectionSubDiscussion;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;


class EmailNotificationBuilderService
{
    public function sendEmailFromTemplate(string $templateId, array $replacements): bool
    {
        $template = EmailTemplate::where('key', $templateId)->first();
        if (!$template) {
            \Log::warning("Email template ID {$templateId} not found.");
            return false;
        }
        if ($template->is_active != 1) {
            return true; // Notification disabled
        }

        $to = EmailTemplateUser::getEmailsByType($template->id, 0);
        $cc = EmailTemplateUser::getEmailsByType($template->id, 1);
        $bcc = EmailTemplateUser::getEmailsByType($template->id, 2);

        if (isset($replacements['orderId'])) {
            $order = Order::with([
                'orderItems.subProductDetail',
                'orderItems.subProduct',
                'orderItems.colorDetail',
                'orderItems.sizeDetail',
                'userDetails',
                'paymentMethodDetail',
                'shippingMethodDetail',
                'orderBillingDetail',
                'orderPaymentDetail',
                'returns',
            ])->find($replacements['orderId']);

            if ($order) {
                $skipOrderCustomerEmail = !empty($replacements['skip_order_customer_email']);

                // Determine customer email
                $customerEmail = $replacements['customer_email_override'] ?? null;
                if (!$customerEmail && $order->orderBillingDetail) {
                    $customerEmail = $order->orderBillingDetail->email ?? $order->orderBillingDetail->shipping_email;
                }
                if (!$customerEmail && $order->userDetails) {
                    $customerEmail = $order->userDetails->email;
                }
                if ($customerEmail && !$skipOrderCustomerEmail) {
                    if ($template->is_custom_to == 1) {
                        $to = array_unique(array_merge($to, [$customerEmail]));
                    }
                    if ($template->is_custom_cc == 1) {
                        $cc = array_unique(array_merge($cc, [$customerEmail]));
                    }
                    if ($template->is_custom_bcc == 1) {
                        $bcc = array_unique(array_merge($bcc, [$customerEmail]));
                    }
                }

                // Format shipping address
                $shippingAddress = '';
                if ($order->orderBillingDetail) {
                    $ob = $order->orderBillingDetail;
                    if ($ob->is_shipping_address_available == 1) {
                        $shippingAddress = ($ob->shipping_first_name ?? '') . ' ' . ($ob->shipping_last_name ?? '') . '<br>' .
                                           ($ob->shipping_address ?? '') . ($ob->shipping_street ? ', ' . $ob->shipping_street : '') . '<br>' .
                                           ($ob->shipping_city ?? '') . ', ' . ($ob->shipping_state ?? '') . ' ' . ($ob->shipping_postal_code ?? '') . '<br>' .
                                           ($ob->shipping_country ?? '') . '<br>Phone: ' . ($ob->shipping_phone ?? $ob->shipping_phone_number ?? '');
                    } else {
                        $shippingAddress = ($ob->first_name ?? '') . ' ' . ($ob->last_name ?? '') . '<br>' .
                                           ($ob->address ?? '') . ($ob->street ? ', ' . $ob->street : '') . '<br>' .
                                           ($ob->city ?? '') . ', ' . ($ob->state ?? '') . ' ' . ($ob->postal_code ?? '') . '<br>' .
                                           ($ob->country ?? '') . '<br>Phone: ' . ($ob->phone ?? $ob->phone_number ?? '');
                    }
                } else {
                    $shippingAddress = ($order->userDetails->name ?? '') . '<br>' .
                                       ($order->shipping_address ?? '') . ($order->shipping_street ? ', ' . $order->shipping_street : '') . '<br>' .
                                       ($order->shipping_city ?? '') . ', ' . ($order->shipping_state ?? '') . ' ' . ($order->shipping_postal_code ?? '') . '<br>' .
                                       ($order->shipping_country ?? '') . '<br>Phone: ' . ($order->shipping_phone ?? '');
                }

                $paymentMethodLabel = $order->paymentMethodDetail->name
                    ?? ($order->payment_method ? ucfirst($order->payment_method) : 'Cash');

                // Add values to replacements
                $replacements = array_merge([
                    'order' => $order,
                    'orderItems' => $order->orderItems,
                    'orderNo' => sprintf('%04d', $order->id),
                    'customerName' => $order->orderBillingDetail ? trim(($order->orderBillingDetail->first_name ?? '') . ' ' . ($order->orderBillingDetail->last_name ?? '')) : ($order->userDetails->name ?? 'Customer'),
                    'customerEmail' => $customerEmail ?? 'N/A',
                    'paymentMethod' => $paymentMethodLabel,
                    'shippingMethod' => $order->shippingMethodDetail->name ?? 'In-Store Pickup',
                    'fulfilmentStatus' => $order->fulfillment_status == 1 ? 'COMPLETE' : 'PROCESSING',
                    'date' => $order->created_at ? $order->created_at->format('m/d/Y, h:i a') : Carbon::now()->format('m/d/Y, h:i a'),
                    'transactionId' => $order->orderPaymentDetail->transaction_id ?? 'N/A',
                    'subTotal' => number_format((float) $order->sub_total, 2),
                    'taxRate' => number_format((float) ($order->sales_tax_rate ?? 0), 2),
                    'tax' => number_format((float) ($order->sales_tax ?? 0), 2),
                    'shipping' => number_format((float) ($order->shipping_fee ?? 0), 2),
                    'otherFees' => number_format((float) ($order->other_fee ?? 0), 2),
                    'discount' => number_format((float) ($order->discount_amount ?? 0), 2),
                    'amountToPay' => number_format((float) ($order->invoice_total ?? 0), 2),
                    'paidAmount' => number_format((float) ($order->paid_amount ?? 0), 2),
                    'processingFee' => number_format((float) ($order->processing_fee ?? 0), 2),
                    'totalPaid' => number_format((float) ($order->orderPaymentDetail->paid_amount ?? $order->paid_amount), 2),
                    'customerCash' => number_format((float) ($order->customer_cash ?? 0), 2),
                    'changeBalance' => number_format((float) ($order->balance ?? 0), 2),
                    'cardDetails' => $order->card_type ? trim($order->card_type . ' ****' . ($order->card_last_four ?? '')) : '',
                    'hasReturns' => (bool) $order->has_returns,
                    'returnedTotal' => number_format((float) ($order->returned_total ?? 0), 2),
                    'exchangeTotal' => number_format((float) ($order->exchange_total ?? 0), 2),
                    'refundedAmount' => number_format((float) ($order->refunded_amount ?? 0), 2),
                    'additionalPaidAmount' => number_format((float) ($order->additional_paid_amount ?? 0), 2),
                    'returnedSalesTax' => number_format((float) ($order->returned_sales_tax ?? 0), 2),
                    'exchangeSalesTax' => number_format((float) ($order->exchange_sales_tax ?? 0), 2),
                    'netSalesTax' => number_format((float) $order->net_sales_tax, 2),
                    'netTaxAdjustment' => (float) $order->net_tax_adjustment,
                    'netInvoiceTotal' => number_format((float) $order->net_invoice_total, 2),
                    'itemsCount' => (string) ($order->items_count ?? 0),
                    'netItemsCount' => (string) $order->net_items_count,
                    'shippingAddress' => $shippingAddress,
                ], $replacements);
            }
        }

        // Hydrate POS / Online Return & Exchange context when orderReturnId is provided
        if (isset($replacements['orderReturnId'])) {
            $orderReturn = OrderReturn::with([
                'order.orderItems.subProduct',
                'order.orderItems.sizeDetail',
                'order.orderItems.colorDetail',
                'order.orderBillingDetail',
                'order.userDetails',
                'items.subProduct',
                'items.sizeDetail',
                'items.colorDetail',
                'exchangeOrderItems.subProduct',
                'exchangeOrderItems.sizeDetail',
                'exchangeOrderItems.colorDetail',
                'transactions',
                'returnShippingLabel.uspsProfile',
                'processedByUser:id,name,email',
                'approvedByUser:id,name,email',
                'receivedByUser:id,name,email',
            ])->find($replacements['orderReturnId']);

            if ($orderReturn) {
                $retOrder = $orderReturn->order;
                $netTax = (float) ($orderReturn->net_tax_amount ?? ((float) ($orderReturn->exchange_tax ?? 0) - (float) ($orderReturn->returned_tax ?? 0)));
                $settlementLabel = strtoupper(str_replace('_', ' ', (string) ($orderReturn->settlement_method ?: 'NONE')));
                $totalAdditionalWithFee = round((float) ($orderReturn->additional_paid_amount ?? 0) + (float) ($orderReturn->processing_fee ?? 0), 2);

                // Resolve customer identity & email for online/POS returns when orderId wasn't separately passed
                $retCustomerEmail = null;
                if (!empty($replacements['customer_email_override']) && filter_var($replacements['customer_email_override'], FILTER_VALIDATE_EMAIL)) {
                    $retCustomerEmail = $replacements['customer_email_override'];
                } elseif ($retOrder) {
                    if ($retOrder->orderBillingDetail && !empty($retOrder->orderBillingDetail->email)) {
                        $retCustomerEmail = $retOrder->orderBillingDetail->email;
                    } elseif ($retOrder->userDetails && !empty($retOrder->userDetails->email)) {
                        $retCustomerEmail = $retOrder->userDetails->email;
                    }
                }

                $skipOrderCustomer = !empty($replacements['skip_order_customer_email']);
                if (!$skipOrderCustomer && !isset($replacements['orderId']) && $template->is_custom_to == 1 && !empty($retCustomerEmail)) {
                    $to[] = $retCustomerEmail;
                }

                $retCustomerName = 'Customer';
                if ($retOrder) {
                    if ($retOrder->orderBillingDetail && trim(($retOrder->orderBillingDetail->first_name ?? '') . ' ' . ($retOrder->orderBillingDetail->last_name ?? '')) !== '') {
                        $retCustomerName = trim(($retOrder->orderBillingDetail->first_name ?? '') . ' ' . ($retOrder->orderBillingDetail->last_name ?? ''));
                    } elseif ($retOrder->userDetails && !empty($retOrder->userDetails->name)) {
                        $retCustomerName = $retOrder->userDetails->name;
                    }
                }

                $returnLabel = $orderReturn->returnShippingLabel;
                $trackingNumber = $orderReturn->tracking_number ?: ($returnLabel->tracking_number ?? '');
                $trackingUrl = ($returnLabel && !empty($returnLabel->tracking_url))
                    ? $returnLabel->tracking_url
                    : ($trackingNumber ? 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . urlencode($trackingNumber) : '');

                $returnLabelUrl = '';
                if ($returnLabel && Route::has('returns.label.customer-download')) {
                    $returnLabelUrl = URL::signedRoute('returns.label.customer-download', ['id' => $orderReturn->id]);
                } elseif ($returnLabel && !empty($returnLabel->label_url)) {
                    $returnLabelUrl = $returnLabel->label_url;
                }

                $adminReturnUrl = Route::has('admin.returns.show')
                    ? route('admin.returns.show', $orderReturn->id)
                    : (Route::has('posOrder.return.receipt') ? route('posOrder.return.receipt', $orderReturn->id) : '');

                $refundTx = $orderReturn->transactions->firstWhere('direction', 'refund_out');
                $rmaStatusLabel = OrderReturnService::ONLINE_STATUS_LABELS[$orderReturn->status] ?? ucfirst(str_replace('_', ' ', (string) $orderReturn->status));

                $replacements = array_merge([
                    'orderReturn' => $orderReturn,
                    'order' => $retOrder,
                    'returnItems' => $orderReturn->items,
                    'exchangeItems' => $orderReturn->exchangeOrderItems,
                    'returnNo' => $orderReturn->return_no,
                    'orderNo' => sprintf('%04d', $orderReturn->order_id),
                    'customerName' => $retCustomerName,
                    'customerEmail' => $retCustomerEmail ?? 'N/A',
                    'returnTypeLabel' => $orderReturn->return_type === 'exchange' ? 'Exchange' : 'Return & Refund',
                    'rmaStatus' => $rmaStatusLabel,
                    'returnDate' => optional($orderReturn->completed_at ?? $orderReturn->created_at)->format('m/d/Y, h:i a'),
                    'processedBy' => $orderReturn->processedByUser->name ?? 'Encore Custom Staff',
                    'salesTaxRate' => number_format((float) ($orderReturn->sales_tax_rate ?? 0), 2),
                    'returnedSubTotal' => number_format((float) ($orderReturn->returned_sub_total ?? 0), 2),
                    'returnedDiscount' => number_format((float) ($orderReturn->returned_discount ?? 0), 2),
                    'returnedTax' => number_format((float) ($orderReturn->returned_tax ?? 0), 2),
                    'returnCreditTotal' => number_format((float) ($orderReturn->return_credit_total ?? 0), 2),
                    'exchangeSubTotal' => number_format((float) ($orderReturn->exchange_sub_total ?? 0), 2),
                    'exchangeTax' => number_format((float) ($orderReturn->exchange_tax ?? 0), 2),
                    'exchangeTotal' => number_format((float) ($orderReturn->exchange_total ?? 0), 2),
                    'netTaxAmount' => $netTax,
                    'netTaxFormatted' => number_format(abs($netTax), 2),
                    'refundedAmount' => number_format((float) ($orderReturn->refunded_amount ?? 0), 2),
                    'additionalPaidAmount' => number_format((float) ($orderReturn->additional_paid_amount ?? 0), 2),
                    'processingFee' => number_format((float) ($orderReturn->processing_fee ?? 0), 2),
                    'totalAdditionalWithFee' => number_format($totalAdditionalWithFee, 2),
                    'settlementMethod' => $settlementLabel,
                    'originalOrderTotal' => number_format((float) ($retOrder->invoice_total ?? 0), 2),
                    'netOrderTotal' => number_format((float) ($retOrder ? $retOrder->net_invoice_total : 0), 2),
                    'returnNotes' => $orderReturn->notes ?? '',
                    'customerNotes' => $orderReturn->customer_notes ?? '',
                    'adminNotes' => $orderReturn->admin_notes ?? '',
                    'rejectionReason' => $orderReturn->rejection_reason ?? '',
                    'carrier' => $orderReturn->carrier ?: ($returnLabel->carrier ?? 'USPS'),
                    'trackingNumber' => $trackingNumber,
                    'trackingUrl' => $trackingUrl,
                    'returnShippingFee' => number_format((float) ($orderReturn->return_shipping_fee ?? 0), 2),
                    'returnLabelUrl' => $returnLabelUrl,
                    'gatewayTransactionId' => $refundTx->gateway_transaction_id ?? 'N/A',
                    'adminReturnUrl' => $adminReturnUrl,
                    'receiptUrl' => Route::has('posOrder.return.receipt') ? route('posOrder.return.receipt', $orderReturn->id) : $adminReturnUrl,
                ], $replacements);
            }
        }

        // Hydrate POS Daily Balance context when dailyBalanceId is provided
        if (isset($replacements['dailyBalanceId'])) {
            $daily = DailyBalance::with([
                'openedByUser:id,name,email',
                'openedAuthorizedByUser:id,name,email',
                'closedByUser:id,name,email',
                'closedAuthorizedByUser:id,name,email',
            ])->find($replacements['dailyBalanceId']);

            if ($daily) {
                $opening = round((float) ($daily->opening_balance ?? 0), 2);
                $cashSales = round((float) ($daily->cash_sales ?? 0), 2);
                $cashExchangeIn = round((float) ($daily->cash_exchange_in ?? 0), 2);
                $cashRefunds = round((float) ($daily->cash_refunds ?? 0), 2);
                $expected = round($opening + $cashSales + $cashExchangeIn - $cashRefunds, 2);
                $closing = $daily->closing_balance !== null ? round((float) $daily->closing_balance, 2) : null;
                $variance = $closing !== null ? round($closing - $expected, 2) : null;

                $varianceStatus = 'Matched';
                if ($variance !== null) {
                    if ($variance > 0.005) {
                        $varianceStatus = 'Cash Over (+$' . number_format($variance, 2) . ')';
                    } elseif ($variance < -0.005) {
                        $varianceStatus = 'Cash Short (-$' . number_format(abs($variance), 2) . ')';
                    } else {
                        $varianceStatus = 'Matched ($0.00)';
                    }
                }

                $replacements = array_merge([
                    'dailyBalance' => $daily,
                    'businessDate' => $daily->date ? Carbon::parse($daily->date)->format('m/d/Y, h:i a') : '-',
                    'openingBalance' => number_format($opening, 2),
                    'cashSales' => number_format($cashSales, 2),
                    'cashExchangeIn' => number_format($cashExchangeIn, 2),
                    'cashRefunds' => number_format($cashRefunds, 2),
                    'expectedBalance' => number_format($expected, 2),
                    'closingBalance' => $closing !== null ? number_format($closing, 2) : '0.00',
                    'variance' => $variance,
                    'varianceStatus' => $varianceStatus,
                    'openedBy' => $daily->openedByUser->name ?? 'POS Staff',
                    'openedAuthorizedBy' => $daily->openedAuthorizedByUser->name ?? ($daily->openedByUser->name ?? 'POS Staff'),
                    'openedAt' => $daily->opened_at ? Carbon::parse($daily->opened_at)->format('m/d/Y, h:i a') : '-',
                    'closedBy' => $daily->closedByUser->name ?? 'POS Staff',
                    'closedAuthorizedBy' => $daily->closedAuthorizedByUser->name ?? ($daily->closedByUser->name ?? 'POS Staff'),
                    'closedAt' => $daily->closed_at ? Carbon::parse($daily->closed_at)->format('m/d/Y, h:i a') : '-',
                    'closingNotes' => $daily->closing_notes ?? '',
                    'dailyBalanceUrl' => route('admin.daily_balance.index'),
                ], $replacements);
            }
        }

        // Replace placeholders
        $subject = Blade::render($template->subject, $replacements);

        if(isset($replacements['custom_email']) && !empty($replacements['custom_email'])){
            $Customsettings = json_decode($template->custom_email, true);
            if(isset($Customsettings['to']['custom_email']) && $Customsettings['to']['custom_email'] == 1){
                $customToArray = $replacements['custom_email']['to'];
                if (!empty($customToArray)) {
                    $to = array_unique(array_merge($to, $customToArray));
                }
            }
            if(isset($Customsettings['cc']['custom_email']) && $Customsettings['cc']['custom_email'] == 1){
                $customCcArray = $replacements['custom_email']['cc'];
                if (!empty($customCcArray)) {
                    $cc = array_unique(array_merge($cc, $customCcArray));
                }
            }
            if(isset($Customsettings['bcc']['custom_email']) && $Customsettings['bcc']['custom_email'] == 1){
                $customBccArray = $replacements['custom_email']['bcc'];
                if (!empty($customBccArray)) {
                    $bcc = array_unique(array_merge($bcc, $customBccArray));
                }
            }
        }

        // Optional dynamic recipients passed by caller (e.g. inventory-type staff users)
        if ($template->is_custom_to == 1 && !empty($replacements['additional_to']) && is_array($replacements['additional_to'])) {
            $to = array_unique(array_merge($to, $replacements['additional_to']));
        }
        if ($template->is_custom_cc == 1 && !empty($replacements['additional_cc']) && is_array($replacements['additional_cc'])) {
            $cc = array_unique(array_merge($cc, $replacements['additional_cc']));
        }
        if ($template->is_custom_bcc == 1 && !empty($replacements['additional_bcc']) && is_array($replacements['additional_bcc'])) {
            $bcc = array_unique(array_merge($bcc, $replacements['additional_bcc']));
        }

        $to  = array_values(array_unique(array_filter($to, fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))));
        $cc  = array_values(array_unique(array_filter($cc, fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))));
        $bcc = array_values(array_unique(array_filter($bcc, fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))));

        if (empty($to)) {
            \Log::warning("No 'To' recipients found for template ID {$templateId}.");
            return false;
        }

        try {

            \Mail::send([], [], function ($message) use ($to, $cc, $bcc, $subject, $template, $replacements) {
                $message->to($to);

                if (!empty($cc)) {
                    $message->cc($cc);
                }
                if (!empty($bcc)) {
                    $message->bcc($bcc);
                }
                $message->subject($subject);

                $replacements['message'] = $message;
                $body = Blade::render($template->body, $replacements);
                $message->html($body);
            });

            return true;
        } catch (\Exception $e) {

            \Log::error("Failed to send email for template {$templateId}: " . $e->getMessage());
            return false;
        }
        // }
    }

    /**
     * Resolve internal staff emails responsible for Online Returns & Refunds.
     */
    public function getOnlineReturnAdminEmails(): array
    {
        try {
            $emails = User::where('is_active', 1)
                ->whereNotNull('email')
                ->permission('manage orders')
                ->pluck('email')
                ->filter(fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))
                ->unique()
                ->values()
                ->all();

            if (!empty($emails)) {
                return $emails;
            }
        } catch (\Throwable $e) {
            // Fall back to default store email
        }

        $fallback = config('mail.from.address', 'info@encorecustom.com');
        return filter_var($fallback, FILTER_VALIDATE_EMAIL) ? [$fallback] : [];
    }

    /**
     * Get active inventory staff emails (excluding customers) for the given inventory type ID(s).
     */
    public function getInventoryStaffEmails(array $inventoryTypeIds): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $inventoryTypeIds))));
        if (empty($ids)) {
            return [];
        }

        return User::forInventoryTypes($ids)
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('is_customer')->orWhere('is_customer', 0);
            })
            ->where(function ($q) {
                $q->whereNull('is_pos_customer')->orWhere('is_pos_customer', 0);
            })
            ->whereNotNull('email')
            ->pluck('email')
            ->filter(fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Get active POS inventory staff emails (excluding customers) for POS operational alerts.
     */
    public function getPosStaffEmails(): array
    {
        return User::forInventoryType(DailyBalanceService::getPosInventoryTypeId())
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('is_customer')->orWhere('is_customer', 0);
            })
            ->where(function ($q) {
                $q->whereNull('is_pos_customer')->orWhere('is_pos_customer', 0);
            })
            ->whereNotNull('email')
            ->pluck('email')
            ->filter(fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();
    }

    protected function applyReplacements(string $text, array $replacements): string
    {
        foreach ($replacements as $placeholder => $value) {
            $text = str_replace($placeholder, $value, $text);
        }
        return $text;
    }

}
