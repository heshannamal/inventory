<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_payment_details', function (Blueprint $table) {
            if (!Schema::hasColumn('order_payment_details', 'is_refund')) {
                $table->tinyInteger('is_refund')
                    ->default(0)
                    ->after('is_merged_qb')
                    ->index()
                    ->comment('0=Payment, 1=Refund');
            }

            if (!Schema::hasColumn('order_payment_details', 'payment_status')) {
                $table->tinyInteger('payment_status')
                    ->default(1)
                    ->after('is_refund')
                    ->index()
                    ->comment('0=Pending, 1=Paid, 2=Failed, 3=Refunded');
            }

            if (!Schema::hasColumn('order_payment_details', 'order_return_id')) {
                $table->unsignedBigInteger('order_return_id')
                    ->nullable()
                    ->after('payment_status')
                    ->index();
            }

            if (!Schema::hasColumn('order_payment_details', 'order_return_transaction_id')) {
                $table->unsignedBigInteger('order_return_transaction_id')
                    ->nullable()
                    ->after('order_return_id')
                    ->index();
            }
        });

        // Sync existing non-refund records' payment_status from their parent orders
        if (Schema::hasTable('orders') && Schema::hasColumn('order_payment_details', 'payment_status')) {
            DB::statement('
                UPDATE order_payment_details opd
                INNER JOIN orders o ON o.id = opd.order_id
                SET opd.payment_status = COALESCE(o.payment_status, 1)
                WHERE opd.is_refund = 0
            ');
        }

        // Backfill historical refund_out rows from order_return_transactions into order_payment_details
        if (Schema::hasTable('order_return_transactions') && Schema::hasTable('order_returns')) {
            $refundTxs = DB::table('order_return_transactions')
                ->where('direction', 'refund_out')
                ->orderBy('id')
                ->get();

            foreach ($refundTxs as $tx) {
                $alreadyExists = DB::table('order_payment_details')
                    ->where('order_return_transaction_id', $tx->id)
                    ->exists();

                if ($alreadyExists) {
                    continue;
                }

                $orderReturn = DB::table('order_returns')->where('id', $tx->order_return_id)->first();
                $origPayment = DB::table('order_payment_details')
                    ->where('order_id', $tx->order_id)
                    ->where('is_refund', 0)
                    ->orderBy('id')
                    ->first();
                $billing = DB::table('order_billing_details')
                    ->where('order_id', $tx->order_id)
                    ->orderBy('id')
                    ->first();

                $orderBillingDetailId = $billing->id ?? ($origPayment->order_billing_detail_id ?? 0);

                $refundedAmount = round((float) $tx->amount, 2);
                $subTotal = $refundedAmount;
                $shippingFee = 0.00;
                $salesTax = 0.00;
                $invoiceTotal = $refundedAmount;

                if ($orderReturn) {
                    $isExchange = ($orderReturn->return_type ?? '') === 'exchange';
                    $returnedNetSub = round(
                        max(0, (float) ($orderReturn->returned_sub_total ?? 0) - (float) ($orderReturn->returned_discount ?? 0)),
                        2
                    );
                    $exchangeNetSub = round(
                        max(0, (float) ($orderReturn->exchange_sub_total ?? 0) - (float) ($orderReturn->exchange_discount ?? 0)),
                        2
                    );

                    if ($isExchange) {
                        $subTotal = round(max(0, $returnedNetSub - $exchangeNetSub), 2);
                        $salesTax = (float) ($orderReturn->net_tax_amount ?? 0) < 0
                            ? round(abs((float) $orderReturn->net_tax_amount), 2)
                            : 0.00;
                        $invoiceTotal = $refundedAmount;
                        $shippingFee = 0.00;
                    } else {
                        $subTotal = $returnedNetSub;
                        $salesTax = round((float) ($orderReturn->returned_tax ?? 0), 2);
                        $creditTotal = round((float) ($orderReturn->return_credit_total ?? $refundedAmount), 2);
                        $shippingFee = round(max(0, $creditTotal - $refundedAmount), 2);
                        $invoiceTotal = $refundedAmount;
                    }
                }

                $rawMethod = strtolower(trim((string) ($tx->payment_method ?? '')));
                $paymentMethodId = (int) ($tx->payment_method_id ?: (in_array($rawMethod, ['cash', 'manual_cash'], true) ? 1 : 2));

                $cardTypeRaw = trim((string) ($tx->card_type ?: ($origPayment->transaction_account_type ?? '')));
                $cardTypeId = $origPayment->card_type_id ?? null;
                if ($paymentMethodId === 1) {
                    $cardTypeId = null;
                    $accountType = 'Cash';
                } else {
                    if (!$cardTypeId && $cardTypeRaw !== '') {
                        $lc = strtolower($cardTypeRaw);
                        if (str_contains($lc, 'visa')) {
                            $cardTypeId = 1;
                        } elseif (str_contains($lc, 'master')) {
                            $cardTypeId = 2;
                        } elseif (str_contains($lc, 'american') || str_contains($lc, 'amex')) {
                            $cardTypeId = 3;
                        }
                    }
                    $accountType = $cardTypeRaw !== '' ? $cardTypeRaw : 'Card';
                }

                $lastFour = $tx->card_last_four ?: ($origPayment->card_last_four_digit ?? null);

                DB::table('order_payment_details')->insert([
                    'order_id' => $tx->order_id,
                    'order_billing_detail_id' => $orderBillingDetailId,
                    'payment_method_id' => $paymentMethodId,
                    'card_type_id' => $cardTypeId,
                    'card_holder_name' => $origPayment->card_holder_name ?? null,
                    'card_number' => null,
                    'card_last_four_digit' => $paymentMethodId === 2 ? $lastFour : null,
                    'card_expiry_month' => null,
                    'card_expiry_year' => null,
                    'card_csv' => null,
                    'sub_total' => $subTotal,
                    'shipping_fee_rate' => 0.00,
                    'shipping_fee' => $shippingFee,
                    'sales_tax_rate' => $origPayment->sales_tax_rate ?? 0.00,
                    'sales_tax' => $salesTax,
                    'invoice_total' => $invoiceTotal,
                    'processing_fee' => round((float) ($tx->processing_fee ?? 0), 2),
                    'paid_amount' => $refundedAmount,
                    'transaction_id' => $tx->gateway_transaction_id ?: ($orderReturn->return_no ?? ('RET-' . $tx->order_return_id)),
                    'transaction_account_number' => ($paymentMethodId === 2 && $lastFour) ? ('XXXX' . $lastFour) : null,
                    'transaction_account_type' => $accountType,
                    'transaction_response_code' => is_numeric($tx->gateway_response_code)
                        ? (int) $tx->gateway_response_code
                        : 1,
                    'is_merged_qb' => !empty($tx->is_merged_qb) ? 1 : 0,
                    'is_refund' => 1,
                    'payment_status' => 3,
                    'order_return_id' => $tx->order_return_id,
                    'order_return_transaction_id' => $tx->id,
                    'created_at' => $tx->created_at ?? now(),
                    'updated_at' => $tx->updated_at ?? now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('order_payment_details', 'is_refund')) {
            DB::table('order_payment_details')->where('is_refund', 1)->delete();
        }

        Schema::table('order_payment_details', function (Blueprint $table) {
            foreach (['order_return_transaction_id', 'order_return_id', 'payment_status', 'is_refund'] as $col) {
                if (Schema::hasColumn('order_payment_details', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
