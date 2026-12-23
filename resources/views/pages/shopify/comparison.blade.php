@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Inventory Comparison</span>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="sx-page">
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
<form method="GET" class="sx-toolbar">
    <div class="sx-search"><i class="fa fa-search"></i><input name="search" placeholder="Search by product name or variant" value="{{ request('search') }}"></div>
    <label class="sx-check ms-auto ml-auto"><input type="checkbox" name="different" value="1" @if(request()->boolean('different')) checked @endif> Differences Only</label>
    <button class="sx-btn"><i class="fas fa-filter"></i> Filter</button>
</form>
@if($rows)
<div class="table-responsive"><table class="table table-sm sx-table"><thead><tr><th>Product</th><th>Size / Variant</th><th>Location</th><th class="text-right">Shopify</th><th class="text-right">Encore</th><th class="text-right">Differences</th><th class="text-center">Status</th></tr></thead><tbody>
@if($rows->isEmpty())
<tr><td colspan="7" class="text-center text-muted p-3">No inventory records.</td></tr>
@else
@foreach($rows as $row)
<tr><td><a href="{{ route('shopify.product',['id'=>basename($row['product']['id']),'location'=>$row['location']['id']]) }}">{{ $row['product']['title'] }}</a></td><td>{{ $row['title'] }}</td><td>{{ $row['location']['name'] }}</td><td class="text-right">{{ $row['qty'] ?? '—' }}</td><td class="text-right">{{ $row['local'] ?? '—' }}</td><td class="text-right">{{ $row['local']!==null && $row['qty']!==null ? $row['local']-$row['qty'] : '—' }}</td><td class="text-center"><span class="sync-badge {{ $row['mapped'] && $row['local']===$row['qty'] && empty($row['mapping']->manual_sync_plan)?'ok':'pending' }}">{{ !empty($row['mapping']->manual_sync_plan)?'Manual request pending':(!$row['mapped']?'Mapping required':($row['local']===$row['qty']?'Synced':'Mismatch')) }}</span></td></tr>
@endforeach
@endif
</tbody></table></div>
{{ $rows->onEachSide(1)->links('includes.pagination') }}
@endif
</div>
@endsection
