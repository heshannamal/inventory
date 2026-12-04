<?php

namespace App\Services;

use App\Models\MasterStock;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\OrderReturnItem;
use App\Models\OrderReturnTransaction;
use App\Models\SubProductDbModel;
use App\Models\User;
use Carbon\Carbon;
use domain\Facades\InventoryFacade\InventoryNoteFacade;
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

            $condition = in_array($row['condition'] ?? 'good', ['good', 'damaged', 'defective'], true)
                ? $row['condition']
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
            $order = Order::with('orderItems')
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

                OrderReturnTransaction::create([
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
}
