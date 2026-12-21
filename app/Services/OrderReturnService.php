<?php

namespace App\Services;

use App\Models\MasterStock;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPaymentDetail;
use App\Models\OrderReturn;
use App\Models\OrderReturnItem;
use App\Models\OrderReturnTransaction;
use App\Models\SubProductDbModel;
use App\Models\User;
use Carbon\Carbon;
use domain\Facades\InventoryFacade\InventoryNoteFacade;
use domain\Facades\PaymentFacade\PaymentFacade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderReturnService
{
    public const REASONS = [
        'wrong_size' => 'Wrong Size / Fit',
        'changed_mind' => 'Customer Changed Mind',
        'defective' => 'Defective / Manufacturing Issue',
        'damaged' => 'Damaged Item',
        'wrong_item' => 'Wrong Item Received',
        'other' => 'Other',
    ];

    public const CONDITIONS = [
        'good' => 'Sellable (Good Condition)',
        'damaged' => 'Damaged (Do Not Restock)',
        'defective' => 'Defective (Do Not Restock)',
    ];

    public const OPEN_RMA_STATUSES = [
        'requested',
        'approved',
        'label_created',
        'in_transit',
        'received',
    ];

    public const ONLINE_STATUS_LABELS = [
        'requested' => 'Requested',
        'approved' => 'Approved',
        'label_created' => 'Return Label Created',
        'in_transit' => 'In Transit',
        'received' => 'Received & Inspected',
        'completed' => 'Refunded & Completed',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
    ];

    /**
     * Generate a unique human-readable return number like RET-20261202-0001.
     */
    public static function generateReturnNo(): string
    {
        $prefix = 'RET-' . Carbon::now()->format('Ymd') . '-';
        $latest = OrderReturn::withTrashed()
            ->where('return_no', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('return_no');

        $nextSeq = 1;
        if ($latest) {
            $parts = explode('-', $latest);
            $lastNum = (int) end($parts);
            $nextSeq = $lastNum + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Resolve the effective sales tax rate (%) for an order.
     * Uses stored sales_tax_rate when available; falls back to deriving it from
     * sales_tax / (sub_total - discount_amount) for legacy orders.
     */
    public static function resolveOrderTaxRate(Order $order): float
    {
        $storedRate = round((float) ($order->sales_tax_rate ?? 0), 4);
        if ($storedRate > 0) {
            return $storedRate;
        }

        $origTax = round((float) ($order->sales_tax ?? 0), 2);
        if ($origTax > 0) {
            $origTaxable = round(max(0, (float) ($order->sub_total ?? 0) - (float) ($order->discount_amount ?? 0)), 2);
            if ($origTaxable > 0) {
                return round(($origTax / $origTaxable) * 100, 4);
            }
        }

        return 0.0000;
    }

    /**
     * Compute exact return credit, exchange total, sales tax settlement, and net amount.
     * Handles all 3 sales-tax scenarios:
     *   1. Full return: refund item prices + 100% of remaining collected sales tax.
     *   2. Partial return: refund returned item prices + proportional sales tax.
     *   3. Return & exchange: refund returned item prices + pay back or collect proportional sales tax.
     */
    public static function calculateTotals(
        Order $order,
        array $returnedItemsInput,
        array $exchangeItemsInput = [],
        array $options = []
    ): array {
        $order->loadMissing('orderItems');
        $orderItemsById = $order->orderItems->keyBy('id');

        // Use remaining active bases computed from immutable original sale fields minus prior return summaries
        $activeOrderSubTotal = round((float) $order->net_sub_total, 2);
        $activeOrderDiscount = round((float) $order->net_discount_amount, 2);
        $activeOrderTax = round((float) $order->net_sales_tax, 2);
        $activeTaxableBase = round(max(0, $activeOrderSubTotal - $activeOrderDiscount), 2);
        $orderTaxRate = self::resolveOrderTaxRate($order);

        // Determine if all remaining returnable quantities on the order are being returned
        $totalRemainingReturnableQty = 0;
        foreach ($order->orderItems as $oi) {
            $totalRemainingReturnableQty += max(0, (int) $oi->quantity - (int) ($oi->returned_quantity ?? 0));
        }

        $requestedTotalReturnQty = 0;
        $lineCalcs = [];
        $returnedSubTotal = 0.00;

        foreach ($returnedItemsInput as $row) {
            $orderItemId = (int) ($row['order_item_id'] ?? 0);
            $qty = (int) ($row['quantity'] ?? 0);

            if ($qty <= 0) {
                continue;
            }

            /** @var OrderItem|null $orderItem */
            $orderItem = $orderItemsById->get($orderItemId);
            if (!$orderItem) {
                throw new \DomainException("Order item #{$orderItemId} does not belong to Order #{$order->id}.");
            }

            $returnableQty = max(0, (int) $orderItem->quantity - (int) ($orderItem->returned_quantity ?? 0));
            if ($qty > $returnableQty) {
                throw new \DomainException(
                    "Return quantity ({$qty}) exceeds remaining returnable quantity ({$returnableQty}) for item #{$orderItemId}."
                );
            }

            $unitPrice = round((float) $orderItem->unit_price, 2);
            $lineSubTotal = round($qty * $unitPrice, 2);

            $requestedTotalReturnQty += $qty;
            $returnedSubTotal = round($returnedSubTotal + $lineSubTotal, 2);

            $rawCondition = $row['condition'] ?? 'good';
            $condition = in_array($rawCondition, ['good', 'damaged', 'defective'], true)
                ? $rawCondition
                : 'good';

            $restock = array_key_exists('restock', $row)
                ? filter_var($row['restock'], FILTER_VALIDATE_BOOLEAN)
                : ($condition === 'good');

            if ($condition !== 'good') {
                $restock = false;
            }

            $lineCalcs[] = [
                'order_item' => $orderItem,
                'order_item_id' => $orderItem->id,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'line_sub_total' => $lineSubTotal,
                'reason' => trim((string) ($row['reason'] ?? 'changed_mind')) ?: 'changed_mind',
                'condition' => $condition,
                'restock' => $restock,
                'prorated_discount' => 0.00,
                'prorated_tax' => 0.00,
                'refund_line_total' => $lineSubTotal,
            ];
        }

        if (empty($lineCalcs)) {
            throw new \DomainException('Please select at least one item with a valid return quantity.');
        }

        $isReturningAllRemaining = ($requestedTotalReturnQty >= $totalRemainingReturnableQty && $totalRemainingReturnableQty > 0);
        $lineCount = count($lineCalcs);

        // Pass 1: Pro-rate order discount cleanly with residual allocation (zero 1-cent drift)
        $targetReturnedDiscount = 0.00;
        if ($activeOrderDiscount > 0 && $activeOrderSubTotal > 0) {
            $targetReturnedDiscount = $isReturningAllRemaining
                ? $activeOrderDiscount
                : min($activeOrderDiscount, round($activeOrderDiscount * min(1, $returnedSubTotal / $activeOrderSubTotal), 2));
        }

        $allocatedDiscount = 0.00;
        $totalTaxableReturned = 0.00;

        foreach ($lineCalcs as $idx => &$line) {
            $isLast = ($idx === $lineCount - 1);
            if ($targetReturnedDiscount > 0 && $returnedSubTotal > 0) {
                $lineDiscount = $isLast
                    ? round(max(0, $targetReturnedDiscount - $allocatedDiscount), 2)
                    : min(
                        round($targetReturnedDiscount * ($line['line_sub_total'] / $returnedSubTotal), 2),
                        round(max(0, $targetReturnedDiscount - $allocatedDiscount), 2)
                    );
            } else {
                $lineDiscount = 0.00;
            }

            $allocatedDiscount = round($allocatedDiscount + $lineDiscount, 2);
            $taxableReturned = round(max(0, $line['line_sub_total'] - $lineDiscount), 2);

            $line['prorated_discount'] = $lineDiscount;
            $line['taxable_returned'] = $taxableReturned;
            $totalTaxableReturned = round($totalTaxableReturned + $taxableReturned, 2);
        }
        unset($line);

        // Pass 2: Calculate refunded sales tax (Scenario 1: all remaining tax; Scenario 2: exact proportional tax)
        $targetReturnedTax = 0.00;
        if ($activeOrderTax > 0) {
            if ($isReturningAllRemaining) {
                // Scenario 1: All remaining items returned -> refund 100% of remaining collected sales tax
                $targetReturnedTax = $activeOrderTax;
            } elseif ($totalTaxableReturned > 0) {
                // Scenario 2: Partial return -> refund exact proportional share of collected sales tax
                if ($activeTaxableBase > 0) {
                    $targetReturnedTax = round($activeOrderTax * min(1, $totalTaxableReturned / $activeTaxableBase), 2);
                } elseif ($orderTaxRate > 0) {
                    $targetReturnedTax = round(($totalTaxableReturned * $orderTaxRate) / 100, 2);
                }
                $targetReturnedTax = min($targetReturnedTax, $activeOrderTax);
            }
        }

        $allocatedTax = 0.00;
        foreach ($lineCalcs as $idx => &$line) {
            $isLast = ($idx === $lineCount - 1);
            if ($targetReturnedTax > 0 && $totalTaxableReturned > 0) {
                $lineTax = $isLast
                    ? round(max(0, $targetReturnedTax - $allocatedTax), 2)
                    : min(
                        round($targetReturnedTax * ($line['taxable_returned'] / $totalTaxableReturned), 2),
                        round(max(0, $targetReturnedTax - $allocatedTax), 2)
                    );
            } else {
                $lineTax = 0.00;
            }

            $allocatedTax = round($allocatedTax + $lineTax, 2);
            $line['prorated_tax'] = $lineTax;
            $line['refund_line_total'] = round($line['taxable_returned'] + $lineTax, 2);
        }
        unset($line);

        $returnedDiscount = $allocatedDiscount;
        $returnedTax = $allocatedTax;
        $returnCreditTotal = round(max(0, $returnedSubTotal - $returnedDiscount + $returnedTax), 2);

        // Exchange items calculation (Scenario 3)
        $exchangeSubTotal = 0.00;
        $exchangeLines = [];

        foreach ($exchangeItemsInput as $ex) {
            $qty = (int) ($ex['qty'] ?? $ex['quantity'] ?? 0);
            $unitPrice = round((float) ($ex['price'] ?? $ex['unit_price'] ?? 0), 2);
            if ($qty <= 0) {
                continue;
            }
            $lineTotal = round($qty * $unitPrice, 2);
            $exchangeSubTotal = round($exchangeSubTotal + $lineTotal, 2);

            $exchangeLines[] = [
                'sub_product_id' => (int) ($ex['sub_product_id'] ?? $ex['id'] ?? 0),
                'stock_id' => isset($ex['stock_id']) && $ex['stock_id'] !== '' ? (int) $ex['stock_id'] : null,
                'barcode' => $ex['barcode'] ?? null,
                'size_id' => isset($ex['size_id']) && $ex['size_id'] !== '' ? (int) $ex['size_id'] : null,
                'color_master_id' => isset($ex['color_id']) && $ex['color_id'] !== ''
                    ? (int) $ex['color_id']
                    : (isset($ex['color_master_id']) && $ex['color_master_id'] !== '' ? (int) $ex['color_master_id'] : null),
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $lineTotal,
            ];
        }

        $exchangeDiscount = 0.00;
        $exchangeTaxable = round(max(0, $exchangeSubTotal - $exchangeDiscount), 2);

        $exchangeTaxRate = (isset($options['exchange_tax_rate']) && $options['exchange_tax_rate'] !== null && $options['exchange_tax_rate'] !== '' && (float) $options['exchange_tax_rate'] > 0)
            ? round((float) $options['exchange_tax_rate'], 4)
            : $orderTaxRate;

        if ($exchangeTaxable > 0 && $exchangeTaxRate > 0) {
            // Equal-value exchange at the same tax rate -> match returnedTax exactly to avoid 1-cent rounding drift
            if (abs($exchangeTaxable - $totalTaxableReturned) < 0.005 && abs($exchangeTaxRate - $orderTaxRate) < 0.0001 && $returnedTax > 0) {
                $exchangeTax = $returnedTax;
            } else {
                $exchangeTax = round(($exchangeTaxable * $exchangeTaxRate) / 100, 2);
            }
        } else {
            $exchangeTax = 0.00;
        }

        $exchangeTotal = round($exchangeTaxable + $exchangeTax, 2);

        // Net tax adjustment: exchange_tax - returned_tax (< 0 pay back tax, > 0 collect tax, 0 even)
        $netTaxAmount = round($exchangeTax - $returnedTax, 2);
        $taxAction = $netTaxAmount < 0 ? 'refund' : ($netTaxAmount > 0 ? 'collect' : 'even');
        $scenario = count($exchangeLines) > 0
            ? 'exchange'
            : ($isReturningAllRemaining ? 'full_return' : 'partial_return');

        // Net settlement: positive => customer pays, negative => store refunds, 0 => even
        $netAmount = round($exchangeTotal - $returnCreditTotal, 2);
        $settlementMethod = $options['settlement_method'] ?? 'cash';

        $processingFee = 0.00;
        if ($netAmount > 0 && $settlementMethod === 'card') {
            $processingFee = round(($netAmount * 3) / 100, 2);
        }

        $customerPayableWithFee = $netAmount > 0 ? round($netAmount + $processingFee, 2) : 0.00;
        $refundDueToCustomer = $netAmount < 0 ? round(abs($netAmount), 2) : 0.00;

        return [
            'returned_lines' => $lineCalcs,
            'exchange_lines' => $exchangeLines,
            'is_returning_all_remaining' => $isReturningAllRemaining,
            'scenario' => $scenario,
            'return_type' => count($exchangeLines) > 0 ? 'exchange' : 'refund',
            'sales_tax_rate' => $orderTaxRate,
            'returned_sub_total' => $returnedSubTotal,
            'returned_discount' => $returnedDiscount,
            'returned_tax' => $returnedTax,
            'return_credit_total' => $returnCreditTotal,
            'exchange_sub_total' => $exchangeSubTotal,
            'exchange_discount' => $exchangeDiscount,
            'exchange_tax_rate' => $exchangeTaxRate,
            'exchange_tax' => $exchangeTax,
            'net_tax_amount' => $netTaxAmount,
            'tax_action' => $taxAction,
            'exchange_total' => $exchangeTotal,
            'net_amount' => $netAmount,
            'processing_fee' => $processingFee,
            'customer_payable_with_fee' => $customerPayableWithFee,
            'refund_due_to_customer' => $refundDueToCustomer,
        ];
    }

    /**
     * Atomically process a POS return or exchange.
     */
    public static function processPosReturn(int $orderId, array $payload, User $actingUser): OrderReturn
    {
        if (!DailyBalanceService::isSystemOpen()) {
            throw new \DomainException('POS day is closed. Please open the shop daily balance before processing a return.');
        }

        return DB::transaction(function () use ($orderId, $payload, $actingUser) {
            /** @var Order $order */
            $order = Order::with(['orderItems', 'orderBillingDetail', 'orderPaymentDetail'])
                ->where('id', $orderId)
                ->where('inventory_type_id', DailyBalanceService::getPosInventoryTypeId())
                ->where('sales_channel_id', DailyBalanceService::getPosSalesChannelId())
                ->lockForUpdate()
                ->first();

            if (!$order) {
                throw new \DomainException("POS Order #{$orderId} not found.");
            }

            $returnedItemsInput = $payload['returned_items'] ?? [];
            $exchangeItemsInput = $payload['exchange_items'] ?? [];
            $settlementMethod = $payload['settlement_method'] ?? 'cash';

            if (!in_array($settlementMethod, ['cash', 'card', 'none'], true)) {
                throw new \DomainException('Invalid settlement method selected.');
            }

            $calc = self::calculateTotals($order, $returnedItemsInput, $exchangeItemsInput, [
                'settlement_method' => $settlementMethod,
                'exchange_tax_rate' => $payload['exchange_tax_rate'] ?? null,
            ]);

            $netAmount = $calc['net_amount'];

            // Validate settlement details
            $customerCash = 0.00;
            $changeAmount = 0.00;
            $cardType = null;
            $cardLastFour = null;

            if ($netAmount > 0) {
                if ($settlementMethod === 'none') {
                    throw new \DomainException('Please choose Cash or Card to collect the balance due.');
                }

                if ($settlementMethod === 'cash') {
                    $customerCash = round((float) ($payload['customer_cash'] ?? 0), 2);
                    if ($customerCash < $netAmount) {
                        throw new \DomainException(
                            'Cash tendered ($' . number_format($customerCash, 2) . ') is less than balance due ($' . number_format($netAmount, 2) . ').'
                        );
                    }
                    $changeAmount = round($customerCash - $netAmount, 2);
                } elseif ($settlementMethod === 'card') {
                    $cardType = trim((string) ($payload['card_type'] ?? ''));
                    $cardLastFour = preg_replace('/\D/', '', (string) ($payload['card_last_four'] ?? ''));
                    if ($cardType === '' || strlen($cardLastFour) !== 4) {
                        throw new \DomainException('Please select a card type and enter the last 4 digits of the card.');
                    }
                }
            } elseif ($netAmount < 0) {
                if ($settlementMethod === 'none') {
                    $settlementMethod = 'cash';
                }
                if ($settlementMethod === 'card') {
                    $cardType = trim((string) ($payload['card_type'] ?? ($order->card_type ?? '')));
                    $cardLastFour = preg_replace('/\D/', '', (string) ($payload['card_last_four'] ?? ($order->card_last_four ?? '')));
                }
            } else {
                $settlementMethod = 'none';
            }

            // 1. Create OrderReturn header (original order sale columns remain untouched)
            $orderReturn = OrderReturn::create([
                'return_no' => self::generateReturnNo(),
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'processed_by' => $actingUser->id,
                'authorized_by' => $actingUser->id,
                'channel' => 'pos',
                'inventory_type_id' => $order->inventory_type_id,
                'sales_channel_id' => $order->sales_channel_id,
                'return_type' => $calc['return_type'],
                'status' => 'completed',
                'returned_sub_total' => $calc['returned_sub_total'],
                'returned_discount' => $calc['returned_discount'],
                'returned_tax' => $calc['returned_tax'],
                'sales_tax_rate' => $calc['exchange_tax_rate'] > 0 ? $calc['exchange_tax_rate'] : $calc['sales_tax_rate'],
                'return_credit_total' => $calc['return_credit_total'],
                'exchange_sub_total' => $calc['exchange_sub_total'],
                'exchange_discount' => $calc['exchange_discount'],
                'exchange_tax' => $calc['exchange_tax'],
                'net_tax_amount' => $calc['net_tax_amount'],
                'exchange_total' => $calc['exchange_total'],
                'net_amount' => $netAmount,
                'refunded_amount' => $calc['refund_due_to_customer'],
                'additional_paid_amount' => $netAmount > 0 ? $netAmount : 0.00,
                'processing_fee' => $calc['processing_fee'],
                'settlement_method' => $settlementMethod,
                'notes' => isset($payload['notes']) && trim((string) $payload['notes']) !== ''
                    ? trim((string) $payload['notes'])
                    : null,
                'completed_at' => Carbon::now(),
            ]);

            $restockTxTypeId = InventoryNoteFacade::getTransactionTypeId('pos_return_restock', 'POS Return Restock');
            $damagedTxTypeId = InventoryNoteFacade::getTransactionTypeId('pos_return_damaged', 'POS Return Damaged');
            $exchangeSaleTxTypeId = InventoryNoteFacade::getTransactionTypeId('pos_exchange_sale', 'POS Exchange Sale');

            // 2. Process returned items: create OrderReturnItem, update OrderItem.returned_quantity, restock MasterStock
            foreach ($calc['returned_lines'] as $line) {
                /** @var OrderItem $orderItem */
                $orderItem = $line['order_item'];
                $qty = $line['quantity'];
                $restock = $line['restock'];

                OrderReturnItem::create([
                    'order_return_id' => $orderReturn->id,
                    'order_item_id' => $orderItem->id,
                    'product_id' => $orderItem->product_id,
                    'sub_product_id' => $orderItem->sub_product_id,
                    'size_id' => $orderItem->size_id,
                    'color_master_id' => $orderItem->color_master_id,
                    'quantity' => $qty,
                    'unit_price' => $line['unit_price'],
                    'prorated_discount' => $line['prorated_discount'],
                    'prorated_tax' => $line['prorated_tax'],
                    'refund_line_total' => $line['refund_line_total'],
                    'reason' => $line['reason'],
                    'condition' => $line['condition'],
                    'restock' => $restock,
                    'restocked_at' => $restock ? Carbon::now() : null,
                ]);

                // Update returned_quantity on the order item
                $orderItem->returned_quantity = (int) ($orderItem->returned_quantity ?? 0) + $qty;
                $orderItem->save();

                // Update MasterStock & log inventory transaction
                $stock = self::findMasterStockForItem(
                    $orderItem->sub_product_id,
                    $orderItem->size_id,
                    $orderItem->color_master_id,
                    (int) ($order->inventory_type_id ?? 5)
                );

                if ($stock) {
                    $beforeQty = (int) $stock->stock_qty;
                    if ($restock) {
                        $stock->increment('stock_qty', $qty);
                        $stock->refresh();

                        InventoryNoteFacade::logTransaction(
                            $restockTxTypeId,
                            $stock,
                            $beforeQty,
                            (int) $stock->stock_qty,
                            +$qty,
                            $orderReturn->id,
                            'order_returns',
                            "POS Return {$orderReturn->return_no} (Order #{$order->id}) - Restocked ({$line['reason']})"
                        );
                    } else {
                        InventoryNoteFacade::logTransaction(
                            $damagedTxTypeId,
                            $stock,
                            $beforeQty,
                            $beforeQty,
                            0,
                            $orderReturn->id,
                            'order_returns',
                            "POS Return {$orderReturn->return_no} (Order #{$order->id}) - {$line['condition']} qty {$qty} not restocked ({$line['reason']})"
                        );
                    }
                }
            }

            // 3. Process exchange items: verify & deduct stock, insert new OrderItem rows
            foreach ($calc['exchange_lines'] as $ex) {
                $stock = null;
                if (!empty($ex['stock_id'])) {
                    $stock = MasterStock::where('id', $ex['stock_id'])->lockForUpdate()->first();
                }
                if (!$stock && !empty($ex['barcode'])) {
                    $stock = MasterStock::where('barcode', $ex['barcode'])
                        ->where('inventory_type_id', (int) ($order->inventory_type_id ?? 5))
                        ->lockForUpdate()
                        ->first();
                }
                if (!$stock) {
                    $stock = self::findMasterStockForItem(
                        $ex['sub_product_id'],
                        $ex['size_id'],
                        $ex['color_master_id'],
                        (int) ($order->inventory_type_id ?? 5)
                    );
                }

                if (!$stock) {
                    throw new \DomainException("Stock record not found for replacement product #{$ex['sub_product_id']}.");
                }

                if ((int) $stock->stock_qty < $ex['quantity']) {
                    throw new \DomainException(
                        "Insufficient stock for replacement item (requested {$ex['quantity']}, available {$stock->stock_qty})."
                    );
                }

                $subProduct = SubProductDbModel::find($ex['sub_product_id']);
                $parentProductId = $subProduct?->parent_product_id ?? $stock->product_id;

                OrderItem::create([
                    'order_id' => $order->id,
                    'inventory_type_id' => $order->inventory_type_id ?? 5,
                    'sales_channel_id' => $order->sales_channel_id ?? 3,
                    'product_id' => $parentProductId,
                    'sub_product_id' => $ex['sub_product_id'],
                    'size_id' => $ex['size_id'] ?? $stock->size_id,
                    'color_master_id' => $ex['color_master_id'] ?? $stock->color_master_id,
                    'quantity' => $ex['quantity'],
                    'returned_quantity' => 0,
                    'unit_price' => $ex['unit_price'],
                    'total_price' => $ex['total_price'],
                    'is_active' => 1,
                    'item_type' => 'exchange',
                    'order_return_id' => $orderReturn->id,
                ]);

                $beforeQty = (int) $stock->stock_qty;
                $stock->decrement('stock_qty', $ex['quantity']);
                $stock->refresh();

                InventoryNoteFacade::logTransaction(
                    $exchangeSaleTxTypeId,
                    $stock,
                    $beforeQty,
                    (int) $stock->stock_qty,
                    -$ex['quantity'],
                    $orderReturn->id,
                    'order_returns',
                    "POS Exchange {$orderReturn->return_no} (Order #{$order->id})"
                );
            }

            // 4. Record financial transaction (if net_amount != 0)
            if (abs($netAmount) >= 0.01) {
                $direction = $netAmount > 0 ? 'payment_in' : 'refund_out';
                $paymentMethodId = $settlementMethod === 'card' ? 2 : 1;

                $returnTx = OrderReturnTransaction::create([
                    'order_return_id' => $orderReturn->id,
                    'order_id' => $order->id,
                    'direction' => $direction,
                    'payment_method_id' => $paymentMethodId,
                    'payment_method' => $settlementMethod,
                    'amount' => round(abs($netAmount), 2),
                    'processing_fee' => $calc['processing_fee'],
                    'customer_cash' => $customerCash,
                    'change_amount' => $changeAmount,
                    'card_type' => $cardType ?: null,
                    'card_last_four' => $cardLastFour ?: null,
                    'processed_by' => $actingUser->id,
                ]);

                $orderBillingDetailId = $order->orderBillingDetail?->id
                    ?? $order->orderPaymentDetail?->order_billing_detail_id
                    ?? 0;

                $cardTypeId = null;
                if ($settlementMethod === 'card') {
                    $normalizedCardType = strtolower(trim((string) $cardType));
                    $cardTypeId = match (true) {
                        str_contains($normalizedCardType, 'visa') => 1,
                        str_contains($normalizedCardType, 'master') => 2,
                        str_contains($normalizedCardType, 'american') || str_contains($normalizedCardType, 'amex') => 3,
                        default => null,
                    };
                }

                $salesTaxRate = round(
                    (float) ($calc['exchange_tax_rate'] > 0 ? $calc['exchange_tax_rate'] : $calc['sales_tax_rate']),
                    2
                );

                // Store payment record in OrderPaymentDetail when it is an item exchange and customer pays balance due
                if ($calc['return_type'] === 'exchange' && $netAmount > 0) {
                    $netSalesTax = round((float) $calc['net_tax_amount'], 2);
                    $netSubTotal = round($netAmount - $netSalesTax, 2);

                    OrderPaymentDetail::create([
                        'order_id' => $order->id,
                        'order_billing_detail_id' => $orderBillingDetailId,
                        'payment_method_id' => $paymentMethodId,
                        'card_type_id' => $cardTypeId,
                        'card_last_four_digit' => $settlementMethod === 'card' ? ($cardLastFour ?: null) : null,
                        'sub_total' => $netSubTotal,
                        'shipping_fee_rate' => 0.00,
                        'shipping_fee' => 0.00,
                        'sales_tax_rate' => $salesTaxRate,
                        'sales_tax' => $netSalesTax,
                        'invoice_total' => round($netAmount, 2),
                        'processing_fee' => round((float) $calc['processing_fee'], 2),
                        'paid_amount' => round((float) $calc['customer_payable_with_fee'], 2),
                        'transaction_id' => $orderReturn->return_no,
                        'transaction_account_number' => $settlementMethod === 'card' && $cardLastFour
                            ? 'XXXX' . $cardLastFour
                            : null,
                        'transaction_account_type' => $settlementMethod === 'card'
                            ? ($cardType ?: 'Card')
                            : 'Cash',
                        'transaction_response_code' => 1,
                        'is_merged_qb' => 0,
                        'is_refund' => 0,
                        'payment_status' => OrderPaymentDetail::STATUS_PAID,
                        'order_return_id' => $orderReturn->id,
                        'order_return_transaction_id' => $returnTx->id,
                    ]);
                } elseif ($direction === 'refund_out') {
                    // Store refund record in OrderPaymentDetail with refunded status
                    $refundedAmount = round(abs($netAmount), 2);
                    $refundSalesTax = (float) ($calc['net_tax_amount'] ?? 0) < 0
                        ? round(abs((float) $calc['net_tax_amount']), 2)
                        : round((float) ($orderReturn->returned_tax ?? 0), 2);
                    $refundSubTotal = round(max(0, $refundedAmount - $refundSalesTax), 2);

                    OrderPaymentDetail::create([
                        'order_id' => $order->id,
                        'order_billing_detail_id' => $orderBillingDetailId,
                        'payment_method_id' => $paymentMethodId,
                        'card_type_id' => $cardTypeId,
                        'card_last_four_digit' => $settlementMethod === 'card' ? ($cardLastFour ?: null) : null,
                        'sub_total' => $refundSubTotal,
                        'shipping_fee_rate' => 0.00,
                        'shipping_fee' => 0.00,
                        'sales_tax_rate' => $salesTaxRate,
                        'sales_tax' => $refundSalesTax,
                        'invoice_total' => $refundedAmount,
                        'processing_fee' => round((float) ($calc['processing_fee'] ?? 0), 2),
                        'paid_amount' => $refundedAmount,
                        'transaction_id' => $orderReturn->return_no,
                        'transaction_account_number' => $settlementMethod === 'card' && $cardLastFour
                            ? 'XXXX' . $cardLastFour
                            : null,
                        'transaction_account_type' => $settlementMethod === 'card'
                            ? ($cardType ?: 'Card')
                            : 'Cash',
                        'transaction_response_code' => 1,
                        'is_merged_qb' => 0,
                        'is_refund' => 1,
                        'payment_status' => OrderPaymentDetail::STATUS_REFUNDED,
                        'order_return_id' => $orderReturn->id,
                        'order_return_transaction_id' => $returnTx->id,
                    ]);
                }
            }

            // 5. Update ONLY return/exchange summary fields on Order (keep original sale data immutable!)
            $order->load('orderItems');

            $returnedItemsCount = 0;
            $exchangeItemsCount = 0;
            $hasAnyReturned = false;
            $hasAnyExchange = false;
            $allItemsFullyReturned = true;

            foreach ($order->orderItems as $oi) {
                $retQty = (int) ($oi->returned_quantity ?? 0);
                $remaining = max(0, (int) $oi->quantity - $retQty);
                $returnedItemsCount += $retQty;

                if ($retQty > 0) {
                    $hasAnyReturned = true;
                }
                if (($oi->item_type ?? 'original') === 'exchange') {
                    $hasAnyExchange = true;
                    $exchangeItemsCount += (int) $oi->quantity;
                }
                if ($remaining > 0) {
                    $allItemsFullyReturned = false;
                }
            }

            $returnStatus = 'none';
            if ($allItemsFullyReturned && !$hasAnyExchange) {
                $returnStatus = 'full';
            } elseif ($hasAnyExchange) {
                $returnStatus = 'exchanged';
            } elseif ($hasAnyReturned) {
                $returnStatus = 'partial';
            }

            $order->update([
                'return_status' => $returnStatus,
                'returned_items_count' => $returnedItemsCount,
                'exchange_items_count' => $exchangeItemsCount,
                'returned_sub_total' => round((float) ($order->returned_sub_total ?? 0) + $calc['returned_sub_total'], 2),
                'returned_discount_amount' => round((float) ($order->returned_discount_amount ?? 0) + $calc['returned_discount'], 2),
                'returned_sales_tax' => round((float) ($order->returned_sales_tax ?? 0) + $calc['returned_tax'], 2),
                'returned_total' => round((float) ($order->returned_total ?? 0) + $calc['return_credit_total'], 2),
                'exchange_sub_total' => round((float) ($order->exchange_sub_total ?? 0) + $calc['exchange_sub_total'], 2),
                'exchange_sales_tax' => round((float) ($order->exchange_sales_tax ?? 0) + $calc['exchange_tax'], 2),
                'exchange_total' => round((float) ($order->exchange_total ?? 0) + $calc['exchange_total'], 2),
                'refunded_amount' => round((float) ($order->refunded_amount ?? 0) + $calc['refund_due_to_customer'], 2),
                'additional_paid_amount' => round((float) ($order->additional_paid_amount ?? 0) + ($netAmount > 0 ? $netAmount : 0), 2),
                'exchange_processing_fee' => round((float) ($order->exchange_processing_fee ?? 0) + $calc['processing_fee'], 2),
            ]);

            // 6. Sync Daily Balance cash drawer totals
            try {
                DailyBalanceService::syncTodayCashSales();
            } catch (\Throwable $e) {
                Log::warning('Failed to sync DailyBalance after POS return #' . $orderReturn->id . ': ' . $e->getMessage());
            }

            return $orderReturn->fresh([
                'order',
                'order.orderItems.subProduct',
                'order.orderItems.sizeDetail',
                'order.orderItems.colorDetail',
                'items.subProduct',
                'items.sizeDetail',
                'items.colorDetail',
                'exchangeOrderItems.subProduct',
                'exchangeOrderItems.sizeDetail',
                'exchangeOrderItems.colorDetail',
                'transactions',
                'processedByUser:id,name',
            ]);
        });
    }

    /**
     * Find and lock the matching MasterStock row for a given product variant + inventory type.
     */
    protected static function findMasterStockForItem(
        ?int $subProductId,
        ?int $sizeId,
        ?int $colorMasterId,
        int $inventoryTypeId
    ): ?MasterStock {
        if (!$subProductId) {
            return null;
        }

        $query = MasterStock::where('sub_product_id', $subProductId)
            ->where('inventory_type_id', $inventoryTypeId);

        if ($sizeId !== null) {
            $query->where('size_id', $sizeId);
        } else {
            $query->whereNull('size_id');
        }

        if ($colorMasterId !== null) {
            $query->where('color_master_id', $colorMasterId);
        } else {
            $query->whereNull('color_master_id');
        }

        $stock = $query->lockForUpdate()->first();

        // Fallback without inventory_type filter if stock row exists under another inventory type
        if (!$stock) {
            $fallback = MasterStock::where('sub_product_id', $subProductId);
            if ($sizeId !== null) {
                $fallback->where('size_id', $sizeId);
            }
            if ($colorMasterId !== null) {
                $fallback->where('color_master_id', $colorMasterId);
            }
            $stock = $fallback->lockForUpdate()->first();
        }

        return $stock;
    }

    // ==================== PHASE 2: ONLINE RMA LIFECYCLE ====================

    /**
     * Get quantities already reserved by open (non-completed/non-rejected/non-cancelled) RMAs
     * for each order_item_id on an order, preventing duplicate RMA submissions.
     *
     * @return array<int, int> [order_item_id => reserved_qty]
     */
    public static function getPendingOnlineReturnQuantities(int $orderId, ?int $excludeReturnId = null): array
    {
        $query = OrderReturnItem::query()
            ->join('order_returns', 'order_returns.id', '=', 'order_return_items.order_return_id')
            ->where('order_returns.order_id', $orderId)
            ->whereNull('order_returns.deleted_at')
            ->whereIn('order_returns.status', self::OPEN_RMA_STATUSES);

        if ($excludeReturnId !== null) {
            $query->where('order_returns.id', '!=', $excludeReturnId);
        }

        return $query
            ->selectRaw('order_return_items.order_item_id, SUM(order_return_items.quantity) as reserved_qty')
            ->groupBy('order_return_items.order_item_id')
            ->pluck('reserved_qty', 'order_item_id')
            ->map(fn ($v) => (int) $v)
            ->all();
    }

    /**
     * Create a new Online Return Merchandise Authorization (RMA) request.
     * Can be initiated by the customer (status = requested) or by an Admin (optional autoApprove = true).
     */
    public static function createOnlineRmaRequest(
        int $orderId,
        array $payload,
        ?User $actor = null,
        bool $autoApprove = false
    ): OrderReturn {
        return DB::transaction(function () use ($orderId, $payload, $actor, $autoApprove) {
            /** @var Order|null $order */
            $order = Order::with(['orderItems', 'orderPaymentDetail', 'orderBillingDetail', 'userDetails'])
                ->where('id', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                throw new \DomainException("Order #{$orderId} not found.");
            }

            if (isset($payload['enforce_owner_user_id']) && (int) $order->user_id !== (int) $payload['enforce_owner_user_id']) {
                throw new \DomainException('You are not authorized to request a return for this order.');
            }

            if ((int) ($order->payment_status ?? 0) !== 1 && (float) ($order->paid_amount ?? 0) <= 0) {
                throw new \DomainException('Returns can only be requested for paid orders.');
            }

            $returnedItemsInput = $payload['returned_items'] ?? [];
            if (empty($returnedItemsInput) || !is_array($returnedItemsInput)) {
                throw new \DomainException('Please select at least one item to return.');
            }

            // Guard against concurrent open RMAs exceeding returnable quantities
            $reservedByItem = self::getPendingOnlineReturnQuantities($order->id);
            $orderItemsById = $order->orderItems->keyBy('id');

            foreach ($returnedItemsInput as $row) {
                $oiId = (int) ($row['order_item_id'] ?? 0);
                $qty = (int) ($row['quantity'] ?? 0);
                if ($qty <= 0) {
                    continue;
                }
                $oi = $orderItemsById->get($oiId);
                if (!$oi) {
                    throw new \DomainException("Order item #{$oiId} does not belong to Order #{$order->id}.");
                }
                $alreadyReturned = (int) ($oi->returned_quantity ?? 0);
                $alreadyReserved = (int) ($reservedByItem[$oiId] ?? 0);
                $available = max(0, (int) $oi->quantity - $alreadyReturned - $alreadyReserved);
                if ($qty > $available) {
                    throw new \DomainException(
                        "Requested return quantity ({$qty}) exceeds available quantity ({$available}) for item #{$oiId}"
                        . ($alreadyReserved > 0 ? " ({$alreadyReserved} already in an open RMA)." : '.')
                    );
                }
            }

            $calc = self::calculateTotals($order, $returnedItemsInput, [], [
                'settlement_method' => 'card',
            ]);

            $status = $autoApprove ? 'approved' : 'requested';
            $now = Carbon::now();

            $customerNotes = isset($payload['customer_notes']) && trim((string) $payload['customer_notes']) !== ''
                ? trim((string) $payload['customer_notes'])
                : null;
            $adminNotes = isset($payload['admin_notes']) && trim((string) $payload['admin_notes']) !== ''
                ? trim((string) $payload['admin_notes'])
                : null;
            $notes = isset($payload['notes']) && trim((string) $payload['notes']) !== ''
                ? trim((string) $payload['notes'])
                : ($customerNotes ?: $adminNotes);

            $orderReturn = OrderReturn::create([
                'return_no' => self::generateReturnNo(),
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'processed_by' => $actor?->id,
                'authorized_by' => $autoApprove ? $actor?->id : null,
                'channel' => 'online',
                'inventory_type_id' => $order->inventory_type_id,
                'sales_channel_id' => $order->sales_channel_id,
                'return_type' => 'refund',
                'status' => $status,
                'approved_at' => $autoApprove ? $now : null,
                'approved_by' => $autoApprove ? $actor?->id : null,
                'returned_sub_total' => $calc['returned_sub_total'],
                'returned_discount' => $calc['returned_discount'],
                'returned_tax' => $calc['returned_tax'],
                'sales_tax_rate' => $calc['sales_tax_rate'],
                'return_credit_total' => $calc['return_credit_total'],
                'exchange_sub_total' => 0.00,
                'exchange_discount' => 0.00,
                'exchange_tax' => 0.00,
                'net_tax_amount' => $calc['net_tax_amount'],
                'exchange_total' => 0.00,
                'net_amount' => $calc['net_amount'],
                'refunded_amount' => 0.00,
                'additional_paid_amount' => 0.00,
                'processing_fee' => 0.00,
                'settlement_method' => 'authorize_net',
                'notes' => $notes,
                'customer_notes' => $customerNotes,
                'admin_notes' => $adminNotes,
            ]);

            foreach ($calc['returned_lines'] as $line) {
                /** @var OrderItem $orderItem */
                $orderItem = $line['order_item'];
                OrderReturnItem::create([
                    'order_return_id' => $orderReturn->id,
                    'order_item_id' => $orderItem->id,
                    'product_id' => $orderItem->product_id,
                    'sub_product_id' => $orderItem->sub_product_id,
                    'size_id' => $orderItem->size_id,
                    'color_master_id' => $orderItem->color_master_id,
                    'quantity' => $line['quantity'],
                    'inspected_quantity' => null,
                    'unit_price' => $line['unit_price'],
                    'prorated_discount' => $line['prorated_discount'],
                    'prorated_tax' => $line['prorated_tax'],
                    'refund_line_total' => $line['refund_line_total'],
                    'reason' => $line['reason'],
                    'condition' => $line['condition'],
                    'restock' => $line['restock'],
                    'restocked_at' => null,
                ]);
            }

            return $orderReturn->fresh([
                'order.orderBillingDetail',
                'order.userDetails',
                'items.subProduct',
                'items.sizeDetail',
                'items.colorDetail',
            ]);
        });
    }

    /**
     * Admin approves a customer-submitted Online RMA request (requested -> approved).
     */
    public static function approveOnlineRma(int $returnId, User $admin, ?string $adminNotes = null): OrderReturn
    {
        return DB::transaction(function () use ($returnId, $admin, $adminNotes) {
            $orderReturn = OrderReturn::where('id', $returnId)->lockForUpdate()->firstOrFail();

            if ($orderReturn->status !== 'requested') {
                throw new \DomainException("Only RMAs in 'requested' status can be approved (current status: {$orderReturn->status}).");
            }

            $updates = [
                'status' => 'approved',
                'approved_at' => Carbon::now(),
                'approved_by' => $admin->id,
                'authorized_by' => $admin->id,
            ];

            if ($adminNotes !== null && trim($adminNotes) !== '') {
                $updates['admin_notes'] = trim(
                    ($orderReturn->admin_notes ? $orderReturn->admin_notes . "\n" : '') . trim($adminNotes)
                );
            }

            $orderReturn->update($updates);

            return $orderReturn->fresh(['order', 'items']);
        });
    }

    /**
     * Admin rejects an Online RMA request (requested|approved -> rejected).
     */
    public static function rejectOnlineRma(int $returnId, User $admin, string $rejectionReason): OrderReturn
    {
        $reason = trim($rejectionReason);
        if ($reason === '') {
            throw new \DomainException('A rejection reason is required.');
        }

        return DB::transaction(function () use ($returnId, $admin, $reason) {
            $orderReturn = OrderReturn::where('id', $returnId)->lockForUpdate()->firstOrFail();

            if (!in_array($orderReturn->status, ['requested', 'approved'], true)) {
                throw new \DomainException("Cannot reject an RMA in '{$orderReturn->status}' status.");
            }

            $orderReturn->update([
                'status' => 'rejected',
                'rejected_at' => Carbon::now(),
                'rejection_reason' => mb_substr($reason, 0, 500),
                'authorized_by' => $admin->id,
            ]);

            return $orderReturn->fresh(['order', 'items']);
        });
    }

    /**
     * Cancel an Online RMA before the parcel is received/completed (requested|approved|label_created -> cancelled).
     */
    public static function cancelOnlineRma(
        int $returnId,
        ?User $actor = null,
        ?string $reason = null,
        ?int $enforceOwnerUserId = null
    ): OrderReturn {
        return DB::transaction(function () use ($returnId, $actor, $reason, $enforceOwnerUserId) {
            $orderReturn = OrderReturn::with('order')->where('id', $returnId)->lockForUpdate()->firstOrFail();

            if ($enforceOwnerUserId !== null) {
                $ownerId = (int) ($orderReturn->user_id ?: ($orderReturn->order->user_id ?? 0));
                if ($ownerId !== (int) $enforceOwnerUserId) {
                    throw new \DomainException('You are not authorized to cancel this return request.');
                }
            }

            if (!in_array($orderReturn->status, ['requested', 'approved', 'label_created'], true)) {
                throw new \DomainException("Cannot cancel an RMA in '{$orderReturn->status}' status.");
            }

            $noteLine = $reason && trim($reason) !== ''
                ? 'Cancelled: ' . trim($reason)
                : 'Cancelled by ' . ($actor?->name ?: 'user');

            $orderReturn->update([
                'status' => 'cancelled',
                'admin_notes' => trim(($orderReturn->admin_notes ? $orderReturn->admin_notes . "\n" : '') . $noteLine),
            ]);

            return $orderReturn->fresh(['order', 'items']);
        });
    }

    /**
     * Record manual return tracking (e.g. customer self-shipped) and move RMA to in_transit.
     */
    public static function recordManualReturnTracking(
        int $returnId,
        string $carrier,
        string $trackingNumber,
        User $admin,
        ?string $notes = null
    ): OrderReturn {
        $carrier = strtoupper(trim($carrier)) ?: 'USPS';
        $trackingNumber = trim($trackingNumber);
        if ($trackingNumber === '') {
            throw new \DomainException('Tracking number is required.');
        }

        return DB::transaction(function () use ($returnId, $carrier, $trackingNumber, $admin, $notes) {
            $orderReturn = OrderReturn::where('id', $returnId)->lockForUpdate()->firstOrFail();

            if (!in_array($orderReturn->status, ['requested', 'approved', 'label_created', 'in_transit'], true)) {
                throw new \DomainException("Cannot update return tracking when status is '{$orderReturn->status}'.");
            }

            $updates = [
                'carrier' => mb_substr($carrier, 0, 50),
                'tracking_number' => mb_substr($trackingNumber, 0, 100),
                'status' => 'in_transit',
                'approved_at' => $orderReturn->approved_at ?: Carbon::now(),
                'approved_by' => $orderReturn->approved_by ?: $admin->id,
            ];

            if ($notes !== null && trim($notes) !== '') {
                $updates['admin_notes'] = trim(
                    ($orderReturn->admin_notes ? $orderReturn->admin_notes . "\n" : '') . trim($notes)
                );
            }

            $orderReturn->update($updates);

            return $orderReturn->fresh(['order', 'items', 'returnShippingLabel']);
        });
    }

    /**
     * Warehouse marks parcel received and records per-item inspection (inspected_quantity, condition, restock).
     * Automatically recalculates refund totals + proportional sales tax if inspected quantities differ from requested.
     */
    public static function receiveAndInspectOnlineRma(
        int $returnId,
        array $inspectedItems,
        User $admin,
        ?string $adminNotes = null
    ): OrderReturn {
        return DB::transaction(function () use ($returnId, $inspectedItems, $admin, $adminNotes) {
            /** @var OrderReturn $orderReturn */
            $orderReturn = OrderReturn::with(['items', 'order.orderItems'])
                ->where('id', $returnId)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($orderReturn->status, ['approved', 'label_created', 'in_transit', 'received'], true)) {
                throw new \DomainException("Cannot receive/inspect an RMA in '{$orderReturn->status}' status.");
            }

            $byReturnItemId = collect($inspectedItems)->keyBy(fn ($row) => (int) ($row['order_return_item_id'] ?? $row['id'] ?? 0));
            $recalcInput = [];
            $itemInspectionMeta = [];

            foreach ($orderReturn->items as $retItem) {
                $row = $byReturnItemId->get($retItem->id);
                $inspectedQty = $row !== null && array_key_exists('inspected_quantity', $row)
                    ? max(0, min((int) $retItem->quantity, (int) $row['inspected_quantity']))
                    : (int) ($retItem->inspected_quantity ?? $retItem->quantity);

                $condition = $row !== null && in_array($row['condition'] ?? '', ['good', 'damaged', 'defective'], true)
                    ? $row['condition']
                    : ($retItem->condition ?: 'good');

                $restock = $row !== null && array_key_exists('restock', $row)
                    ? filter_var($row['restock'], FILTER_VALIDATE_BOOLEAN)
                    : ($condition === 'good');
                if ($condition !== 'good') {
                    $restock = false;
                }

                $inspectionNotes = $row !== null && array_key_exists('inspection_notes', $row)
                    ? trim((string) $row['inspection_notes']) ?: null
                    : $retItem->inspection_notes;

                $itemInspectionMeta[$retItem->id] = [
                    'inspected_quantity' => $inspectedQty,
                    'condition' => $condition,
                    'restock' => $restock,
                    'inspection_notes' => $inspectionNotes,
                ];

                if ($inspectedQty > 0) {
                    $recalcInput[] = [
                        'order_item_id' => $retItem->order_item_id,
                        'quantity' => $inspectedQty,
                        'reason' => $retItem->reason,
                        'condition' => $condition,
                        'restock' => $restock,
                    ];
                }
            }

            if (empty($recalcInput)) {
                throw new \DomainException('At least one item must have an inspected quantity greater than 0 to receive this return.');
            }

            $calc = self::calculateTotals($orderReturn->order, $recalcInput, [], [
                'settlement_method' => 'card',
            ]);
            $calcByOrderItemId = collect($calc['returned_lines'])->keyBy('order_item_id');

            foreach ($orderReturn->items as $retItem) {
                $meta = $itemInspectionMeta[$retItem->id];
                $lineCalc = $calcByOrderItemId->get($retItem->order_item_id);

                $retItem->update([
                    'inspected_quantity' => $meta['inspected_quantity'],
                    'condition' => $meta['condition'],
                    'restock' => $meta['restock'],
                    'inspection_notes' => $meta['inspection_notes'],
                    'prorated_discount' => $lineCalc ? $lineCalc['prorated_discount'] : 0.00,
                    'prorated_tax' => $lineCalc ? $lineCalc['prorated_tax'] : 0.00,
                    'refund_line_total' => $lineCalc ? $lineCalc['refund_line_total'] : 0.00,
                ]);
            }

            $now = Carbon::now();
            $updates = [
                'status' => 'received',
                'received_at' => $orderReturn->received_at ?: $now,
                'received_by' => $admin->id,
                'inspected_at' => $now,
                'returned_sub_total' => $calc['returned_sub_total'],
                'returned_discount' => $calc['returned_discount'],
                'returned_tax' => $calc['returned_tax'],
                'sales_tax_rate' => $calc['sales_tax_rate'],
                'return_credit_total' => $calc['return_credit_total'],
                'net_tax_amount' => $calc['net_tax_amount'],
                'net_amount' => $calc['net_amount'],
            ];

            if ($adminNotes !== null && trim($adminNotes) !== '') {
                $updates['admin_notes'] = trim(
                    ($orderReturn->admin_notes ? $orderReturn->admin_notes . "\n" : '') . trim($adminNotes)
                );
            }

            $orderReturn->update($updates);

            return $orderReturn->fresh([
                'order',
                'items.subProduct',
                'items.sizeDetail',
                'items.colorDetail',
                'returnShippingLabel.uspsProfile',
            ]);
        });
    }

    /**
     * Complete an inspected Online RMA:
     *   1. Issues Authorize.Net refund (or void fallback) when refund_mode === 'gateway', or records manual refund.
     *   2. Restocks sellable items into MasterStock (online_return_restock) and logs damaged items (online_return_damaged).
     *   3. Updates order_items.returned_quantity & ONLY return summary columns on Order (original sale data stays immutable).
     *   4. Records OrderReturnTransaction with gateway_transaction_id & is_merged_qb = false.
     */
    public static function completeOnlineRefund(int $returnId, array $settlementOptions, User $admin): OrderReturn
    {
        /** @var OrderReturn $preCheck */
        $preCheck = OrderReturn::with(['order.orderPaymentDetail', 'items'])
            ->where('id', $returnId)
            ->firstOrFail();

        if ($preCheck->status === 'completed') {
            throw new \DomainException('This return has already been refunded and completed.');
        }

        if ($preCheck->status !== 'received') {
            throw new \DomainException(
                "Return must be received and inspected before issuing a refund (current status: {$preCheck->status})."
            );
        }

        $deductReturnShipping = filter_var($settlementOptions['deduct_return_shipping'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $shippingDeduction = $deductReturnShipping
            ? round(max(0, (float) ($preCheck->return_shipping_fee ?? 0)), 2)
            : 0.00;

        $finalRefundAmount = round(max(0, (float) $preCheck->return_credit_total - $shippingDeduction), 2);
        if ($finalRefundAmount <= 0) {
            throw new \DomainException('Calculated refund amount must be greater than $0.00.');
        }

        $refundMode = ($settlementOptions['refund_mode'] ?? 'gateway') === 'manual' ? 'manual' : 'gateway';
        $order = $preCheck->order;
        $orderPayment = $order->orderPaymentDetail;

        $gatewayTransactionId = null;
        $gatewayResponseCode = null;
        $settlementMethod = 'authorize_net';
        $paymentMethodId = 2;
        $cardLastFour = $orderPayment->card_last_four_digit ?? $order->card_last_four ?? null;

        // 1. Execute Authorize.Net refund BEFORE acquiring DB write transaction so we never hold row locks across network I/O
        if ($refundMode === 'gateway') {
            $gatewayResult = PaymentFacade::refundOnlinePayment(
                $order,
                $finalRefundAmount,
                $settlementOptions['ref_transaction_id'] ?? null,
                $settlementOptions['card_last_four'] ?? null,
                true,
                $preCheck->return_no
            );

            if (($gatewayResult['status'] ?? 'error') !== 'success') {
                throw new \DomainException(
                    'Authorize.Net refund failed: ' . ($gatewayResult['message'] ?? 'Unknown gateway error.')
                );
            }

            $gatewayTransactionId = $gatewayResult['transaction_id'] ?? null;
            $gatewayResponseCode = $gatewayResult['response_code'] ?? null;
            $settlementMethod = ($gatewayResult['action'] ?? 'refund') === 'void'
                ? 'authorize_net_void'
                : 'authorize_net';
            $paymentMethodId = 2;
        } else {
            $manualMethod = trim((string) ($settlementOptions['manual_method'] ?? 'manual_card')) ?: 'manual_card';
            $settlementMethod = mb_substr($manualMethod, 0, 50);
            $paymentMethodId = str_contains(strtolower($manualMethod), 'cash') ? 1 : 2;
            $gatewayTransactionId = isset($settlementOptions['manual_reference']) && trim((string) $settlementOptions['manual_reference']) !== ''
                ? trim((string) $settlementOptions['manual_reference'])
                : null;
            $gatewayResponseCode = 'MANUAL';
        }

        // 2. Atomically persist restock, inventory log, return transaction, and immutable-safe Order return summaries
        return DB::transaction(function () use (
            $returnId,
            $admin,
            $orderPayment,
            $finalRefundAmount,
            $shippingDeduction,
            $settlementMethod,
            $paymentMethodId,
            $cardLastFour,
            $gatewayTransactionId,
            $gatewayResponseCode,
            $settlementOptions
        ) {
            /** @var OrderReturn $orderReturn */
            $orderReturn = OrderReturn::with(['items', 'order.orderItems'])
                ->where('id', $returnId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($orderReturn->status === 'completed') {
                throw new \DomainException('This return has already been refunded and completed.');
            }

            /** @var Order $order */
            $order = Order::with(['orderItems', 'orderBillingDetail'])
                ->where('id', $orderReturn->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $orderItemsById = $order->orderItems->keyBy('id');
            $restockTxTypeId = InventoryNoteFacade::getTransactionTypeId('online_return_restock', 'Online Return Restock');
            $damagedTxTypeId = InventoryNoteFacade::getTransactionTypeId('online_return_damaged', 'Online Return Damaged');
            $now = Carbon::now();

            foreach ($orderReturn->items as $retItem) {
                $effectiveQty = (int) ($retItem->inspected_quantity ?? $retItem->quantity);
                if ($effectiveQty <= 0) {
                    continue;
                }

                /** @var OrderItem|null $orderItem */
                $orderItem = $orderItemsById->get($retItem->order_item_id);
                if ($orderItem) {
                    $orderItem->returned_quantity = (int) ($orderItem->returned_quantity ?? 0) + $effectiveQty;
                    $orderItem->save();
                }

                $stock = self::findMasterStockForItem(
                    $retItem->sub_product_id,
                    $retItem->size_id,
                    $retItem->color_master_id,
                    (int) ($order->inventory_type_id ?? 1)
                );

                $shouldRestock = (bool) $retItem->restock && ($retItem->condition === 'good');

                if ($stock) {
                    $beforeQty = (int) $stock->stock_qty;
                    if ($shouldRestock) {
                        $stock->increment('stock_qty', $effectiveQty);
                        $stock->refresh();

                        InventoryNoteFacade::logTransaction(
                            $restockTxTypeId,
                            $stock,
                            $beforeQty,
                            (int) $stock->stock_qty,
                            +$effectiveQty,
                            $orderReturn->id,
                            'order_returns',
                            "Online Return {$orderReturn->return_no} (Order #{$order->id}) - Restocked ({$retItem->reason})"
                        );
                    } else {
                        InventoryNoteFacade::logTransaction(
                            $damagedTxTypeId,
                            $stock,
                            $beforeQty,
                            $beforeQty,
                            0,
                            $orderReturn->id,
                            'order_returns',
                            "Online Return {$orderReturn->return_no} (Order #{$order->id}) - {$retItem->condition} qty {$effectiveQty} not restocked ({$retItem->reason})"
                        );
                    }
                }

                if ($shouldRestock) {
                    $retItem->update(['restocked_at' => $now]);
                }
            }

            // Record OrderReturnTransaction (with QuickBooks sync flag initialized to false)
            $returnTx = OrderReturnTransaction::create([
                'order_return_id' => $orderReturn->id,
                'order_id' => $order->id,
                'direction' => 'refund_out',
                'payment_method_id' => $paymentMethodId,
                'payment_method' => $settlementMethod,
                'amount' => $finalRefundAmount,
                'processing_fee' => 0.00,
                'customer_cash' => 0.00,
                'change_amount' => 0.00,
                'card_type' => $order->card_type ?: null,
                'card_last_four' => $cardLastFour ?: null,
                'gateway_transaction_id' => $gatewayTransactionId,
                'gateway_response_code' => $gatewayResponseCode,
                'is_merged_qb' => false,
                'processed_by' => $admin->id,
            ]);

            // Record refund in OrderPaymentDetail so payments & refunds share one unified ledger & QuickBooks sync flow
            $orderBillingDetailId = $order->orderBillingDetail?->id
                ?? $orderPayment?->order_billing_detail_id
                ?? 0;

            $cardTypeLabel = trim((string) (
                $order->card_type
                ?: ($orderPayment?->transaction_account_type ?? '')
            ));
            $cardTypeId = $orderPayment?->card_type_id;
            if ((int) $paymentMethodId === 1) {
                $cardTypeId = null;
                $accountType = 'Cash';
            } else {
                if (!$cardTypeId && $cardTypeLabel !== '') {
                    $lcCard = strtolower($cardTypeLabel);
                    $cardTypeId = match (true) {
                        str_contains($lcCard, 'visa') => 1,
                        str_contains($lcCard, 'master') => 2,
                        str_contains($lcCard, 'american') || str_contains($lcCard, 'amex') => 3,
                        default => null,
                    };
                }
                $accountType = $cardTypeLabel !== '' ? $cardTypeLabel : 'Card';
            }

            $returnedNetSub = round(
                max(0, (float) ($orderReturn->returned_sub_total ?? 0) - (float) ($orderReturn->returned_discount ?? 0)),
                2
            );
            $returnedTax = round((float) ($orderReturn->returned_tax ?? 0), 2);

            OrderPaymentDetail::create([
                'order_id' => $order->id,
                'order_billing_detail_id' => $orderBillingDetailId,
                'payment_method_id' => $paymentMethodId,
                'card_type_id' => $cardTypeId,
                'card_holder_name' => $orderPayment?->card_holder_name,
                'card_last_four_digit' => (int) $paymentMethodId === 2 ? ($cardLastFour ?: null) : null,
                'sub_total' => $returnedNetSub,
                'shipping_fee_rate' => 0.00,
                'shipping_fee' => $shippingDeduction,
                'sales_tax_rate' => (float) ($orderPayment?->sales_tax_rate ?? 0.00),
                'sales_tax' => $returnedTax,
                'invoice_total' => $finalRefundAmount,
                'processing_fee' => 0.00,
                'paid_amount' => $finalRefundAmount,
                'transaction_id' => $gatewayTransactionId ?: $orderReturn->return_no,
                'transaction_account_number' => ((int) $paymentMethodId === 2 && $cardLastFour)
                    ? ('XXXX' . $cardLastFour)
                    : null,
                'transaction_account_type' => $accountType,
                'transaction_response_code' => is_numeric($gatewayResponseCode)
                    ? (int) $gatewayResponseCode
                    : 1,
                'is_merged_qb' => 0,
                'is_refund' => 1,
                'payment_status' => OrderPaymentDetail::STATUS_REFUNDED,
                'order_return_id' => $orderReturn->id,
                'order_return_transaction_id' => $returnTx->id,
            ]);

            $adminNotesAppend = isset($settlementOptions['admin_notes']) && trim((string) $settlementOptions['admin_notes']) !== ''
                ? trim((string) $settlementOptions['admin_notes'])
                : null;
            if ($shippingDeduction > 0) {
                $feeNote = 'Deducted return shipping fee: $' . number_format($shippingDeduction, 2);
                $adminNotesAppend = $adminNotesAppend ? ($adminNotesAppend . "\n" . $feeNote) : $feeNote;
            }

            $orderReturn->update([
                'status' => 'completed',
                'refunded_amount' => $finalRefundAmount,
                'settlement_method' => $settlementMethod,
                'processed_by' => $admin->id,
                'authorized_by' => $admin->id,
                'completed_at' => $now,
                'admin_notes' => $adminNotesAppend
                    ? trim(($orderReturn->admin_notes ? $orderReturn->admin_notes . "\n" : '') . $adminNotesAppend)
                    : $orderReturn->admin_notes,
            ]);

            // Update ONLY return summary fields on Order (NEVER mutate original sale fields!)
            $order->load('orderItems');
            $returnedItemsCount = 0;
            $hasAnyReturned = false;
            $hasAnyExchange = false;
            $allItemsFullyReturned = true;

            foreach ($order->orderItems as $oi) {
                $retQty = (int) ($oi->returned_quantity ?? 0);
                $remaining = max(0, (int) $oi->quantity - $retQty);
                $returnedItemsCount += $retQty;

                if ($retQty > 0) {
                    $hasAnyReturned = true;
                }
                if (($oi->item_type ?? 'original') === 'exchange') {
                    $hasAnyExchange = true;
                }
                if ($remaining > 0) {
                    $allItemsFullyReturned = false;
                }
            }

            $returnStatus = 'none';
            if ($allItemsFullyReturned && !$hasAnyExchange) {
                $returnStatus = 'full';
            } elseif ($hasAnyExchange) {
                $returnStatus = 'exchanged';
            } elseif ($hasAnyReturned) {
                $returnStatus = 'partial';
            }

            $order->update([
                'return_status' => $returnStatus,
                'returned_items_count' => $returnedItemsCount,
                'returned_sub_total' => round((float) ($order->returned_sub_total ?? 0) + (float) $orderReturn->returned_sub_total, 2),
                'returned_discount_amount' => round((float) ($order->returned_discount_amount ?? 0) + (float) $orderReturn->returned_discount, 2),
                'returned_sales_tax' => round((float) ($order->returned_sales_tax ?? 0) + (float) $orderReturn->returned_tax, 2),
                'returned_total' => round((float) ($order->returned_total ?? 0) + (float) $orderReturn->return_credit_total, 2),
                'refunded_amount' => round((float) ($order->refunded_amount ?? 0) + $finalRefundAmount, 2),
            ]);

            return $orderReturn->fresh([
                'order',
                'order.orderItems.subProduct',
                'order.orderBillingDetail',
                'order.userDetails',
                'items.subProduct',
                'items.sizeDetail',
                'items.colorDetail',
                'transactions',
                'returnShippingLabel.uspsProfile',
                'processedByUser:id,name',
            ]);
        });
    }
}
