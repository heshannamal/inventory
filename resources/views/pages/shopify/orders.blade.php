@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify POS Orders</span>@endsection
@section('back')<a class="back-link" href="{{ $detail?route('shopify.orders'):route('dashboard') }}"><i class="fas fa-arrow-left"></i> {{ $detail?'Orders':'Home' }}</a>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
@if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
@if($detail)
<div class="filter-bar"><strong>{{ $record['name']??'Order details' }}</strong><span class="sync-badge">{{ $record['displayFinancialStatus']??'' }}</span><span class="sync-badge">{{ $record['displayFulfillmentStatus']??'' }}</span></div>
@else
<form method="GET" class="filter-bar"><input name="search" value="{{ $search }}" class="form-control filter" style="flex:1;min-width:160px" placeholder="Search orders..."><button class="gray_button">Search</button><a href="{{ route('shopify.orders') }}" class="gray_button">Refresh</a></form>
@endif
@if($listing)
<div class="table-responsive"><table class="table table-sm"><thead><tr>
@if($detail)<th>Product</th><th>Variant</th><th>SKU</th><th>Quantity</th><th>Unit price</th>
@else<th>Order No</th><th>Date</th><th>Payment</th><th>Fulfillment</th><th>Total</th><th>Encore Order</th><th>Action</th>@endif
</tr></thead><tbody>
@forelse($listing['nodes'] as $row)
<tr>
@if($detail)
<td>{{ $row['title'] }}</td><td>{{ $row['variantTitle'] }}</td><td>{{ $row['sku'] }}</td><td>{{ $row['quantity'] }}</td><td>{{ $row['originalUnitPriceSet']['shopMoney']['amount'] }} {{ $row['originalUnitPriceSet']['shopMoney']['currencyCode'] }}</td>
@else
<td>{{ $row['name'] }}</td><td>{{ \Carbon\Carbon::parse($row['createdAt'])->format('m/d/Y H:i') }}</td><td><span class="sync-badge {{ $row['displayFinancialStatus']==='PAID'?'ok':'pending' }}">{{ ucwords(strtolower(str_replace('_',' ',$row['displayFinancialStatus']??''))) }}</span></td><td><span class="sync-badge {{ $row['displayFulfillmentStatus']==='FULFILLED'?'ok':'ready' }}">{{ ucwords(strtolower(str_replace('_',' ',$row['displayFulfillmentStatus']??''))) }}</span></td><td>{{ $row['totalPriceSet']['shopMoney']['amount'] }} {{ $row['totalPriceSet']['shopMoney']['currencyCode'] }}</td><td>@if($imported->has($row['id']))<span class="sync-badge ok">#{{ $imported->get($row['id'])->order_id }}</span>@else<span class="sync-badge pending">Not imported</span>@endif</td><td><a class="gray_button" href="{{ route('shopify.orders',['detail'=>$row['id']]) }}"><i class="fas fa-eye"></i> View</a> @can('manage stock adjustment') @if(!$imported->has($row['id']) && $row['displayFinancialStatus']==='PAID' && $row['displayFulfillmentStatus']==='FULFILLED')<form method="POST" action="{{ route('shopify.orders.import') }}" class="d-inline">@csrf<input type="hidden" name="order" value="{{ $row['id'] }}"><button type="submit" class="green_button" onclick="return confirm('Import this Shopify POS order into Encore Inventory?')">Import</button></form>@endif @endcan</td>
@endif
</tr>
@empty<tr><td colspan="6" class="text-center text-muted">No orders found.</td></tr>@endforelse
</tbody></table></div>
<div class="d-flex justify-content-center mt-3">
    {{ $paginator->onEachSide(1)->links('includes.pagination') }}
</div>
@endif
</div>
@endsection