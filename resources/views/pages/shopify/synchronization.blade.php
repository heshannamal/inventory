@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Synchronization</span>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
@if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif
<div class="filter-bar d-flex flex-wrap align-items-center" style="gap:12px">
    <div>
        <span class="font_13_gray">Synchronization Status</span>
        <span class="sync-badge {{ $complete?'ok':'pending' }}">{{ $error?'Unable to verify':($complete?'Completed':'Incomplete') }}</span>
        <div class="small text-muted">Encore Custom — Sales Channel 2</div>
        @if(!$channelActive && !$error)<div class="small text-danger">Sales channel 2 is unavailable.</div>@endif
    </div>
    <div class="ml-auto">
        @can('manage orders')
            @can('manage stock adjustment')
                <form method="POST" action="{{ route('shopify.synchronization.automatic') }}" class="d-flex align-items-center" style="gap:8px">
                    @csrf
                    <input type="hidden" name="enabled" value="{{ $automatic?'0':'1' }}">
                    <label class="mb-0" for="automatic-switch">Automatic Synchronization</label>
                    <button id="automatic-switch" type="submit" role="switch" aria-checked="{{ $automatic?'true':'false' }}" class="{{ $automatic?'green_button':'gray_button' }}" @if(!$automatic && !$complete) disabled @endif>{{ $automatic?'ON':'OFF' }}</button>
                </form>
            @endcan
        @endcan
        @if($automatic && !$complete)<div class="small text-muted">Automatic synchronization is processing or requires review. See Auto Sync logs.</div>@endif
        @if(!$automatic)<div class="small text-muted">Only POS sales from the next activation onward will be imported. Reconcile stock before enabling.</div>@endif
    </div>
</div>
@if($rows)
    @if(!empty($counts['blocked_inventory']))<div class="alert alert-warning">{{ $counts['blocked_inventory'] }} inactive local stock destinations require review in <a href="{{ route('shopify.comparison',['different'=>1]) }}">Inventory Comparison</a>. These are excluded from active pending counts.</div>@endif
    <div class="filter-bar">
        @foreach(['products'=>'Unmatched Products','inventory'=>'Pending Stock'] as $key=>$label)
            <a class="{{ $tab===$key?'green_button':'gray_button' }}" href="{{ route('shopify.synchronization',['tab'=>$key]) }}">{{ $label }} ({{ $counts[$key] }})</a>
        @endforeach
        <a class="{{ $tab==='sizes'?'green_button':'gray_button' }}" href="{{ route('shopify.synchronization',['tab'=>'sizes']) }}">Size Matching</a>
        <span class="font_13_gray ml-auto"><a href="{{ route('shopify.orders') }}">Auto-synced POS orders: {{ $counts['synced_orders'] }}</a></span>
    </div>
    @if($tab==='sizes')
        @include('pages.shopify.size-matching')
    @else
    <div class="table-responsive"><table class="table table-sm">
        <thead><tr><th>Product</th><th>Details</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @if($rows->isEmpty())
            <tr><td colspan="4" class="text-center text-muted">No pending records.</td></tr>
        @else
            @foreach($rows as $row)
                <tr>
                    @if($tab==='products')
                        <td>{{ $row['title'] }}</td><td>{{ $row['status'] }}</td><td><span class="sync-badge pending">Not matched</span></td><td><a class="gray_button" href="{{ route('shopify.product',['id'=>basename($row['id'])]) }}">Match Product</a></td>
                    @else
                        <td>{{ $row['product']['title'] }}</td><td>{{ $row['title'] }} / {{ $row['location']['name'] }} / {{ $row['qty'] }} in stock</td><td><span class="sync-badge pending">{{ $row['issue'] }}</span></td><td><a class="gray_button" href="{{ route('shopify.product',['id'=>basename($row['product']['id']),'location'=>$row['location']['id']]) }}">Sync Inventory</a></td>
                    @endif
                </tr>
            @endforeach
        @endif
        </tbody>
    </table></div>
    @endif
    {{ $rows->onEachSide(1)->links('includes.pagination') }}
@endif
</div>
@endsection
