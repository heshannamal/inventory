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
/* Select2 color controls: match existing form sizing. */
.shopify-sync .select2-container, #stock-sync-modal .select2-container{max-width:100%}
#stock-sync-modal .stock-color-select + .select2-container{min-width:155px}
#stock-sync-modal .select2-container .select2-selection--single{height:31px;font-size:12px}
#stock-sync-modal .select2-container .select2-selection--single .select2-selection__rendered{line-height:29px}
#stock-sync-modal .select2-container .select2-selection--single .select2-selection__arrow{height:29px}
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
<div class="col-lg-6 mb-2"><label class="small font-weight-bold">Matching local product</label><select id="local-product" name="sub_product_id" class="form-control" style="width:100%" required>@if($local)<option value="{{ $local->id }}" selected>{{ $local->product_name }} ({{ $local->sub_product_no }})</option>@endif</select></div>
<div class="col-lg-3 mb-2"><label class="small font-weight-bold">Sales channel</label><select name="sales_channel_id" class="form-control" required><option value="">Select sales channel</option>@foreach($channels as $channel)<option value="{{ $channel->id }}" @if(($match->sales_channel_id??null)==$channel->id) selected @endif>{{ $channel->name }}</option>@endforeach</select></div>
<div class="col-lg-3 mb-2"><label class="small font-weight-bold">Default inventory type</label><select name="default_inventory_type_id" class="form-control"><option value="">Select inventory type</option>@foreach($types as $type)<option value="{{ $type->id }}" @if(($match->default_inventory_type_id??null)==$type->id) selected @endif>{{ $type->name }}</option>@endforeach</select></div>
<div class="col-lg-6 mb-2"><label class="small font-weight-bold">Default color</label><select id="default-color" name="default_color_master_id" class="form-control" style="width:100%"><option value="">Common / no color</option>@foreach($colors as $color)<option value="{{ $color->id }}" @if(($match->default_color_master_id??null)==$color->id) selected @endif>{{ $color->pantone_code??$color->hex }}</option>@endforeach</select></div>
<div class="col-lg-3 mb-2"><a href="{{ route('shopify.synchronization',['tab'=>'sizes']) }}" class="small">Manage global size matching</a></div>
<div class="col-lg-3 mb-2"><button class="btn btn-sync w-100" type="submit"><i class="fas fa-check"></i> Save</button></div>
</div>@include('pages.shopify.status',['label'=>$completion[$product['id']]??'Not synced'])
</form>
</div>
@endif
<form method="GET" class="d-flex flex-wrap mb-3 align-items-center filter-bar" style="gap:8px">
<select name="location" class="form-control filter" style="width:auto"><option value="">{{ $mode==='products'?'All locations':'Select location' }}</option>@foreach($locations as $loc)<option value="{{ $loc['id'] }}" @if($loc['id']===$location) selected @endif>{{ $loc['name'] }}</option>@endforeach</select>
@if(!$product)<span class="sync-badge ok">Active only</span>@endif
@if(!$product)<input name="search" class="form-control filter" style="width:auto;flex:1" value="{{ $search }}" placeholder="Search items...">@endif<button class="btn btn-outline-secondary btn-sm">Filter</button>
</form>
@if($listing)
@if($mode==='products')
@php
    $products=collect($listing['nodes']);
@endphp
<div class="table-responsive"><table class="table table-hover table-sm"><thead><tr><th>Product</th><th>Status</th><th>Price</th><th>Match / Channel</th><th></th></tr></thead><tbody>
@if($products->isEmpty())
<tr><td colspan="5">No products found.</td></tr>
@else
@foreach($products as $p)
@php
    $m=$matches->get($p['id']);
