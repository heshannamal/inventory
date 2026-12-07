@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify {{ ucfirst($mode) }}</span>@endsection
@section('back')<a href="{{ route('shopify.products') }}" class="back-link"><i class="fas fa-arrow-left"></i> Products</a>@endsection
@section('content')
<style>
.shopify-sync .table th{background:#333;color:#fff;font-size:12px;font-weight:500}.shopify-sync .table td{font-size:13px;vertical-align:middle}.shopify-sync .btn-sync{background:#40cdb0;color:white;border:0}.shopify-sync .filter{border-radius:20px;font-size:13px}.shopify-sync .product-thumb{width:48px;height:48px;object-fit:contain}.shopify-sync .modal-dialog{max-width:1200px}.shopify-sync .modal .form-control{min-width:110px}
</style>
<div class="shopify-sync card p-3">
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3"><h5>{{ $product['title']??($mode==='inventory'?'Shopify Inventory':'Shopify Products') }}</h5><a href="{{ route('shopify.index',['tab'=>'orders']) }}" class="btn btn-sm btn-outline-secondary">Customer Orders</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
@if($product)
@php($match=$matches->get($product['id']))
<div class="border rounded p-3 mb-3"><div class="d-flex align-items-start">
@if(!empty($product['featuredImage']['url']))<img src="{{ $product['featuredImage']['url'] }}" alt="" width="100" class="mr-3">@endif
<div><b>{{ $product['title'] }}</b><p>{{ $product['description'] }}</p><small>{{ $product['status'] }}</small></div></div>
<form method="POST" action="{{ route('shopify.match',$id) }}" class="mt-3">@csrf
<label>Matching local product</label><div class="d-flex flex-wrap" style="gap:8px"><select id="local-product" name="sub_product_id" class="form-control" style="width:min(100%,550px)" required>@if($local)<option value="{{ $local->id }}" selected>{{ $local->product_name }} ({{ $local->sub_product_no }})</option>@endif</select><button class="btn btn-sync">Save match</button></div></form>
@if($match)<form method="POST" action="{{ route('shopify.channel',$id) }}" class="mt-3">@csrf<label>Sales channel</label><div class="d-flex flex-wrap" style="gap:8px"><select name="sales_channel_id" class="form-control" style="width:min(100%,350px)" required><option value="">Select sales channel</option>@foreach($channels as $channel)<option value="{{ $channel->id }}" @if($match->sales_channel_id==$channel->id) selected @endif>{{ $channel->name }}</option>@endforeach</select><button class="btn btn-sync">Sync product to channel</button></div></form>@endif
</div>
@endif
<form method="GET" class="d-flex flex-wrap mb-3 align-items-center" style="gap:8px">
<select name="location" class="form-control filter" style="width:auto"><option value="">{{ $mode==='products'?'All locations':'Select location' }}</option>@foreach($locations as $loc)<option value="{{ $loc['id'] }}" @if($loc['id']===$location) selected @endif>{{ $loc['name'] }}</option>@endforeach</select>
@if(!$product)<select name="status" class="form-control filter" style="width:auto"><option value="">All statuses</option>@foreach(['ACTIVE','DRAFT','ARCHIVED','UNLISTED'] as $st)<option @if($status===$st) selected @endif>{{ $st }}</option>@endforeach</select>@endif
<input name="search" class="form-control filter" style="width:auto;flex:1" value="{{ $search }}" placeholder="Search items..."><button class="btn btn-outline-dark btn-sm">Filter</button>
</form>
@if($listing)
@if($mode==='products')
@php($products=$location?collect($listing['nodes'])->pluck('product')->unique('id'):collect($listing['nodes']))
<div class="table-responsive"><table class="table table-hover table-sm"><thead><tr><th>Product</th><th>Status</th><th>Price</th><th>Match / Channel</th><th></th></tr></thead><tbody>
@forelse($products as $p)
@php($m=$matches->get($p['id']))
<tr><td><a href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">@if(!empty($p['featuredImage']['url']))<img class="product-thumb mr-2" src="{{ $p['featuredImage']['url'] }}" alt="">@endif{{ $p['title'] }}</a></td><td>{{ $p['status'] }}</td><td>{{ $p['priceRangeV2']['minVariantPrice']['amount'] }} {{ $p['priceRangeV2']['minVariantPrice']['currencyCode'] }}</td><td>{{ $m?($m->sales_channel_id?'Synced':'Matched'):'Not matched' }}</td><td><a class="btn btn-sm btn-outline-secondary" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">Details</a></td></tr>
@empty<tr><td colspan="5">No products found.</td></tr>@endforelse
</tbody></table></div>
@else
<div class="d-flex justify-content-end mb-2">@can('manage stock adjustment')<button id="open-stock-modal" type="button" class="btn btn-sync btn-sm" disabled>Sync selected stock</button>@endcan</div>
<p class="small text-muted">Select a Shopify location. Only matched products assigned to a sales channel can be selected. Sync replaces the destination quantity via a stock adjustment.</p>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th><input type="checkbox" id="select-all" aria-label="Select all eligible stocks"></th><th>Product / Variant</th><th>SKU</th><th>Available stock</th><th>Price</th><th>Sync status</th></tr></thead><tbody>
@forelse(collect($listing['nodes'])->groupBy('product.id') as $group)
@php($p=$group->first()['product'])
@php($m=$matches->get($p['id']))
<tr class="bg-light"><td></td><td colspan="5"><a href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">@if(!empty($p['featuredImage']['url']))<img class="product-thumb mr-2" src="{{ $p['featuredImage']['url'] }}" alt="">@endif<b>{{ $p['title'] }}</b></a> <span class="text-muted ml-2">{{ $group->count() }} variants on this page</span></td></tr>
@foreach($group as $v)
@php($qty=$v['inventoryItem']['inventoryLevel']['quantities'][0]['quantity']??null)
@php($mapping=$saved->get($v['id']))
@php($eligible=$m && $m->sales_channel_id && $qty!==null && $qty>=0 && $v['inventoryItem']['tracked'])
<tr><td>@can('manage stock adjustment')<input type="checkbox" class="stock-choice" @unless($eligible) disabled @endunless data-product="{{ $p['id'] }}" data-variant="{{ $v['id'] }}" data-label="{{ $p['title'].' / '.$v['title'] }}" data-qty="{{ $qty }}" data-type="{{ $mapping->inventory_type_id??'' }}" data-size="{{ $mapping->size_id??'' }}" data-color="{{ $mapping->color_master_id??'' }}" data-mapped="{{ $mapping?'1':'0' }}">@endcan</td><td class="pl-4">{{ $v['title'] }}</td><td>{{ $v['sku'] }}</td><td>{{ $qty??'—' }}</td><td>{{ $v['price'] }}</td><td>{{ $mapping?'Previously synced':($eligible?'Ready':'Match / sync product first') }}</td></tr>
@endforeach
@empty<tr><td colspan="6">No inventory for this location.</td></tr>@endforelse
</tbody></table></div>
@can('manage stock adjustment')
<div class="modal fade" id="stock-sync-modal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content">
<form method="POST" action="{{ route('shopify.sync-stock') }}">@csrf<input type="hidden" name="location" value="{{ $location }}">
<div class="modal-header"><h5 class="modal-title">Adjust Stock (Shopify Sync)</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button></div>
<div class="modal-body"><p class="text-muted">Confirm the local destination for each selected variant. Existing local stock will be set to the Shopify available quantity. Use a dedicated inventory type to avoid overwriting independent stock.</p>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Product / Variant</th><th>Inventory Type *</th><th>Size *</th><th>Color</th><th>Current stock</th><th>Shopify target</th><th>Qty adjustment</th></tr></thead><tbody id="stock-sync-rows"></tbody></table></div></div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button><button id="confirm-stock-sync" class="btn btn-sync" disabled onclick="return confirm('Set selected local stock quantities to the Shopify quantities?')">Confirm Adjustment</button></div>
</form></div></div></div>
<template id="stock-row-template"><tr><td class="row-label"><input type="hidden" data-field="variant"></td><td><select class="form-control form-control-sm" data-field="inventory_type_id" required><option value="">Select type</option>@foreach($types as $type)<option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach</select></td><td><select class="form-control form-control-sm" data-field="size_id" required><option value="">Select size</option>@foreach($sizes as $size)<option value="{{ $size->id }}">{{ $size->size_name }}</option>@endforeach</select></td><td><select class="form-control form-control-sm" data-field="color_master_id"><option value="">Common / no color</option>@foreach($colors as $color)<option value="{{ $color->id }}">{{ $color->pantone_code??$color->hex }}</option>@endforeach</select></td><td><span class="current-qty">—</span><input type="hidden" data-field="expected_local"></td><td class="row-qty"><input type="hidden" data-field="expected_shopify"></td><td class="delta-qty">—</td></tr></template>
<script>
document.addEventListener('DOMContentLoaded',function(){
const checks=Array.from(document.querySelectorAll('.stock-choice:not(:disabled)')), all=document.getElementById('select-all'), open=document.getElementById('open-stock-modal');
if(!open)return;
const refresh=()=>{open.disabled=!checks.some(c=>c.checked);all.checked=checks.length>0&&checks.every(c=>c.checked);};
checks.forEach(c=>c.addEventListener('change',refresh));all.addEventListener('change',()=>{checks.forEach(c=>c.checked=all.checked);refresh();});
open.addEventListener('click',()=>{const body=document.getElementById('stock-sync-rows'),confirmButton=document.getElementById('confirm-stock-sync');confirmButton.disabled=true;body.replaceChildren();checks.filter(c=>c.checked).forEach((c,i)=>{
const row=document.getElementById('stock-row-template').content.cloneNode(true);
row.querySelector('.row-label').append(document.createTextNode(c.dataset.label));row.querySelector('.row-qty').append(document.createTextNode(c.dataset.qty));
const values={variant:c.dataset.variant,inventory_type_id:c.dataset.type,size_id:c.dataset.size,color_master_id:c.dataset.color,expected_shopify:c.dataset.qty};
row.querySelectorAll('[data-field]').forEach(el=>{const key=el.dataset.field;el.name='items['+i+']['+key+']';el.value=values[key]??'';});
const tr=row.querySelector('tr');let revision=0;
const update=async()=>{const version=++revision;const local=tr.querySelector('[data-field="expected_local"]'),current=tr.querySelector('.current-qty'),delta=tr.querySelector('.delta-qty');local.value='';current.textContent='—';delta.textContent='—';confirmButton.disabled=true;
const params=new URLSearchParams({product:c.dataset.product});for(const key of ['inventory_type_id','size_id','color_master_id'])params.set(key,tr.querySelector('[data-field="'+key+'"]').value);
if(!params.get('inventory_type_id')||!params.get('size_id'))return;
try{const response=await fetch(@json(route('shopify.stock-preview'))+'?'+params.toString(),{headers:{Accept:'application/json'}});if(!response.ok)throw Error('preview');const result=await response.json();if(version!==revision||!tr.isConnected)return;local.value=result.quantity;current.textContent=result.quantity;const difference=Number(c.dataset.qty)-result.quantity;delta.textContent=(difference>0?'+':'')+difference;confirmButton.disabled=Array.from(body.querySelectorAll('[data-field="expected_local"]')).some(el=>el.value==='');}catch(e){if(version===revision)current.textContent='Unavailable';}};
tr.querySelectorAll('select').forEach(el=>el.addEventListener('change',update));body.append(row);update();
});const modal=document.getElementById('stock-sync-modal');if(window.bootstrap&&bootstrap.Modal){bootstrap.Modal.getOrCreateInstance(modal).show();modal.querySelectorAll('[data-dismiss="modal"]').forEach(b=>b.onclick=()=>bootstrap.Modal.getInstance(modal).hide());}else{$(modal).modal('show');}});
});
</script>
@endcan
@endif
<div class="d-flex justify-content-between mt-2">
@if($cursor)<a class="btn btn-outline-secondary btn-sm" href="{{ request()->fullUrlWithoutQuery('cursor') }}">First page</a>@else<span></span>@endif
@if($listing['pageInfo']['hasNextPage'])<a class="btn btn-outline-secondary btn-sm" href="{{ request()->fullUrlWithQuery(['cursor'=>$listing['pageInfo']['endCursor']]) }}">Next page</a>@endif
</div>
@endif
</div>
@if($product)
<script>
$(function(){ $('#local-product').select2({width:'resolve',placeholder:'Search local product name or number',ajax:{url:@json(route('shopify.local-products')),dataType:'json',delay:250,data:p=>({q:p.term||''}),processResults:r=>r}}); });
</script>
@endif
@endsection
