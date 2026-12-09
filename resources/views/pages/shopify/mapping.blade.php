@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Product Mapping</span>@endsection
@section('back')<a class="back-link" href="{{ route('shopify.products') }}"><i class="fas fa-arrow-left"></i> Products</a>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
@if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="GET" class="filter-bar"><input name="search" value="{{ $search }}" class="form-control filter" style="width:auto" placeholder="Search products"><select class="form-control filter" name="unmatched" style="width:auto"><option value="1" @if($unmatched) selected @endif>Unmatched only</option><option value="0" @unless($unmatched) selected @endunless>All active products</option></select><button class="gray_button">Filter</button><span class="font_13_gray">{{ $products->total() }} Products</span></form>
<form id="bulk-mapping" method="POST" action="{{ route('shopify.mapping.save') }}">@csrf
<div class="filter-bar"><label class="font_13_gray mb-0">Sales Channel</label><select name="sales_channel_id" required class="form-control filter" style="width:auto"><option value="">Select sales channel</option>@foreach($channels as $channel)<option value="{{ $channel->id }}">{{ $channel->name }}</option>@endforeach</select><button type="button" class="gray_button" id="select-suggestions">Select suggested matches</button><button class="green_button ml-auto" type="submit">Save Selected Matches</button></div>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th></th><th>Shopify Product</th><th>Matching Local Product</th><th>Status</th></tr></thead><tbody>
@forelse($products as $product)
@php
    $match = $matches->get($product['id']);
    $suggestion = $suggestions[$product['id']] ?? null;
    $local = $match ? $locals->get($match->sub_product_id) : $suggestion;
@endphp
<tr class="mapping-row"><td><input type="checkbox" class="mapping-choice" data-suggested="{{ !$match && $suggestion ? '1' : '0' }}"></td>
<td>@if(!empty($product['featuredImage']['url']))<img src="{{ $product['featuredImage']['url'] }}" width="44" height="44" style="object-fit:contain;margin-right:8px" alt="">@endif{{ $product['title'] }}<input type="hidden" data-field="product" value="{{ $product['id'] }}"></td>
<td><select class="form-control local-product" data-field="sub_product_id" style="width:100%"><option value="">Select product</option>@if($local)<option value="{{ $local->id }}" selected>{{ $local->product_name }} ({{ $local->sub_product_no }})</option>@endif</select></td>
<td><span class="sync-badge {{ $match?'ok':($suggestion?'ready':'pending') }}">{{ $match?'Matched':($suggestion?'Suggested':'Unmatched') }}</span></td></tr>
@empty<tr><td colspan="4" class="text-center text-muted">No products found.</td></tr>@endforelse
</tbody></table></div>
</form>
{{ $products->onEachSide(1)->links('includes.pagination') }}
</div>
<script>
$(function(){
    $('.local-product').select2({width:'100%',placeholder:'Select product',ajax:{url:@json(route('shopify.local-products')),dataType:'json',delay:250,data:p=>({q:p.term||''}),processResults:r=>r}});
    $('#select-suggestions').on('click',function(){$('.mapping-choice[data-suggested="1"]').prop('checked',true);});
    $('#bulk-mapping').on('submit',function(e){
        const selected=$('.mapping-row').filter(function(){return $(this).find('.mapping-choice').is(':checked');});
        if(!selected.length||selected.toArray().some(row=>!$(row).find('.local-product').val())){e.preventDefault();Swal.fire('Select products','Select a matching local product for each checked row.','warning');return;}
        $('.mapping-row [data-field]').removeAttr('name');
        selected.each(function(index){$(this).find('[data-field]').each(function(){this.name='items['+index+']['+this.dataset.field+']';});});
    });
});
</script>
@endsection
