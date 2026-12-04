<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\SalesChannelSubProduct;
use App\Models\SubProductDbModel;
use App\Services\DailyBalanceService;
use App\Services\OrderReturnService;
use Illuminate\Http\Request;

class PosOrderReturnController extends Controller
{
    public function create(Request $request, $id)
    {
        $order = Order::with([
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'returns.items.subProduct',
            'returns.transactions',
        ])
            ->where('inventory_type_id', DailyBalanceService::getPosInventoryTypeId())
            ->where('sales_channel_id', DailyBalanceService::getPosSalesChannelId())
            ->findOrFail($id);

        // Parse preselected order_item IDs from ?items=1,2,3
        $preselectedIds = collect(explode(',', (string) $request->query('items', '')))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->values()
            ->all();

        // Load available POS sub-products for quick exchange product selection
        $allowedSubProductIds = SalesChannelSubProduct::where('sales_channel_id', DailyBalanceService::getPosSalesChannelId())
            ->where('is_active', 1)
            ->whereHas('masterStock', function ($query) {
                $query->where('stock_qty', '>', 0);
            })
            ->pluck('sub_product_id')
            ->toArray();

        $subProducts = SubProductDbModel::with([
            'productDetails',
            'masterStock' => function ($q) {
                $q->where('stock_qty', '>', 0)->with(['size', 'color']);
            },
        ])
            ->where('active', 1)
            ->whereIn('id', $allowedSubProductIds)
            ->get();

        $exchangeCatalog = $subProducts->map(function ($sub) {
            $stocks = $sub->masterStock->map(function ($st) {
                return [
                    'stock_id' => $st->id,
                    'barcode' => $st->barcode,
                    'size_id' => $st->size_id,
                    'size_name' => $st->size?->size_name ?? 'Standard',
                    'color_master_id' => $st->color_master_id,
                    'color_hex' => $st->color?->hex ?? null,
                    'color_name' => $st->color?->pantone_code ?? null,
                    'stock_qty' => (int) $st->stock_qty,
                    'unit_price' => (float) ($st->unit_price ?? 0),
                ];
            })->values();

            $minPrice = $stocks->min('unit_price') ?? 0;

            return [
                'id' => $sub->id,
                'sub_product_no' => $sub->sub_product_no,
                'name' => $sub->product_name ?? ($sub->productDetails?->product_name ?? 'N/A'),
                'img' => $sub->mockup_img_1
                    ? 'https://encr.co/assets/' . $sub->mockup_img_1
                    : asset('assets/img/products/default_product.png'),
                'price' => (float) $minPrice,
                'total_stock' => (int) $stocks->sum('stock_qty'),
                'stocks' => $stocks,
            ];
        })->filter(fn ($p) => $p['total_stock'] > 0)->values();

        $effectiveTaxRate = OrderReturnService::resolveOrderTaxRate($order);

        return view('pages.pos.pos_order.return', [
            'order' => $order,
            'effectiveTaxRate' => $effectiveTaxRate,
            'preselectedIds' => $preselectedIds,
            'exchangeCatalog' => $exchangeCatalog,
            'reasons' => OrderReturnService::REASONS,
            'conditions' => OrderReturnService::CONDITIONS,
            'isShopOpen' => DailyBalanceService::isSystemOpen(),
        ]);
    }

    public function preview(Request $request, $id)
    {
        try {
            $order = Order::with('orderItems')
                ->where('inventory_type_id', DailyBalanceService::getPosInventoryTypeId())
                ->where('sales_channel_id', DailyBalanceService::getPosSalesChannelId())
                ->findOrFail($id);

            $calc = OrderReturnService::calculateTotals(
                $order,
                $request->input('returned_items', []),
                $request->input('exchange_items', []),
                [
                    'settlement_method' => $request->input('settlement_method', 'cash'),
                    'exchange_tax_rate' => $request->input('exchange_tax_rate'),
                ]
            );

            return response()->json([
                'success' => true,
                'calculation' => [
                    'return_type' => $calc['return_type'],
                    'scenario' => $calc['scenario'],
                    'sales_tax_rate' => $calc['sales_tax_rate'],
                    'returned_sub_total' => $calc['returned_sub_total'],
                    'returned_discount' => $calc['returned_discount'],
                    'returned_tax' => $calc['returned_tax'],
                    'return_credit_total' => $calc['return_credit_total'],
                    'exchange_sub_total' => $calc['exchange_sub_total'],
                    'exchange_discount' => $calc['exchange_discount'],
                    'exchange_tax_rate' => $calc['exchange_tax_rate'],
                    'exchange_tax' => $calc['exchange_tax'],
                    'net_tax_amount' => $calc['net_tax_amount'],
                    'tax_action' => $calc['tax_action'],
                    'exchange_total' => $calc['exchange_total'],
                    'net_amount' => $calc['net_amount'],
                    'processing_fee' => $calc['processing_fee'],
                    'customer_payable_with_fee' => $calc['customer_payable_with_fee'],
                    'refund_due_to_customer' => $calc['refund_due_to_customer'],
                ],
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'returned_items' => 'required|array|min:1',
            'returned_items.*.order_item_id' => 'required|integer',
            'returned_items.*.quantity' => 'required|integer|min:1',
            'returned_items.*.reason' => 'nullable|string|max:100',
            'returned_items.*.condition' => 'nullable|in:good,damaged,defective',
            'returned_items.*.restock' => 'nullable|boolean',
            'exchange_items' => 'nullable|array',
            'exchange_items.*.sub_product_id' => 'required_with:exchange_items|integer',
            'exchange_items.*.stock_id' => 'nullable|integer',
            'exchange_items.*.barcode' => 'nullable|string',
            'exchange_items.*.size_id' => 'nullable|integer',
            'exchange_items.*.color_id' => 'nullable|integer',
            'exchange_items.*.color_master_id' => 'nullable|integer',
            'exchange_items.*.qty' => 'required_with:exchange_items|integer|min:1',
            'exchange_items.*.price' => 'required_with:exchange_items|numeric|min:0',
            'settlement_method' => 'nullable|in:cash,card,none',
            'customer_cash' => 'nullable|numeric|min:0',
            'card_type' => 'nullable|string|max:50',
            'card_last_four' => 'nullable|string|max:10',
            'exchange_tax_rate' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $orderReturn = OrderReturnService::processPosReturn(
                (int) $id,
                $validated,
                auth()->user()
            );

            return response()->json([
                'success' => true,
                'message' => $orderReturn->return_type === 'exchange'
                    ? "Exchange {$orderReturn->return_no} completed successfully."
                    : "Return & refund {$orderReturn->return_no} completed successfully.",
                'order_return' => $orderReturn,
                'receipt_url' => route('posOrder.return.receipt', $orderReturn->id),
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process return: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function receipt($returnId)
    {
        $orderReturn = OrderReturn::with([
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
        ])->findOrFail($returnId);

        return view('pages.pos.pos_order.return_receipt', [
            'orderReturn' => $orderReturn,
        ]);
    }
}
