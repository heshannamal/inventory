@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify POS Orders</span>@endsection
@section('back')<a class="back-link" href="{{ $detail?route('shopify.orders'):route('dashboard') }}"><i class="fas fa-arrow-left"></i> {{ $detail?'POS Orders':'Home' }}</a>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
@include('pages.shopify.order-results')
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
@if($detail)
<div class="filter-bar"><strong>{{ $record['name']??'Order details' }}</strong><span class="sync-badge">{{ $record['displayFinancialStatus']??'' }}</span><span class="sync-badge">{{ $record['displayFulfillmentStatus']??'' }}</span></div>
@else
<form method="GET" class="filter-bar"><input name="search" value="{{ $search }}" class="form-control filter" style="flex:1;min-width:160px" placeholder="Search POS orders..."><button class="gray_button">Search</button><a href="{{ route('shopify.orders') }}" class="gray_button">Refresh</a></form>
@endif
@if($listing)
@if(!$detail)
<form method="POST" action="{{ route('shopify.orders.sync') }}" id="pos-sync-form">@csrf
@can('manage orders')<div class="d-flex justify-content-end mb-2"><button class="green_button" type="submit">Sync Selected Orders</button></div>@endcan
@endif
<div class="table-responsive"><table class="table table-sm"><thead><tr>
@if($detail)<th>Product</th><th>Variant</th><th>SKU</th><th>Quantity</th><th>Unit price</th>
@else<th><input type="checkbox" id="select-pos-orders"></th><th>Order No</th><th>Date</th><th>Payment</th><th>Fulfillment</th><th>Total</th><th>Sync Status</th><th>Action</th>@endif
</tr></thead><tbody>
@forelse($listing['nodes'] as $row)
<tr>
@if($detail)
<td>{{ $row['title'] }}</td><td>{{ $row['variantTitle'] }}</td><td>{{ $row['sku'] }}</td><td>{{ $row['quantity'] }}</td><td>{{ $row['originalUnitPriceSet']['shopMoney']['amount'] }} {{ $row['originalUnitPriceSet']['shopMoney']['currencyCode'] }}</td>
@else
<td>@if(($orderStatuses[$row['id']]['status']??'')==='Ready')<input type="checkbox" name="orders[]" value="{{ $row['id'] }}" class="pos-choice">@endif</td><td>{{ $row['name'] }}</td><td>{{ \Carbon\Carbon::parse($row['createdAt'])->format('m/d/Y H:i') }}</td><td><span class="sync-badge {{ $row['displayFinancialStatus']==='PAID'?'ok':'pending' }}">{{ ucwords(strtolower(str_replace('_',' ',$row['displayFinancialStatus']??''))) }}</span></td><td><span class="sync-badge {{ $row['displayFulfillmentStatus']==='FULFILLED'?'ok':'ready' }}">{{ ucwords(strtolower(str_replace('_',' ',$row['displayFulfillmentStatus']??''))) }}</span></td><td>{{ $row['totalPriceSet']['shopMoney']['amount'] }} {{ $row['totalPriceSet']['shopMoney']['currencyCode'] }}</td><td><span class="sync-badge {{ ($orderStatuses[$row['id']]['status']??'')==='Synced'?'ok':'pending' }}">{{ $orderStatuses[$row['id']]['status']??'Validation issue' }}</span><small class="d-block text-muted">{{ $orderStatuses[$row['id']]['message']??'' }}</small>@if(!empty($orderStatuses[$row['id']]['order_id']))<a href="{{ url('/orders') }}">Encore #{{ $orderStatuses[$row['id']]['order_id'] }}</a>@endif</td><td><a class="gray_button" href="{{ route('shopify.orders',['detail'=>$row['id']]) }}"><i class="fas fa-eye"></i> View</a> @if(($orderStatuses[$row['id']]['status']??'')==='Ready') @can('manage orders')<button class="green_button" type="button" data-sync-order="{{ $row['id'] }}">Sync</button>@endcan @endif</td>
@endif
</tr>
@empty<tr><td colspan="{{ $detail ? 5 : 8 }}" class="text-center text-muted">No POS orders found.</td></tr>@endforelse
</tbody></table></div>
@if(!$detail)</form>@endif
@if($detail && isset($orderStatuses[$detail]))<div class="filter-bar"><span class="sync-badge">{{ $orderStatuses[$detail]['status'] }}</span><span class="small text-muted">{{ $orderStatuses[$detail]['message'] }}</span>@if($orderStatuses[$detail]['status']==='Ready') @can('manage orders')<form method="POST" action="{{ route('shopify.orders.sync') }}">@csrf<input type="hidden" name="orders[]" value="{{ $detail }}"><button class="green_button">Sync Order</button></form>@endcan @endif</div>@endif
<div class="d-flex justify-content-center mt-3">
    {{ $paginator->onEachSide(1)->links('includes.pagination') }}
</div>
@endif
</div>
<script>
document.addEventListener('DOMContentLoaded',function(){
    const form=document.getElementById('pos-sync-form'), all=document.getElementById('select-pos-orders');
    if(!form||!all)return;
    const choices=Array.from(form.querySelectorAll('.pos-choice'));
    all.addEventListener('change',()=>choices.forEach(c=>c.checked=all.checked));
    form.querySelectorAll('[data-sync-order]').forEach(button=>button.addEventListener('click',()=>{
        choices.forEach(c=>c.checked=c.value===button.dataset.syncOrder);
        form.requestSubmit();
    }));
    form.addEventListener('submit',e=>{if(!choices.some(c=>c.checked)||!confirm('Sync selected POS orders into Encore Inventory?'))e.preventDefault();});
});
</script>
@endsection