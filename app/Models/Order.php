<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use App\Models\InventoryType;

class Order extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'user_id',
        'inventory_type_id',
        'sales_channel_id',
        'sub_total',
        'items_count',
        'payment_status',
        'payment_method_id',
        'fulfillment_status',
        'return_status',
        'shipping_fee',
        'shipping_fee_rate',
        'sales_tax',
        'sales_tax_rate',
        'invoice_total',
        'original_invoice_total',
        'other_fee',
        'balance_invoice',
        'processing_fee',
        'paid_amount',
        'refunded_amount',
        'returned_items_count',
        'exchange_items_count',
        'returned_sub_total',
        'returned_discount_amount',
        'returned_sales_tax',
        'returned_total',
        'exchange_sub_total',
        'exchange_sales_tax',
        'exchange_total',
        'additional_paid_amount',
        'exchange_processing_fee',
        'shipping_method_id',
        'shipping_address',
        'shipping_street',
        'shipping_city',
        'shipping_state',
        'shipping_country',
        'shipping_postal_code',
        'shipping_phone',

        'payment_method',
        'customer_cash',
        'balance',

        'discount_type',
        'discount_value',
        'discount_amount',

        'card_type',
        'card_last_four',

        'shipping_address',
        'shipping_country',
        'shipping_postal_code',
        'shipping_phone',
    ];

    public function shopifyOrderMatch()
    {
        return $this->hasOne(ShopifyOrderMatch::class, 'order_id');
    }

    public function isShopifyPosOrder(): bool
    {
        return Schema::hasTable('shopify_order_matches')
            && $this->shopifyOrderMatch()->exists();
    }

    public function scopeWithoutShopifyPosOrders($query)
    {
        return Schema::hasTable('shopify_order_matches')
            ? $query->whereDoesntHave('shopifyOrderMatch')
            : $query;
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

    public function userDetails()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customerDetails()
    {
        return $this->hasOne(CustomerDetail::class, 'user_id', 'user_id');
    }

    public function shippingMethodDetail()
    {
        return $this->belongsTo(ShippingMethod::class, 'shipping_method_id');
    }

    public function paymentMethodDetail()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function inventoryType()
    {
        return $this->belongsTo(InventoryType::class, 'inventory_type_id');
    }

    public function salesChannel()
    {
        return $this->belongsTo(SalesChannel::class, 'sales_channel_id');
    }

    /**
     * Get the outbound shipping label associated with the order.
     */
    public function shippingLabel()
    {
        return $this->hasOne(ShippingLabel::class, 'order_id')
            ->where('direction', 'outbound');
    }

    /**
     * Get return shipping labels generated for RMAs on this order.
     */
    public function returnShippingLabels()
    {
        return $this->hasMany(ShippingLabel::class, 'order_id')
            ->where('direction', 'return')
            ->orderByDesc('id');
    }

    /**
     * Get the packing slip associated with the order.
     */
    public function packingSlip()
    {
        return $this->hasOne(PackingSlip::class, 'order_id');
    }

    public function orderBillingDetail()
    {
        return $this->hasOne(OrderBillingDetail::class, 'order_id');
    }

    public function orderPaymentDetail()
    {
        return $this->hasOne(OrderPaymentDetail::class, 'order_id')->where('is_refund', 0);
    }

    public function orderPaymentDetails()
    {
        return $this->hasMany(OrderPaymentDetail::class, 'order_id');
    }

    public function subProduct()
    {
        return $this->belongsTo(SubProductDbModel::class,'sub_product_id');
    }

    protected $appends = [
        'has_returns',
        'net_items_count',
        'net_sub_total',
        'net_discount_amount',
        'net_sales_tax',
        'net_tax_adjustment',
        'net_adjustment',
        'net_invoice_total',
        'net_paid_amount',
    ];

    /**
     * SQL expression helpers for net order figures (original sale - returns + exchanges).
     */
    public static function netInvoiceTotalSql(string $table = 'orders'): string
    {
        return "({$table}.invoice_total - COALESCE({$table}.returned_total, 0) + COALESCE({$table}.exchange_total, 0))";
    }

    public static function netSubTotalSql(string $table = 'orders'): string
    {
        return "({$table}.sub_total - COALESCE({$table}.returned_sub_total, 0) + COALESCE({$table}.exchange_sub_total, 0))";
    }

    public static function netSalesTaxSql(string $table = 'orders'): string
    {
        return "({$table}.sales_tax - COALESCE({$table}.returned_sales_tax, 0) + COALESCE({$table}.exchange_sales_tax, 0))";
    }

    public function getHasReturnsAttribute(): bool
    {
        return ($this->return_status ?? 'none') !== 'none'
            || (int) ($this->returned_items_count ?? 0) > 0
            || (float) ($this->returned_total ?? 0) > 0
            || (float) ($this->refunded_amount ?? 0) > 0;
    }

    public function getNetItemsCountAttribute(): int
    {
        return max(
            0,
            (int) ($this->items_count ?? 0)
            - (int) ($this->returned_items_count ?? 0)
            + (int) ($this->exchange_items_count ?? 0)
        );
    }

    public function getNetSubTotalAttribute(): float
    {
        return round(
            max(
                0,
                (float) ($this->sub_total ?? 0)
                - (float) ($this->returned_sub_total ?? 0)
                + (float) ($this->exchange_sub_total ?? 0)
            ),
            2
        );
    }

    public function getNetDiscountAmountAttribute(): float
    {
        return round(
            max(
                0,
                (float) ($this->discount_amount ?? 0)
                - (float) ($this->returned_discount_amount ?? 0)
            ),
            2
        );
    }

    public function getNetSalesTaxAttribute(): float
    {
        return round(
            max(
                0,
                (float) ($this->sales_tax ?? 0)
                - (float) ($this->returned_sales_tax ?? 0)
                + (float) ($this->exchange_sales_tax ?? 0)
            ),
            2
        );
    }

    public function getNetTaxAdjustmentAttribute(): float
    {
        return round(
            (float) ($this->exchange_sales_tax ?? 0) - (float) ($this->returned_sales_tax ?? 0),
            2
        );
    }

    public function getNetAdjustmentAttribute(): float
    {
        return round(
            (float) ($this->exchange_total ?? 0) - (float) ($this->returned_total ?? 0),
            2
        );
    }

    public function getNetInvoiceTotalAttribute(): float
    {
        return round(
            max(
                0,
                (float) ($this->invoice_total ?? 0)
                - (float) ($this->returned_total ?? 0)
                + (float) ($this->exchange_total ?? 0)
            ),
            2
        );
    }

    public function getNetPaidAmountAttribute(): float
    {
        return round(
            max(
                0,
                (float) ($this->paid_amount ?? 0)
                + (float) ($this->additional_paid_amount ?? 0)
                + (float) ($this->exchange_processing_fee ?? 0)
                - (float) ($this->refunded_amount ?? 0)
            ),
            2
        );
    }

    public function returns()
    {
        return $this->hasMany(OrderReturn::class, 'order_id')->orderByDesc('id');
    }

    public function returnTransactions()
    {
        return $this->hasMany(OrderReturnTransaction::class, 'order_id');
    }
}
