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

/* ===== Shopify Products  ===== */
.shopify-sync{border-radius:6px!important;padding:12px 16px!important}
.shopify-sync .filter-bar{border-bottom:1px solid #ECEDEE;padding-bottom:10px;margin-bottom:14px!important;gap:8px}
.shopify-sync .sh-chip{--chev:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");display:inline-flex;align-items:center;gap:4px;margin:0;padding:4px 12px;background:#F4F5F6;border:1px solid #E1E3E5;border-radius:20px;font-size:13px;color:#8A9198;white-space:nowrap;cursor:pointer}
.shopify-sync .sh-chip:focus-within{border-color:#47D6B6}
.shopify-sync .sh-chip select{appearance:none;border:0;outline:0;padding:0 14px 0 0;background:var(--chev) right center/9px no-repeat;font-size:13px;color:#333F48;cursor:pointer;max-width:200px}
.shopify-sync .sh-active{display:inline-flex;align-items:center;padding:4px 12px;font-size:12px;color:#3BAA6B;background:#E8F8EE;border:1px solid #CDEFD9;border-radius:20px;white-space:nowrap}
.shopify-sync .sh-search{position:relative;flex:1 1 220px;max-width:320px;margin:0 auto}
.shopify-sync .sh-search i{position:absolute;left:2px;top:50%;transform:translateY(-50%);color:#B3B3B3;font-size:14px}
.shopify-sync .sh-search input{width:100%;padding:6px 6px 6px 22px;border:0;border-bottom:1px solid #D6D8DA;outline:0;background:none;font-size:13px;color:#14191D}
.shopify-sync .sh-search input:focus{border-bottom-color:#47D6B6}
.shopify-sync .sh-filter-btn{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;font-size:12px;text-transform:uppercase;color:#47D6B6;background:#fff;border:1px solid #47D6B6;border-radius:4px;cursor:pointer;white-space:nowrap}
.shopify-sync .sh-filter-btn:hover{background:#E6F6F1}
.shopify-sync .sh-table{margin:0}
.shopify-sync .sh-table thead th{background:#6F6F6F!important;color:#fff!important;font-size:12px!important;font-weight:600;text-transform:uppercase;padding:10px 8px!important;white-space:nowrap;border:0}
.shopify-sync .sh-table td{font-size:13px!important;padding:8px!important;border-top:0!important;border-bottom:1px solid #ECEDEE}
.shopify-sync .sh-table tbody tr:hover{background:#FAFBFB}
.shopify-sync .sh-table .product-link{display:inline-flex;align-items:center}
.shopify-sync .sh-table .sync-badge{padding:2px 10px;border:1px solid transparent}
.shopify-sync .sh-table .sync-badge.ok{background:#E8F8EE;color:#3BAA6B;border-color:#CDEFD9}
.shopify-sync .sh-view{color:#8A9198;font-size:14px;text-decoration:none;padding:0 6px}
.shopify-sync .sh-view:hover{color:#14191D}
/* page numbers: small boxes like the other pages (this page only) */
.shopify-sync #pagination-container{border-top:0!important;padding:14px 0 0!important}
.shopify-sync #pagination-info{font-size:12px!important;color:#8A9198!important}
.shopify-sync #pagination-controls{gap:6px!important}
.shopify-sync #pagination-controls .gray_button,.shopify-sync #pagination-controls .green_button{min-width:28px!important;height:28px;padding:0 8px!important;display:inline-flex!important;align-items:center;justify-content:center;border-radius:4px!important;box-shadow:none!important;font-size:12px!important;text-transform:none}
.shopify-sync #pagination-controls .gray_button{background:none!important;border:1px solid transparent!important;color:#8A9198!important}
.shopify-sync #pagination-controls .green_button{background:#F4F5F6!important;border:1px solid #D6D8DA!important;color:#14191D!important}
.shopify-sync #pagination-controls .gray_button:disabled{color:#D0D3D6!important}

/* ===== Shopify Inventory  ===== */
.shopify-sync .sh-divider{width:1px;height:24px;background:#E1E3E5}
.shopify-sync .sh-sync-btn{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;font-size:12px;text-transform:uppercase;color:#fff;background:#47D6B6;border:1px solid #47D6B6;border-radius:4px;white-space:nowrap}
.shopify-sync .sh-sync-btn::before{content:"\f021";font-family:"Font Awesome 6 Free","Font Awesome 5 Free";font-weight:900}
.shopify-sync .sh-sync-btn:disabled{opacity:.45;cursor:default}
.shopify-sync .sh-inv .expand-stock{padding:0 8px 0 0;color:#14191D}
.shopify-sync .sh-inv .sh-sub{font-size:11px;color:#8A9198}
.shopify-sync .sh-inv input[type="checkbox"]{accent-color:#47D6B6}
.shopify-sync .sh-inv .variant-head td{background:#6F6F6F!important;color:#fff;font-size:11px!important;font-weight:600;text-transform:uppercase;padding:8px!important;border:0}
.shopify-sync .sh-inv .variant-head td:first-child{background:#fff!important}
.shopify-sync .sh-inv .color-head td{background:#E6E7E8!important;border-bottom:1px solid #fff}
.shopify-sync .sh-inv .color-head td:first-child,.shopify-sync .sh-inv .variant-row td:first-child{background:#fff!important}
.shopify-sync .sh-inv .variant-row td{background:#F7F7F7!important;border-bottom:1px solid #ECEDEE!important}
/* Shopify product images */
.shopify-sync .sh-gallery{border-top:1px solid #ECEDEE;margin-top:16px;padding-top:16px}
.shopify-sync .sh-gallery-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(135px,165px));gap:12px}
.shopify-sync .sh-gallery-item{display:flex;flex-direction:column;overflow:hidden;border:1px solid #E1E3E5;border-radius:4px;text-decoration:none;color:#333F48;background:#fff}
.shopify-sync .sh-gallery-item:hover,.shopify-sync .sh-gallery-item:focus-visible{border-color:#47D6B6;color:#198d76;text-decoration:none}
.shopify-sync .sh-gallery-img{width:100%;aspect-ratio:1/1;display:block;object-fit:contain;background:#F6F7F8}
.shopify-sync .sh-gallery-download{padding:8px;text-align:center;font-size:12px;border-top:1px solid #ECEDEE}
@media(max-width:480px){.shopify-sync .sh-gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
.shopify-sync .sh-product-sync{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;color:#fff!important;background:#47D6B6;border:1px solid #47D6B6;border-radius:4px;font-size:12px;white-space:nowrap;text-decoration:none}
.shopify-sync .sh-product-sync:hover{background:#29b89b;border-color:#29b89b;text-decoration:none}
.shopify-sync .sh-product-sync:disabled{opacity:.5;cursor:not-allowed}
#stock-sync-modal .sh-direction{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px}
#stock-sync-modal .sh-direction select{width:auto;min-width:220px}
#stock-sync-modal .sh-direction-notice{font-size:12px;color:#5c656d}
.shopify-sync .sh-display-btn{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;color:#198d76;background:#fff;border:1px solid #47d6b6;border-radius:4px;font-size:12px;white-space:nowrap;margin:2px}
.shopify-sync .sh-display-btn:hover{background:#e6f6f1}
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
@if($imageError && !empty($product['featuredImage']['url']))<img src="{{ $product['featuredImage']['url'] }}" alt="" width="100" class="mr-3">@endif
<div class="flex-grow-1"><b>{{ $product['title'] }}</b><p>{{ $product['description'] }}</p><small>{{ $product['status'] }}</small></div>
@include('pages.shopify.display-settings-button',['displayProduct'=>$product])
@can('manage stock adjustment')
    @if($match && $match->sales_channel_id)
        <button type="button" class="sh-product-sync ml-auto" data-sync-product="{{ 'p'.basename($product['id']) }}"><i class="fas fa-sync-alt"></i> Sync</button>
    @else
        <a class="sh-product-sync ml-auto" href="#product-match"><i class="fas fa-sync-alt"></i> Sync</a>
    @endif
@endcan
</div>
<section class="sh-gallery" aria-label="Shopify product images">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <strong>Product Images @if(count($productImages)) ({{ count($productImages) }}) @endif</strong>
    </div>
    @if($imageError)
        <p class="small text-muted mb-0">{{ $imageError }}</p>
    @elseif(empty($productImages))
        <p class="small text-muted mb-0">No product images available in Shopify.</p>
    @else
        <div class="sh-gallery-grid">
            @foreach($productImages as $image)
                <a class="sh-gallery-item" href="{{ route('shopify.product.image.download',['id'=>$id,'image'=>$image['id']]) }}" aria-label="Download {{ $product['title'] }} image {{ $loop->iteration }}" title="Download image {{ $loop->iteration }}">
                    <img class="sh-gallery-img" src="{{ $image['url'] }}" alt="{{ $image['alt'] ?: $product['title'].' - image '.$loop->iteration }}" loading="lazy">
                    <span class="sh-gallery-download"><i class="fas fa-download" aria-hidden="true"></i> Download Image {{ $loop->iteration }}</span>
                </a>
            @endforeach
        </div>
    @endif
</section>
<form method="POST" action="{{ route('shopify.match',$id) }}" class="match-section" id="product-match">@csrf
<div class="row align-items-end">
<div class="col-lg-6 mb-2"><label class="small font-weight-bold">Matching local product</label><select id="local-product" name="sub_product_id" class="form-control" style="width:100%" required>@if($local)<option value="{{ $local->id }}" selected>{{ $local->product_name }} ({{ $local->sub_product_no }})</option>@endif</select></div>
<div class="col-lg-3 mb-2"><label class="small font-weight-bold">Sales channel</label><select name="sales_channel_id" class="form-control" required><option value="">Select sales channel</option>@foreach($channels as $channel)<option value="{{ $channel->id }}" @if(($match->sales_channel_id??null)==$channel->id) selected @endif>{{ $channel->name }}</option>@endforeach</select></div>
<div class="col-lg-3 mb-2"><label class="small font-weight-bold">Default inventory type</label><select name="default_inventory_type_id" class="form-control" required><option value="">Select inventory type</option>@foreach($types as $type)<option value="{{ $type->id }}" @if(($match->default_inventory_type_id??null)==$type->id) selected @endif>{{ $type->name }}</option>@endforeach</select></div>
<div class="col-lg-6 mb-2"><label class="small font-weight-bold">Default color</label><select id="default-color" name="default_color_master_id" class="form-control" style="width:100%"><option value="">Common / no color</option>@foreach($colors as $color)<option value="{{ $color->id }}" @if(($match->default_color_master_id??null)==$color->id) selected @endif>{{ $color->pantone_code??$color->hex }}</option>@endforeach</select></div>
<div class="col-lg-3 mb-2"><a href="{{ route('shopify.synchronization',['tab'=>'sizes']) }}" class="small">Manage global size matching</a></div>
<div class="col-lg-3 mb-2"><button class="btn btn-sync w-100" type="submit"><i class="fas fa-check"></i> {{ $match && $match->sales_channel_id ? 'Save' : 'Save Match' }}</button></div>
</div>@include('pages.shopify.status',['label'=>$completion[$product['id']]??'Not synced'])
@if($match && $match->sales_channel_id && (!$match->default_inventory_type_id || !$channelPairs->has(\App\Services\ShopifySyncService::channelPairKey($match->sales_channel_id, $match->sub_product_id, $match->default_inventory_type_id))))
    <p class="small text-warning mt-2 mb-0">Save the sales channel and inventory type above to restore the inventory-specific assignment before syncing stock.</p>
@endif
</form>
</div>
@endif
<form method="GET" class="d-flex flex-wrap mb-3 align-items-center filter-bar" id="product-stock-sync">
<label class="sh-chip">Locations | <select name="location"><option value="">{{ $mode==='products'?'All':'Select location' }}</option>@foreach($locations as $loc)<option value="{{ $loc['id'] }}" @if($loc['id']===$location) selected @endif>{{ $loc['name'] }}</option>@endforeach</select></label>
@if(!$product)<span class="sh-active">{{ $mode==='products'?'Active products only':'Active only' }}</span>@endif
@if(!$product)<div class="sh-search"><i class="fa fa-search"></i><input name="search" value="{{ $search }}" placeholder="Search by product name"></div>@endif
<button class="sh-filter-btn {{ $product ? 'ml-auto' : '' }}"><i class="fas fa-filter"></i> Filter</button>
@if($listing && $mode!=='products') @can('manage stock adjustment')<span class="sh-divider"></span><button id="open-stock-modal" type="button" class="sh-sync-btn" disabled>Sync selected stock</button>@endcan @endif
</form>
@if($listing)
@if($mode==='products')
@php
    $products=collect($listing['nodes']);
@endphp
@php
    $priceCurrency=$products->first()['priceRangeV2']['minVariantPrice']['currencyCode']??null;
@endphp
<div class="table-responsive"><table class="table table-sm sh-table"><thead><tr><th>Product</th><th>Status</th><th class="text-right">Price{{ $priceCurrency ? ' ('.$priceCurrency.')' : '' }}</th><th>Match / Channel</th><th class="text-center" style="width:270px">Action</th></tr></thead><tbody>
@if($products->isEmpty())
<tr><td colspan="5" class="text-center p-3">No products found.</td></tr>
@else
@foreach($products as $p)
@php
    $m=$matches->get($p['id']);
@endphp
<tr><td><a class="product-link" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">@if(!empty($p['featuredImage']['url']))<img class="product-thumb mr-2" src="{{ $p['featuredImage']['url'] }}" alt="">@endif{{ $p['title'] }}</a></td><td><span class="sync-badge {{ $p['status']==='ACTIVE'?'ok':'' }}">{{ ucfirst(strtolower($p['status'])) }}</span></td><td class="text-right">{{ number_format((float)$p['priceRangeV2']['minVariantPrice']['amount'],2) }}@if($priceCurrency && $p['priceRangeV2']['minVariantPrice']['currencyCode']!==$priceCurrency) {{ $p['priceRangeV2']['minVariantPrice']['currencyCode'] }}@endif</td><td>@include('pages.shopify.status',['label'=>$completion[$p['id']]??'Not synced'])</td><td class="text-center"><a class="sh-view" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}" title="Details"><i class="far fa-eye"></i></a> @can('manage stock adjustment')<a class="sh-product-sync" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location,'sync'=>1]) }}{{ !$m || !$m->sales_channel_id ? '#product-match' : '#product-stock-sync' }}"><i class="fas fa-sync-alt"></i> Sync</a>@endcan @include('pages.shopify.display-settings-button',['displayProduct'=>$p])</td></tr>
@endforeach
@endif
</tbody></table></div>
@else

@php
    $invFirst=collect($listing['nodes'])->first();
    $invCurrency=$invFirst['product']['priceRangeV2']['minVariantPrice']['currencyCode']??null;
@endphp
<div class="table-responsive"><table class="table table-sm sh-table sh-inv"><thead><tr><th style="width:44px"><input type="checkbox" id="select-all" @cannot('manage stock adjustment') disabled @endcannot aria-label="Select all eligible stocks"></th><th>Product</th><th>Size / SKU</th><th>Inventory</th><th class="text-right">Price{{ $invCurrency ? ' ('.$invCurrency.')' : '' }}</th><th>Sync Status</th></tr></thead><tbody>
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
<tr class="group-head"><td><input type="checkbox" class="group-choice" @cannot('manage stock adjustment') disabled @endcannot data-group="{{ $groupId }}" aria-label="Select product stock"></td>
<td><button type="button" class="expand-stock" data-expand="{{ $groupId }}" aria-expanded="{{ $product?'true':'false' }}" aria-label="Toggle variants"><i class="fas fa-chevron-{{ $product?'down':'right' }}"></i></button><a class="product-link" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location]) }}">@if(!empty($p['featuredImage']['url']))<img class="product-thumb" src="{{ $p['featuredImage']['url'] }}" alt="">@endif{{ $p['title'] }}</a></td><td></td><td>{{ $available->isNotEmpty()?$available->sum().' in stock':'—' }}<br><small class="sh-sub">{{ $group->count() }} {{ $group->count()===1?'Variant':'Variants' }}</small></td><td class="text-right">{{ number_format((float)$p['priceRangeV2']['minVariantPrice']['amount'],2) }}</td><td>@include('pages.shopify.status',['label'=>$completion[$p['id']]??'Not synced'])
@can('manage stock adjustment')
@if(!$product)<a class="sh-product-sync" href="{{ route('shopify.product',['id'=>basename($p['id']),'location'=>$location,'sync'=>1]) }}{{ !$m || !$m->sales_channel_id ? '#product-match' : '#product-stock-sync' }}"><i class="fas fa-sync-alt"></i> Sync</a>@endif
@endcan
@if(!$product) @include('pages.shopify.display-settings-button',['displayProduct'=>$p]) @endif
</td></tr>
<tr class="variant-head" data-parent="{{ $groupId }}" @unless($product) hidden @endunless><td></td><td>Variants</td><td>Size / SKU</td><td>Stock</td><td class="text-right">Price{{ $invCurrency ? ' ('.$invCurrency.')' : '' }}</td><td>Sync Status</td></tr>
@foreach($colorGroups as $colorName=>$colorGroup)
@php
    $colorId=$groupId.'c'.$loop->index;
@endphp
<tr class="color-head" data-parent="{{ $groupId }}" @unless($product) hidden @endunless><td><input type="checkbox" class="group-choice" @cannot('manage stock adjustment') disabled @endcannot data-group="{{ $colorId }}" aria-label="Select color stock"></td><td colspan="2"><button type="button" class="expand-stock" data-expand="{{ $colorId }}" aria-expanded="true" aria-label="Toggle color sizes"><i class="fas fa-chevron-down"></i></button>{{ $colorName }}</td><td>{{ $colorGroup->sum(fn($v)=>$v['inventoryItem']['inventoryLevel']['quantities'][0]['quantity']??0) }} in stock</td><td></td><td></td></tr>
@foreach($colorGroup as $v)
@php
$qty=$v['inventoryItem']['inventoryLevel']['quantities'][0]['quantity']??null;
$mapping=$saved->get($v['id']);
$stockRows=$mapping ? $localStocks->get($mapping->target_key,collect()) : collect();
$validMapping=$mapping && $m && (int)$mapping->product_match_id===(int)$m->id
    && $mapping->target_key===hash('sha256',implode('|',[$m->sub_product_id,$mapping->inventory_type_id,$mapping->size_id,$mapping->color_master_id??'null']));
$selectedType=$mapping->inventory_type_id??$m->default_inventory_type_id??null;
$channelReady=$m && $m->sales_channel_id && $selectedType && $channelPairs->has(\App\Services\ShopifySyncService::channelPairKey($m->sales_channel_id,$m->sub_product_id,$selectedType));
$equal=$channelReady && $validMapping && $stockRows->count()===1 && (bool)$stockRows->first()->is_active && is_int($qty) && $qty>=0 && (int)$stockRows->first()->stock_qty===$qty;
$repairable=$validMapping && ($stockRows->isEmpty() || ($stockRows->count()===1 && (bool)$stockRows->first()->is_active));
$eligible=$channelReady && is_int($qty) && $qty>=0 && $p['status']==='ACTIVE' && (!$mapping || $repairable) && $v['inventoryItem']['tracked'];
$stockStatus=!empty($mapping->manual_sync_plan)?'Manual request pending':($qty<0?'Negative Shopify stock':($equal?'Synced':($m && $m->sales_channel_id && !$channelReady?'Sales channel required':($mapping?($repairable?'Stock mismatch':'Mapping requires review'):($eligible?'Ready':'Not synced')))));
$shopifySize=\App\Services\ShopifySizeMappingService::label($v);
$sizeName=$shopifySize??$v['title'];
$defaultSize=$shopifySize!==null?($sizeMappings->get(\App\Services\ShopifySizeMappingService::normalize($shopifySize))->size_id??null):null;
@endphp
<tr class="variant-row" data-parent="{{ $groupId }}" data-color-parent="{{ $colorId }}" @unless($product) hidden @endunless><td>@can('manage stock adjustment')<input type="checkbox" class="stock-choice" @unless($eligible) disabled @endunless data-mapped="{{ $mapping?1:0 }}" data-pending="{{ !empty($mapping->manual_sync_plan)?1:0 }}" data-pending-target="{{ !empty($mapping->manual_sync_plan) ? (json_decode($mapping->manual_sync_plan,true)['after']??'') : '' }}" data-group="{{ $groupId }}" data-color-group="{{ $colorId }}" data-product="{{ $p['id'] }}" data-variant="{{ $v['id'] }}" data-label="{{ $p['title'].' / '.$v['title'] }}" data-qty="{{ $qty }}" data-type="{{ $mapping->inventory_type_id??$m->default_inventory_type_id??'' }}" data-size="{{ $mapping->size_id??$defaultSize??'' }}" data-color="{{ $mapping ? ($mapping->color_master_id??'') : ($m->default_color_master_id??'') }}">@endcan</td><td></td><td>{{ $sizeName }} @if($v['sku'])<small class="text-muted d-block">{{ $v['sku'] }}</small>@endif</td><td>{{ $qty!==null?$qty.' in stock':'—' }}</td><td class="text-right">{{ number_format((float)$v['price'],2) }}</td><td><span class="sync-badge {{ $equal && empty($mapping->manual_sync_plan)?'ok':($eligible?'ready':'pending') }}">{{ $stockStatus }} @if($validMapping && !$equal && $stockRows->count()===1)<small class="d-block">Encore: {{ $stockRows->first()->stock_qty }}</small>@endif</span></td></tr>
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
<div class="modal-header"><h5 class="modal-title">Synchronize Stock</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button></div>
<div class="modal-body"><p class="small text-muted">Review the inventory type, size and color for each variant. Existing mappings cannot be changed. Sync up to 25 variants at the selected location per request.</p>
<div class="sh-direction"><label for="stock-direction" class="mb-0 font-weight-bold">Sync direction</label><select id="stock-direction" name="direction" class="form-control" required><option value="">Select direction</option><option value="shopify_to_encore">Shopify → Encore</option><option value="encore_to_shopify">Encore → Shopify</option></select></div>
<p id="stock-direction-notice" class="sh-direction-notice">Choose which system's stock quantities should be kept.</p>
<div id="stock-review" class="mb-2" hidden><label class="small"><input type="checkbox" name="verified" value="1"> I verified both balances are equal and want to close an expired manual Shopify request.</label></div>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Product / Variant</th><th>Inventory Type *</th><th>Size *</th><th>Color</th><th>Encore stock</th><th>Shopify stock</th><th>Qty adjustment</th></tr></thead><tbody id="stock-sync-rows"></tbody></table></div></div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button><button id="confirm-stock-sync" class="btn btn-sync" disabled >Confirm Sync</button></div>
</form></div></div></div>
<template id="stock-row-template"><tr><td class="row-label"><input type="hidden" data-field="variant"></td><td><select class="form-control form-control-sm" data-field="inventory_type_id" required><option value="">Select type</option>@foreach($types as $type)<option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach</select></td><td><select class="form-control form-control-sm" data-field="size_id" required><option value="">Select size</option>@foreach($sizes as $size)<option value="{{ $size->id }}">{{ $size->size_name }}</option>@endforeach</select></td><td><select class="form-control form-control-sm stock-color-select" data-field="color_master_id" style="width:100%"><option value="">Common / no color</option>@foreach($colors as $color)<option value="{{ $color->id }}">{{ $color->pantone_code??$color->hex }}</option>@endforeach</select></td><td><span class="current-qty">—</span><input type="hidden" data-field="expected_local"></td><td class="row-qty"><input type="hidden" data-field="expected_shopify"></td><td class="delta-qty">—</td></tr></template>
<script>
document.addEventListener('DOMContentLoaded',function(){
const checks=Array.from(document.querySelectorAll('.stock-choice:not(:disabled)')), all=document.getElementById('select-all'), open=document.getElementById('open-stock-modal'), groups=Array.from(document.querySelectorAll('.group-choice'));
const children=g=>checks.filter(c=>c.dataset.group===g.dataset.group||c.dataset.colorGroup===g.dataset.group);
const refresh=()=>{const selected=checks.filter(c=>c.checked).length;if(open){open.disabled=selected===0||selected>25;open.textContent=selected>25?'Select up to 25 stock records':(selected?'Sync selected stock ('+selected+')':'Sync selected stock');}all.checked=checks.length>0&&checks.every(c=>c.checked);all.indeterminate=checks.some(c=>c.checked)&&!all.checked;groups.forEach(g=>{const rows=children(g);g.disabled=!rows.length;g.checked=rows.length>0&&rows.every(c=>c.checked);g.indeterminate=rows.some(c=>c.checked)&&!g.checked;});};
groups.forEach(g=>g.addEventListener('change',()=>{children(g).forEach(c=>c.checked=g.checked);refresh();}));refresh();
if(!open)return;
document.querySelectorAll('[data-sync-product]').forEach(button=>{
    const eligible=checks.filter(c=>c.dataset.group===button.dataset.syncProduct);
    button.disabled=!eligible.length;
    button.addEventListener('click',()=>{
        checks.forEach(c=>c.checked=eligible.slice(0,25).includes(c));refresh();open.click();
    });
});
checks.forEach(c=>c.addEventListener('change',refresh));all.addEventListener('change',()=>{checks.forEach(c=>c.checked=all.checked);refresh();});
open.addEventListener('click',()=>{if(checks.filter(c=>c.checked).length>25)return;const body=document.getElementById('stock-sync-rows'),confirmButton=document.getElementById('confirm-stock-sync');confirmButton.disabled=true;
const modal=document.getElementById('stock-sync-modal');
const direction=document.getElementById('stock-direction'), notice=document.getElementById('stock-direction-notice');
direction.value='';
modal.querySelector('[name="verified"]').checked=false;
const selected=checks.filter(c=>c.checked), pending=selected.some(c=>c.dataset.pending==='1');
document.getElementById('stock-review').hidden=!pending;
const updateConfirm=()=>{
    const rows=Array.from(body.querySelectorAll('tr'));
    const outbound=direction.value==='encore_to_shopify';
    const missing=outbound&&rows.some(tr=>tr.dataset.hasStock!=='1');
    notice.textContent= !direction.value?'Choose which system’s stock quantities should be kept.':(missing?'Encore stock must exist for each selected variant before sending stock to Shopify.':(pending&&!outbound?'A pending outgoing request must be retried as Encore → Shopify.':(pending?'Pending requests will retry their original recorded target using the same request key. Other selected rows will use the displayed Encore balance.':(outbound?'Shopify stock will be set to the displayed Encore balance.':'Encore stock will be set to the displayed Shopify balance.'))));
    rows.forEach(tr=>{
        const local=tr.querySelector('[data-field="expected_local"]').value, remote=tr.querySelector('[data-field="expected_shopify"]').value;
        const delta=direction.value&&local!==''?(outbound?Number(local)-Number(remote):Number(remote)-Number(local)):null;
        tr.querySelector('.delta-qty').textContent=tr.dataset.pendingTarget!==''?'Retry pending':(delta===null?'—':(delta>0?'+':'')+delta);
    });
    confirmButton.disabled=!direction.value||!rows.length||missing||(pending&&!outbound)||rows.some(tr=>tr.querySelector('[data-field="expected_local"]').value==='');
};
direction.onchange=updateConfirm;
modal.querySelector('form').onsubmit=()=>!confirmButton.disabled&&confirm(pending?'Retry pending Shopify stock requests and sync selected remaining variants?':(direction.value==='encore_to_shopify'?'Set selected Shopify stock to the reviewed Encore quantities?':'Set selected Encore stock to the reviewed Shopify quantities?'));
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
const tr=row.querySelector('tr');tr.dataset.pendingTarget=c.dataset.pendingTarget||'';if(c.dataset.pending==='1')row.querySelector('.row-label').append(document.createTextNode(' (pending target: '+c.dataset.pendingTarget+')'));let revision=0;
// Keep mapped destinations immutable; disabled selects still need hidden submitted values.
if(c.dataset.mapped==='1'){
    tr.querySelectorAll('select').forEach(el=>{
        const hidden=document.createElement('input');hidden.type='hidden';hidden.name=el.name;hidden.value=el.value;
        el.removeAttribute('name');el.disabled=true;el.after(hidden);
    });
}
const update=async()=>{const version=++revision;const local=tr.querySelector('[data-field="expected_local"]'),current=tr.querySelector('.current-qty'),delta=tr.querySelector('.delta-qty');local.value='';tr.dataset.hasStock='';current.textContent='—';delta.textContent='—';confirmButton.disabled=true;
const params=new URLSearchParams({product:c.dataset.product});for(const key of ['inventory_type_id','size_id','color_master_id'])params.set(key,tr.querySelector('[data-field="'+key+'"]').value);
if(!params.get('inventory_type_id')||!params.get('size_id'))return;
try{const response=await fetch(@json(route('shopify.stock-preview'))+'?'+params.toString(),{headers:{Accept:'application/json'}});const result=await response.json();if(!response.ok)throw Error(result.message||'Preview unavailable');if(version!==revision||!tr.isConnected)return;local.value=result.quantity;tr.dataset.hasStock=result.has_stock?'1':'0';current.textContent=result.quantity;current.removeAttribute('title');updateConfirm();}catch(e){if(version===revision){current.textContent='Unavailable';current.title=e.message;updateConfirm();}}};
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
@if($product && request()->boolean('sync') && !empty($match->sales_channel_id) && !session('success') && !session('shopify_error'))
    const productSync=document.querySelector('[data-sync-product]');
    if(productSync&&!productSync.disabled)productSync.click();
@endif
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
@include('pages.shopify.display-settings-modal')
@endsection