@endphp
<tr><td><a class="product-link" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">@if(!empty($p['featuredImage']['url']))<img class="product-thumb mr-2" src="{{ $p['featuredImage']['url'] }}" alt="">@endif{{ $p['title'] }}</a></td><td><span class="sync-badge {{ $p['status']==='ACTIVE'?'ok':'' }}">{{ ucfirst(strtolower($p['status'])) }}</span></td><td>{{ $p['priceRangeV2']['minVariantPrice']['amount'] }} {{ $p['priceRangeV2']['minVariantPrice']['currencyCode'] }}</td><td>@include('pages.shopify.status',['label'=>$completion[$p['id']]??'Not synced'])</td><td><a class="btn btn-sm btn-outline-secondary" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">Details</a></td></tr>
@endforeach
@endif
</tbody></table></div>
@else
<div class="d-flex justify-content-end mb-2">@can('manage stock adjustment')<button id="open-stock-modal" type="button" class="btn btn-sync btn-sm" disabled>Sync selected stock</button>@endcan</div>

<div class="table-responsive"><table class="table table-sm"><thead><tr><th style="width:70px"><input type="checkbox" id="select-all" @cannot('manage stock adjustment') disabled @endcannot aria-label="Select all eligible stocks"></th><th>Product / Variants</th><th>Size / SKU</th><th>Inventory</th><th>Price</th><th>Sync status</th></tr></thead><tbody>
@php
    $productGroups = collect($listing['nodes'])->groupBy('product.id');
@endphp
@if($productGroups->isEmpty())
<tr><td colspan="6">No inventory for this location.</td></tr>
@else
@foreach($productGroups as $group)
@php
$p=$group->first()['product']; $m=$matches->get($p['id']); $groupId='p'.basename($p['id']);
$available=$group->pluck('inventoryItem.inventoryLevel.quantities.0.quantity')->filter(fn($q)=>$q!==null);
$colorGroups=$group->groupBy(fn($variant)=>collect($variant['selectedOptions'])->first(fn($option)=>in_array(strtolower($option['name']),['color','colour']))['value']??'Common');
@endphp
<tr class="group-head"><td><button type="button" class="expand-stock" data-expand="{{ $groupId }}" aria-expanded="{{ $product?'true':'false' }}" aria-label="Toggle variants"><i class="fas fa-chevron-{{ $product?'down':'right' }}"></i></button><input type="checkbox" class="group-choice" @cannot('manage stock adjustment') disabled @endcannot data-group="{{ $groupId }}" aria-label="Select product stock"></td>
<td colspan="2"><a class="product-link" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">@if(!empty($p['featuredImage']['url']))<img class="product-thumb" src="{{ $p['featuredImage']['url'] }}" alt="">@endif{{ $p['title'] }}</a></td><td>{{ $available->isNotEmpty()?$available->sum().' in stock':'—' }}<br><small class="text-muted">{{ $group->count() }} {{ $group->count()===1?'variant':'variants' }}</small></td><td>{{ $p['priceRangeV2']['minVariantPrice']['amount'] }}</td><td>@include('pages.shopify.status',['label'=>$completion[$p['id']]??'Not synced'])</td></tr>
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
$stockRows=$mapping ? $localStocks->get($mapping->target_key,collect()) : collect();
$validMapping=$mapping && $m && (int)$mapping->product_match_id===(int)$m->id
    && $mapping->target_key===hash('sha256',implode('|',[$m->sub_product_id,$mapping->inventory_type_id,$mapping->size_id,$mapping->color_master_id??'null']));
