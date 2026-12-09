@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Inventory Comparison</span>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
<form method="GET" class="filter-bar"><input name="search" class="form-control filter" style="flex:1" placeholder="Search product or variant" value="{{ request('search') }}"><label class="mb-0"><input type="checkbox" name="different" value="1" @if(request()->boolean('different')) checked @endif> Differences only</label><button class="gray_button">Filter</button></form>
@if($rows)
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Product</th><th>Size / Variant</th><th>Location</th><th>Shopify</th><th>Encore</th><th>Difference</th><th>Status</th></tr></thead><tbody>
@if($rows->isEmpty())
<tr><td colspan="7" class="text-center text-muted">No inventory records.</td></tr>
@else
@foreach($rows as $row)
<tr><td><a href="{{ route('shopify.product',['id'=>basename($row['product']['id']),'location'=>$row['location']['id']]) }}">{{ $row['product']['title'] }}</a></td><td>{{ $row['title'] }}</td><td>{{ $row['location']['name'] }}</td><td>{{ $row['qty'] ?? '—' }}</td><td>{{ $row['local'] ?? '—' }}</td><td>{{ $row['local']!==null && $row['qty']!==null ? $row['local']-$row['qty'] : '—' }}</td><td><span class="sync-badge {{ $row['mapped'] && $row['local']===$row['qty']?'ok':'pending' }}">{{ !$row['mapped']?'Mapping required':($row['local']===$row['qty']?'Synced':'Mismatch') }}</span></td></tr>
@endforeach
@endif
</tbody></table></div>
{{ $rows->onEachSide(1)->links('includes.pagination') }}
@endif
</div>
@endsection
