@extends('layouts.app')
@section('topic')<span class="top_topic_text">Auto-Synced POS Orders</span>@endsection
@section('back')<a class="back-link" href="{{ $detail?route('shopify.orders'):route('dashboard') }}"><i class="fas fa-arrow-left"></i> {{ $detail?'POS Orders':'Home' }}</a>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
@if($record)
    <div class="filter-bar">
        <strong>{{ $record->order_number }}</strong>
        <a class="gray_button" href="{{ route('orders') }}">Encore #{{ $record->order_id }}</a>
        <span class="sync-badge ok">Auto synced</span>
        <span>Total: {{ number_format((float)$record->order->invoice_total,2) }} USD</span>
        <span>Payment: {{ $record->order->paymentMethodDetail->name ?? $record->order->payment_method }}</span>
    </div>
    <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Product</th><th>Size</th><th>Color</th><th>Quantity</th><th>Unit Price</th></tr></thead><tbody>
    @foreach($record->order->orderItems as $item)
        <tr><td>{{ $item->subProductDetail->product_name ?? $item->sub_product_id }}</td><td>{{ $item->sizeDetail->size_name ?? '—' }}</td><td>{{ $item->colorDetail->pantone_code ?? '—' }}</td><td>{{ $item->quantity }}</td><td>{{ number_format((float)$item->unit_price,2) }}</td></tr>
    @endforeach
    </tbody></table></div>
@else
    <form method="GET" class="filter-bar">
        <input name="search" value="{{ $search }}" class="form-control filter" style="flex:1;min-width:160px" placeholder="Search Shopify or Encore order number">
        <button class="gray_button">Search</button><a href="{{ route('shopify.orders') }}" class="gray_button">Refresh</a>
    </form>
    <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Shopify Order</th><th>Encore Order</th><th>Order Date</th><th>Synced At</th><th>Total</th><th>Status</th><th>Action</th></tr></thead><tbody>
    @if($rows->isEmpty())
        <tr><td colspan="7" class="text-center text-muted">No automatically synchronized POS orders.</td></tr>
    @else
        @foreach($rows as $row)
            <tr><td>{{ $row->order_number }}</td><td><a href="{{ route('orders') }}">#{{ $row->order_id }}</a></td><td>{{ $row->shopify_created_at->format('m/d/Y H:i') }}</td><td>{{ $row->created_at->format('m/d/Y H:i') }}</td><td>{{ number_format((float)$row->order->invoice_total,2) }} USD</td><td><span class="sync-badge ok">Auto synced</span></td><td><a class="gray_button" href="{{ route('shopify.orders',['detail'=>$row->order_gid]) }}"><i class="fas fa-eye"></i> View</a></td></tr>
        @endforeach
    @endif
    </tbody></table></div>
    {{ $rows->onEachSide(1)->links('includes.pagination') }}
@endif
</div>
@endsection