$equal=$validMapping && $stockRows->count()===1 && (bool)$stockRows->first()->is_active && is_int($qty) && $qty>=0 && (int)$stockRows->first()->stock_qty===$qty;
$repairable=$validMapping && ($stockRows->isEmpty() || ($stockRows->count()===1 && (bool)$stockRows->first()->is_active));
$eligible=(!$automatic || !$mapping) && $m && $m->sales_channel_id && is_int($qty) && $qty>=0 && $p['status']==='ACTIVE' && (!$mapping || ($repairable && !$equal)) && $v['inventoryItem']['tracked'];
$stockStatus=$qty<0?'Negative Shopify stock':($equal?'Synced':($mapping?($repairable?'Stock mismatch':'Mapping requires review'):($eligible?'Ready':'Not synced')));
$shopifySize=\App\Services\ShopifySizeMappingService::label($v);
$sizeName=$shopifySize??$v['title'];
$defaultSize=$shopifySize!==null?($sizeMappings->get(\App\Services\ShopifySizeMappingService::normalize($shopifySize))->size_id??null):null;
@endphp
<tr class="variant-row" data-parent="{{ $groupId }}" data-color-parent="{{ $colorId }}" @unless($product) hidden @endunless><td class="text-right">@can('manage stock adjustment')<input type="checkbox" class="stock-choice" @unless($eligible) disabled @endunless data-mapped="{{ $mapping?1:0 }}" data-group="{{ $groupId }}" data-color-group="{{ $colorId }}" data-product="{{ $p['id'] }}" data-variant="{{ $v['id'] }}" data-label="{{ $p['title'].' / '.$v['title'] }}" data-qty="{{ $qty }}" data-type="{{ $mapping->inventory_type_id??$m->default_inventory_type_id??'' }}" data-size="{{ $mapping->size_id??$defaultSize??'' }}" data-color="{{ $mapping ? ($mapping->color_master_id??'') : ($m->default_color_master_id??'') }}">@endcan</td><td></td><td>{{ $sizeName }} @if($v['sku'])<small class="text-muted d-block">{{ $v['sku'] }}</small>@endif</td><td>{{ $qty!==null?$qty.' in stock':'—' }}</td><td>{{ $v['price'] }}</td><td><span class="sync-badge {{ $equal?'ok':($eligible?'ready':'pending') }}">{{ $stockStatus }} @if($validMapping && !$equal && $stockRows->count()===1)<small class="d-block">Encore: {{ $stockRows->first()->stock_qty }}</small>@endif</span></td></tr>
@endforeach
@endforeach
@endforeach
@endif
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
<div class="modal-body"><p class="small text-muted"><i class="fas fa-info-circle" style="color:#40cdb0"></i> Review preselected inventory type, size and color. Existing mappings are locked; only new mappings can be changed. Up to 25 stock records per adjustment.</p>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Product / Variant</th><th>Inventory Type *</th><th>Size *</th><th>Color</th><th>Current stock</th><th>Shopify target</th><th>Qty adjustment</th></tr></thead><tbody id="stock-sync-rows"></tbody></table></div></div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button><button id="confirm-stock-sync" class="btn btn-sync" disabled onclick="return confirm('Set selected local stock quantities to the Shopify quantities?')">Confirm Adjustment</button></div>
</form></div></div></div>
<template id="stock-row-template"><tr><td class="row-label"><input type="hidden" data-field="variant"></td><td><select class="form-control form-control-sm" data-field="inventory_type_id" required><option value="">Select type</option>@foreach($types as $type)<option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach</select></td><td><select class="form-control form-control-sm" data-field="size_id" required><option value="">Select size</option>@foreach($sizes as $size)<option value="{{ $size->id }}">{{ $size->size_name }}</option>@endforeach</select></td><td><select class="form-control form-control-sm stock-color-select" data-field="color_master_id" style="width:100%"><option value="">Common / no color</option>@foreach($colors as $color)<option value="{{ $color->id }}">{{ $color->pantone_code??$color->hex }}</option>@endforeach</select></td><td><span class="current-qty">—</span><input type="hidden" data-field="expected_local"></td><td class="row-qty"><input type="hidden" data-field="expected_shopify"></td><td class="delta-qty">—</td></tr></template>
<script>
document.addEventListener('DOMContentLoaded',function(){
const checks=Array.from(document.querySelectorAll('.stock-choice:not(:disabled)')), all=document.getElementById('select-all'), open=document.getElementById('open-stock-modal'), groups=Array.from(document.querySelectorAll('.group-choice'));
const children=g=>checks.filter(c=>c.dataset.group===g.dataset.group||c.dataset.colorGroup===g.dataset.group);
const refresh=()=>{const selected=checks.filter(c=>c.checked).length;if(open){open.disabled=selected===0||selected>25;open.textContent=selected>25?'Select up to 25 stock records':(selected?'Sync selected stock ('+selected+')':'Sync selected stock');}all.checked=checks.length>0&&checks.every(c=>c.checked);all.indeterminate=checks.some(c=>c.checked)&&!all.checked;groups.forEach(g=>{const rows=children(g);g.disabled=!rows.length;g.checked=rows.length>0&&rows.every(c=>c.checked);g.indeterminate=rows.some(c=>c.checked)&&!g.checked;});};
groups.forEach(g=>g.addEventListener('change',()=>{children(g).forEach(c=>c.checked=g.checked);refresh();}));refresh();
if(!open)return;
checks.forEach(c=>c.addEventListener('change',refresh));all.addEventListener('change',()=>{checks.forEach(c=>c.checked=all.checked);refresh();});
open.addEventListener('click',()=>{if(checks.filter(c=>c.checked).length>25)return;const body=document.getElementById('stock-sync-rows'),confirmButton=document.getElementById('confirm-stock-sync');confirmButton.disabled=true;
const modal=document.getElementById('stock-sync-modal');
document.body.appendChild(modal);
const jq=window.jQuery;
if(jq && typeof jq.fn.select2==='function'){
    jq(body).find('.select2-hidden-accessible').each(function(){jq(this).select2('destroy');});
}
body.replaceChildren();checks.filter(c=>c.checked).forEach((c,i)=>{
const row=document.getElementById('stock-row-template').content.cloneNode(true);
row.querySelector('.row-label').append(document.createTextNode(c.dataset.label));row.querySelector('.row-qty').append(document.createTextNode(c.dataset.qty));
const values={variant:c.dataset.variant,inventory_type_id:c.dataset.type,size_id:c.dataset.size,color_master_id:c.dataset.color,expected_shopify:c.dataset.qty};
row.querySelectorAll('[data-field]').forEach(el=>{const key=el.dataset.field;el.name='items['+i+']['+key+']';el.value=values[key]??'';});
const tr=row.querySelector('tr');let revision=0;
// Keep mapped destinations immutable; disabled selects still need hidden submitted values.
if(c.dataset.mapped==='1'){
    tr.querySelectorAll('select').forEach(el=>{
        const hidden=document.createElement('input');hidden.type='hidden';hidden.name=el.name;hidden.value=el.value;
        el.removeAttribute('name');el.disabled=true;el.after(hidden);
    });
}
const update=async()=>{const version=++revision;const local=tr.querySelector('[data-field="expected_local"]'),current=tr.querySelector('.current-qty'),delta=tr.querySelector('.delta-qty');local.value='';current.textContent='—';delta.textContent='—';confirmButton.disabled=true;
const params=new URLSearchParams({product:c.dataset.product});for(const key of ['inventory_type_id','size_id','color_master_id'])params.set(key,tr.querySelector('[data-field="'+key+'"]').value);
if(!params.get('inventory_type_id')||!params.get('size_id'))return;
try{const response=await fetch(@json(route('shopify.stock-preview'))+'?'+params.toString(),{headers:{Accept:'application/json'}});if(!response.ok)throw Error('preview');const result=await response.json();if(version!==revision||!tr.isConnected)return;local.value=result.quantity;current.textContent=result.quantity;const difference=Number(c.dataset.qty)-result.quantity;delta.textContent=(difference>0?'+':'')+difference;confirmButton.disabled=Array.from(body.querySelectorAll('[data-field="expected_local"]')).some(el=>el.value==='');}catch(e){if(version===revision)current.textContent='Unavailable';}};
body.append(row);
const colorSelect=tr.querySelector('.stock-color-select');
tr.querySelectorAll('select:not(.stock-color-select)').forEach(el=>el.addEventListener('change',update));
if(jq && typeof jq.fn.select2==='function'){
    jq(colorSelect).select2({
        width:'100%',
        dropdownParent:jq(modal),
        placeholder:'Common / no color',
        allowClear:true,
        minimumResultsForSearch:0
    }).on('change.shopifyStockColor',update);
}else{
    colorSelect.addEventListener('change',update);
}
update();
});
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
$(function(){
    if(typeof $.fn.select2 !== 'function') return;
    $('#local-product').select2({width:'100%',placeholder:'Search local product name or number',ajax:{url:@json(route('shopify.local-products')),dataType:'json',delay:250,data:p=>({q:p.term||''}),processResults:r=>r}});
    $('#default-color').select2({
        width:'100%',
        placeholder:'Common / no color',
        allowClear:true,
        minimumResultsForSearch:0
    });
});
</script>
@endif
@endsection

