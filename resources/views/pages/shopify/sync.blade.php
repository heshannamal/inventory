@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify {{ ucfirst($mode) }}</span>@endsection
@section('back')<a href="{{ route('shopify.products') }}" class="back-link"><i class="fas fa-arrow-left"></i> Products</a>@endsection
@section('content')
@include('pages.shopify.theme')
<style>
.shopify-sync{border:0!important;border-radius:0!important;background:#fff;padding:24px!important;margin:0 12px}
.shopify-sync .table th{background:#333;color:#fff;font-size:11px;font-weight:500;padding:9px;border:0}
.shopify-sync .table td{font-size:12px;vertical-align:middle;padding:9px 8px;border-top:1px solid #ddd}
.shopify-sync .btn-sync{background:#40cdb0;color:white;border:0;border-radius:0;font-size:12px;padding:7px 12px}
.shopify-sync .filter{border-radius:23px;font-size:12px;height:30px;color:#5c656d}
.shopify-sync .product-thumb{width:44px;height:44px;object-fit:contain;margin-right:12px}
.shopify-sync .product-link{color:#14191d;text-decoration:none;font-weight:400}
.shopify-sync .product-link:hover{text-decoration:underline}
.shopify-sync .filter-bar{border-bottom:1px solid #d6d8da;padding-bottom:12px;margin-bottom:20px!important}
.shopify-sync .sync-badge{display:inline-block;padding:4px 10px;border-radius:12px;font-size:11px;font-weight:500;white-space:nowrap;background:#eff1f4;color:#5c656d}
.shopify-sync .sync-badge.ok{background:#e0f7ee;color:#19765a}.shopify-sync .sync-badge.pending{background:#fff3d8;color:#8a641e}.shopify-sync .sync-badge.ready{background:#e4f2fb;color:#246c98}
.shopify-sync .group-head{background:#fff}.shopify-sync .variant-head td{background:#333;color:#fff;font-size:11px;padding:5px 8px}.shopify-sync .color-head td{background:#eee}.shopify-sync .variant-row td{background:#f5f5f5;border:0;padding:8px}.shopify-sync [hidden]{display:none!important}
.shopify-sync .expand-stock{border:0;background:transparent;color:#222;padding:4px 8px}.shopify-sync .match-section{border-top:1px solid #ddd;padding-top:16px;margin-top:16px}
#stock-sync-modal .modal-dialog{width:calc(100% - 60px);max-width:1200px;margin-left:auto;margin-right:auto}#stock-sync-modal .modal-content{border:0;border-radius:12px}#stock-sync-modal .modal-header{padding:16px 22px}#stock-sync-modal .modal-title{font-size:16px;font-weight:600}#stock-sync-modal .modal-body{padding:20px 22px}#stock-sync-modal .modal-footer{background:#f7f8fa;padding:16px 22px}#stock-sync-modal .form-control{min-width:105px;font-size:12px}#stock-sync-modal .table th{background:#333;color:#fff;font-size:11px;padding:10px}#stock-sync-modal .table td{font-size:12px;vertical-align:middle}#stock-sync-modal .btn-sync{background:#40cdb0;color:#fff;border:0}#stock-sync-modal .btn-secondary{background:#aaa;border:0}
@media(max-width:767px){.shopify-sync{margin:0;padding:12px!important}.shopify-sync .filter-bar{align-items:stretch!important}#stock-sync-modal .modal-dialog{width:calc(100% - 16px)}}
</style>
<div class="shopify-sync p-3">

@if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
@if($product)
@php
    $match=$matches->get($product['id']);
@endphp
<div class="border rounded p-3 mb-3"><div class="d-flex align-items-start">
@if(!empty($product['featuredImage']['url']))<img src="{{ $product['featuredImage']['url'] }}" alt="" width="100" class="mr-3">@endif
<div><b>{{ $product['title'] }}</b><p>{{ $product['description'] }}</p><small>{{ $product['status'] }}</small></div></div>
<form method="POST" action="{{ route('shopify.match',$id) }}" class="match-section">@csrf
<div class="row align-items-end">
<div class="col-lg-7 mb-2"><label class="small font-weight-bold">Matching local product</label><select id="local-product" name="sub_product_id" class="form-control" style="width:100%" required>@if($local)<option value="{{ $local->id }}" selected>{{ $local->product_name }} ({{ $local->sub_product_no }})</option>@endif</select></div>
<div class="col-lg-3 mb-2"><label class="small font-weight-bold">Sales channel</label><select name="sales_channel_id" class="form-control" required><option value="">Select sales channel</option>@foreach($channels as $channel)<option value="{{ $channel->id }}" @if(($match->sales_channel_id??null)==$channel->id) selected @endif>{{ $channel->name }}</option>@endforeach</select></div>
<div class="col-lg-2 mb-2"><button class="btn btn-sync w-100" type="submit"><i class="fas fa-check"></i> Save</button></div>
</div>@include('pages.shopify.status',['label'=>$completion[$product['id']]??'Not synced'])
</form>
</div>
@endif
<form method="GET" class="d-flex flex-wrap mb-3 align-items-center filter-bar" style="gap:8px">
<select name="location" class="form-control filter" style="width:auto"><option value="">{{ $mode==='products'?'All locations':'Select location' }}</option>@foreach($locations as $loc)<option value="{{ $loc['id'] }}" @if($loc['id']===$location) selected @endif>{{ $loc['name'] }}</option>@endforeach</select>
@if(!$product)<select name="status" class="form-control filter" style="width:auto"><option value="">All statuses</option>@foreach(['ACTIVE','DRAFT','ARCHIVED','UNLISTED'] as $st)<option @if($status===$st) selected @endif>{{ $st }}</option>@endforeach</select>@endif
@if(!$product)<input name="search" class="form-control filter" style="width:auto;flex:1" value="{{ $search }}" placeholder="Search items...">@endif<button class="btn btn-outline-secondary btn-sm">Filter</button>
</form>
@if($listing)
@if($mode==='products')
@php
    $products=collect($listing['nodes']);
@endphp
<div class="table-responsive"><table class="table table-hover table-sm"><thead><tr><th>Product</th><th>Status</th><th>Price</th><th>Match / Channel</th><th></th></tr></thead><tbody>
@forelse($products as $p)
@php
    $m=$matches->get($p['id']);
@endphp
<tr><td><a class="product-link" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">@if(!empty($p['featuredImage']['url']))<img class="product-thumb mr-2" src="{{ $p['featuredImage']['url'] }}" alt="">@endif{{ $p['title'] }}</a></td><td><span class="sync-badge {{ $p['status']==='ACTIVE'?'ok':'' }}">{{ ucfirst(strtolower($p['status'])) }}</span></td><td>{{ $p['priceRangeV2']['minVariantPrice']['amount'] }} {{ $p['priceRangeV2']['minVariantPrice']['currencyCode'] }}</td><td>@include('pages.shopify.status',['label'=>$completion[$p['id']]??'Not synced'])</td><td><a class="btn btn-sm btn-outline-secondary" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">Details</a></td></tr>
@empty<tr><td colspan="5">No products found.</td></tr>@endforelse
</tbody></table></div>
@else
<div class="d-flex justify-content-end mb-2">@can('manage stock adjustment')<button id="open-stock-modal" type="button" class="btn btn-sync btn-sm" disabled>Sync selected stock</button>@endcan</div>

<div class="table-responsive"><table class="table table-sm"><thead><tr><th style="width:70px"><input type="checkbox" id="select-all" @cannot('manage stock adjustment') disabled @endcannot aria-label="Select all eligible stocks"></th><th>Product / Variants</th><th>Size / SKU</th><th>Inventory</th><th>Price</th><th>Sync status</th></tr></thead><tbody>
@php
    $productGroups = collect($listing['nodes'])->groupBy('product.id');
@endphp
@forelse($productGroups as $group)
@php
$p=$group->first()['product']; $m=$matches->get($p['id']); $groupId='p'.basename($p['id']);
$available=$group->pluck('inventoryItem.inventoryLevel.quantities.0.quantity')->filter(fn($q)=>$q!==null);
$colorGroups=$group->groupBy(fn($variant)=>collect($variant['selectedOptions'])->first(fn($option)=>in_array(strtolower($option['name']),['color','colour']))['value']??'Common');
@endphp
<tr class="group-head"><td><button type="button" class="expand-stock" data-expand="{{ $groupId }}" aria-expanded="{{ $product?'true':'false' }}" aria-label="Toggle variants"><i class="fas fa-chevron-{{ $product?'down':'right' }}"></i></button><input type="checkbox" class="group-choice" @cannot('manage stock adjustment') disabled @endcannot data-group="{{ $groupId }}" aria-label="Select product stock"></td>
<td colspan="2"><a class="product-link" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">@if(!empty($p['featuredImage']['url']))<img class="product-thumb" src="{{ $p['featuredImage']['url'] }}" alt="">@endif{{ $p['title'] }}</a></td><td>{{ $available->isNotEmpty()?$available->sum().' in stock':'—' }}<br><small class="text-muted">{{ $group->count() }} variants on this page</small></td><td>{{ $p['priceRangeV2']['minVariantPrice']['amount'] }}</td><td>@include('pages.shopify.status',['label'=>$completion[$p['id']]??'Not synced'])</td></tr>
<tr class="variant-head" data-parent="{{ $groupId }}" @unless($product) hidden @endunless><td></td><td>Variants</td><td>Size / SKU</td><td>Stock</td><td>Prices</td><td>Sync status</td></tr>
@foreach($colorGroups as $colorName=>$colorGroup)
@php
    $colorId=$groupId.'c'.$loop->index;
@endphp
<tr class="color-head" data-parent="{{ $groupId }}" @unless($product) hidden @endunless><td><button type="button" class="expand-stock" data-expand="{{ $colorId }}" aria-expanded="true" aria-label="Toggle color sizes"><i class="fas fa-chevron-down"></i></button><input type="checkbox" class="group-choice" @cannot('manage stock adjustment') disabled @endcannot data-group="{{ $colorId }}" aria-label="Select color stock"></td><td colspan="2">{{ $colorName }}</td><td>{{ $colorGroup->sum(fn($v)=>$v['inventoryItem']['inventoryLevel']['quantities'][0]['quantity']??0) }} in stock</td><td></td><td></td></tr>
@foreach($colorGroup as $v)
@php
$qty=$v['inventoryItem']['inventoryLevel']['quantities'][0]['quantity']??null;
$mapping=$saved->get($v['id']);
$localQty=$mapping?($localQuantities[$mapping->id]??null):null;
$active=$p['status']==='ACTIVE';
$initialized=$mapping && $mapping->initialized_at;
$requested=$mapping && $mapping->sync_requested_at && !$mapping->paused_at;
$eligible=$active && $m && $m->sales_channel_id && $qty!==null && $qty>=0 && $v['inventoryItem']['tracked'] && !$requested && ($mapping?($localQty!==null && (!$initialized || $localQty!==$qty)):true);
$stockStatus=!$active?'Inactive':($requested?'Activation pending':($mapping?($localQty===null?'Review required':(!$initialized?'Verify baseline':($localQty===$qty?'Synced':'Out of sync'))):($eligible?'Initial sync pending':'Not synced')));
$sizeName=collect($v['selectedOptions'])->first(fn($option)=>strtolower($option['name'])==='size')['value']??$v['title'];
@endphp
<tr class="variant-row" data-parent="{{ $groupId }}" data-color-parent="{{ $colorId }}" @unless($product) hidden @endunless><td class="text-right">@can('manage stock adjustment')<input type="checkbox" class="stock-choice" @unless($eligible) disabled @endunless data-group="{{ $groupId }}" data-color-group="{{ $colorId }}" data-product="{{ $p['id'] }}" data-variant="{{ $v['id'] }}" data-label="{{ $p['title'].' / '.$v['title'] }}" data-qty="{{ $qty }}" data-type="{{ $mapping->inventory_type_id??($variantDefaults[$v['id']]['inventory_type_id']??'') }}" data-size="{{ $mapping->size_id??($variantDefaults[$v['id']]['size_id']??'') }}" data-color="{{ $mapping?($mapping->color_master_id??''):($variantDefaults[$v['id']]['color_master_id']??'') }}" data-mapped="{{ $mapping?'1':'0' }}" data-initialized="{{ $initialized?'1':'0' }}">@endcan</td><td></td><td>{{ $sizeName }} @if($v['sku'])<small class="text-muted d-block">{{ $v['sku'] }}</small>@endif</td><td>{{ $qty!==null?$qty.' in stock':'—' }} @if($mapping)<small class="text-muted d-block">Local: {{ $localQty??'Review required' }}</small>@endif</td><td>{{ $v['price'] }}</td><td><span class="sync-badge {{ $stockStatus==='Synced'?'ok':($eligible?'ready':'pending') }}">{{ $stockStatus }}</span></td></tr>
@endforeach
@endforeach
@empty<tr><td colspan="6">No inventory for this location.</td></tr>@endforelse
</tbody></table></div>
<script>document.addEventListener('DOMContentLoaded',function(){const expanders=Array.from(document.querySelectorAll('[data-expand]'));
const expanded=id=>expanders.find(b=>b.dataset.expand===id)?.getAttribute('aria-expanded')==='true';
const visibility=()=>document.querySelectorAll('[data-parent]').forEach(row=>{row.hidden=!expanded(row.dataset.parent)||(row.dataset.colorParent&&!expanded(row.dataset.colorParent));});
expanders.forEach(button=>button.addEventListener('click',()=>{const next=button.getAttribute('aria-expanded')!=='true';button.setAttribute('aria-expanded',String(next));button.querySelector('i').className='fas fa-chevron-'+(next?'down':'right');visibility();}));visibility();
});</script>
@can('manage stock adjustment')
<div class="modal fade" id="stock-sync-modal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content">
<form method="POST" action="{{ route('shopify.sync-stock') }}">@csrf<input type="hidden" name="location" value="{{ $location }}">
<div class="modal-header"><h5 class="modal-title">Adjust Stock (Shopify Sync)</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button></div>
<div class="modal-body"><p class="small text-muted"><i class="fas fa-info-circle" style="color:#40cdb0"></i> Confirm stock adjustment quantities before saving.</p>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Product / Variant</th><th>Inventory Type *</th><th>Size *</th><th>Color</th><th>Current stock</th><th>Shopify target</th><th>Qty adjustment</th></tr></thead><tbody id="stock-sync-rows"></tbody></table></div></div>
<div class="px-3 pb-3" id="baseline-confirmation" hidden><label class="small"><input type="checkbox" name="verify_baseline" value="1" id="verify-baseline"> I verified the starting inventory and accounted for pending online and POS sales. I confirm these quantities as the initial baseline.</label></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button><button id="confirm-stock-sync" class="btn btn-sync" disabled onclick="return confirm('Set selected local stock quantities to the Shopify quantities?')">Confirm Adjustment</button></div>
</form></div></div></div>
<template id="stock-row-template"><tr><td class="row-label"><input type="hidden" data-field="variant"></td><td><select class="form-control form-control-sm" data-field="inventory_type_id" required><option value="">Select type</option>@foreach($types as $type)<option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach</select></td><td><select class="form-control form-control-sm" data-field="size_id" required><option value="">Select size</option>@foreach($sizes as $size)<option value="{{ $size->id }}">{{ $size->size_name }}</option>@endforeach</select></td><td><select class="form-control form-control-sm" data-field="color_master_id"><option value="">Common / no color</option>@foreach($colors as $color)<option value="{{ $color->id }}">{{ $color->pantone_code??$color->hex }}</option>@endforeach</select></td><td><span class="current-qty">—</span><input type="hidden" data-field="expected_local"></td><td class="row-qty"><input type="hidden" data-field="expected_shopify"></td><td class="delta-qty">—</td></tr></template>
<script>
document.addEventListener('DOMContentLoaded',function(){
const checks=Array.from(document.querySelectorAll('.stock-choice:not(:disabled)')), all=document.getElementById('select-all'), open=document.getElementById('open-stock-modal'), groups=Array.from(document.querySelectorAll('.group-choice'));
const children=g=>checks.filter(c=>c.dataset.group===g.dataset.group||c.dataset.colorGroup===g.dataset.group);
const refresh=()=>{if(open)open.disabled=!checks.some(c=>c.checked);all.checked=checks.length>0&&checks.every(c=>c.checked);all.indeterminate=checks.some(c=>c.checked)&&!all.checked;groups.forEach(g=>{const rows=children(g);g.disabled=!rows.length;g.checked=rows.length>0&&rows.every(c=>c.checked);g.indeterminate=rows.some(c=>c.checked)&&!g.checked;});};
groups.forEach(g=>g.addEventListener('change',()=>{children(g).forEach(c=>c.checked=g.checked);refresh();}));refresh();
if(!open)return;
checks.forEach(c=>c.addEventListener('change',refresh));all.addEventListener('change',()=>{checks.forEach(c=>c.checked=all.checked);refresh();});
open.addEventListener('click',()=>{const body=document.getElementById('stock-sync-rows'),confirmButton=document.getElementById('confirm-stock-sync');confirmButton.disabled=true;body.replaceChildren();const selected=checks.filter(c=>c.checked);const baseline=document.getElementById('verify-baseline');const needsBaseline=selected.some(c=>c.dataset.initialized==='0');document.getElementById('baseline-confirmation').hidden=!needsBaseline;baseline.checked=false;baseline.required=needsBaseline;selected.forEach((c,i)=>{
const row=document.getElementById('stock-row-template').content.cloneNode(true);
row.querySelector('.row-label').append(document.createTextNode(c.dataset.label));row.querySelector('.row-qty').append(document.createTextNode(c.dataset.qty));
const values={variant:c.dataset.variant,inventory_type_id:c.dataset.type,size_id:c.dataset.size,color_master_id:c.dataset.color,expected_shopify:c.dataset.qty};
row.querySelectorAll('[data-field]').forEach(el=>{const key=el.dataset.field;el.name='items['+i+']['+key+']';el.value=values[key]??'';});
const tr=row.querySelector('tr');let revision=0;
const update=async()=>{const version=++revision;const local=tr.querySelector('[data-field="expected_local"]'),current=tr.querySelector('.current-qty'),delta=tr.querySelector('.delta-qty');local.value='';current.textContent='—';delta.textContent='—';confirmButton.disabled=true;
const params=new URLSearchParams({product:c.dataset.product});for(const key of ['inventory_type_id','size_id','color_master_id'])params.set(key,tr.querySelector('[data-field="'+key+'"]').value);
if(!params.get('inventory_type_id')||!params.get('size_id'))return;
try{const response=await fetch(@json(route('shopify.stock-preview'))+'?'+params.toString(),{headers:{Accept:'application/json'}});if(!response.ok)throw Error('preview');const result=await response.json();if(version!==revision||!tr.isConnected)return;local.value=result.quantity;current.textContent=result.quantity;const difference=Number(c.dataset.qty)-result.quantity;delta.textContent=(difference>0?'+':'')+difference;confirmButton.disabled=Array.from(body.querySelectorAll('[data-field="expected_local"]')).some(el=>el.value==='');}catch(e){if(version===revision)current.textContent='Unavailable';}};
tr.querySelectorAll('select').forEach(el=>{
    if(c.dataset.mapped==='1'){
        const hidden=document.createElement('input');hidden.type='hidden';hidden.name=el.name;hidden.value=el.value;
        el.after(hidden);el.disabled=true;
    }
    el.addEventListener('change',update);
});body.append(row);update();
});const modal=document.getElementById('stock-sync-modal');
document.body.appendChild(modal);
if(window.jQuery&&typeof window.jQuery.fn.modal==='function'){
    const instance=window.jQuery(modal);instance.modal('show');
    modal.querySelectorAll('[data-dismiss="modal"]').forEach(b=>b.onclick=()=>instance.modal('hide'));
}else if(window.bootstrap&&typeof window.bootstrap.Modal==='function'){
    const Modal=window.bootstrap.Modal;
    const instance=typeof Modal.getInstance==='function' ? (Modal.getInstance(modal)||new Modal(modal)) : new Modal(modal);
    instance.show();modal.querySelectorAll('[data-dismiss="modal"]').forEach(b=>b.onclick=()=>instance.hide());
}else{alert('Modal library unavailable. Refresh the page.');}
});
});
</script>
@endcan
@endif
<div class="d-flex justify-content-center mt-3">
    {{ $paginator->onEachSide(1)->links('includes.pagination') }}
</div>
@endif
</div>
@if($product)
<script>
$(function(){ $('#local-product').select2({width:'100%',placeholder:'Search local product name or number',ajax:{url:@json(route('shopify.local-products')),dataType:'json',delay:250,data:p=>({q:p.term||''}),processResults:r=>r}}); });
</script>
@endif
@endsection
