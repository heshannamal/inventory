@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Synchronization</span>@endsection
@section('content')
@include('pages.shopify.theme')
<style>
.shopify-synchronization .sync-tabs{display:flex;align-items:stretch;gap:24px;border-bottom:1px solid #d6d8da;margin-bottom:20px;overflow-x:auto}
.shopify-synchronization .sync-tab{display:inline-flex;align-items:center;gap:8px;padding:12px 4px;border-bottom:3px solid transparent;color:#626b73;font-size:13px;font-weight:500;text-decoration:none;white-space:nowrap}
.shopify-synchronization .sync-tab:hover{color:#198d76}
.shopify-synchronization .sync-tab.is-active{border-bottom-color:#40cdb0;color:#198d76;font-weight:600}
.shopify-synchronization .tab-count{font-size:11px;padding:2px 8px;border-radius:12px;background:#eff1f4;color:#626b73}
.shopify-synchronization .is-active .tab-count{background:#e0f7ee;color:#19765a}
.shopify-synchronization .sync-overview{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:0 0 16px;margin-bottom:20px;border-bottom:1px solid #d6d8da}
.shopify-synchronization .auto-toggle{display:inline-flex;align-items:center;gap:8px;border:0;background:transparent;padding:4px 0;cursor:pointer;color:#5c656d;font-size:12px;font-weight:600}
.shopify-synchronization .auto-toggle-track{position:relative;width:44px;height:24px;border-radius:24px;background:#a9afb6;transition:background .15s}
.shopify-synchronization .auto-toggle-track:after{content:"";position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 3px #0002;transition:transform .15s}
.shopify-synchronization .auto-toggle[aria-checked="true"] .auto-toggle-track{background:#40cdb0}
.shopify-synchronization .auto-toggle[aria-checked="true"] .auto-toggle-track:after{transform:translateX(20px)}
.shopify-synchronization .auto-toggle:disabled{opacity:.45;cursor:not-allowed}
.shopify-synchronization .auto-toggle:focus-visible,.shopify-synchronization .sync-tab:focus-visible{outline:2px solid #198d76;outline-offset:3px}
@media(max-width:767px){.shopify-synchronization .sync-tabs{gap:16px}.shopify-synchronization .sync-overview{align-items:flex-start}.shopify-synchronization .sync-tab{font-size:12px}}
</style>
<div class="shopify-page shopify-synchronization">
<nav class="sync-tabs" aria-label="Synchronization sections">
    @foreach(['products'=>'Unmatched Products','inventory'=>'Pending Stock','sizes'=>'Size Matching'] as $key=>$label)
        <a class="sync-tab {{ $tab===$key?'is-active':'' }}" href="{{ route('shopify.synchronization',['tab'=>$key]) }}" @if($tab===$key) aria-current="page" @endif>
            {{ $label }}
            @if(isset($counts[$key]))<span class="tab-count">{{ $counts[$key] }}</span>@endif
        </a>
    @endforeach
</nav>
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
@if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif
<div class="sync-overview">
    <div>
        <span class="font_13_gray">Synchronization Status</span>
        <span class="sync-badge {{ $complete?'ok':'pending' }}">{{ $error?'Unable to verify':($complete?'Completed':'Incomplete') }}</span>
        @if(!$channelActive && !$error)<div class="small text-danger">Sales channel 2 is unavailable.</div>@endif
    </div>
    <div>
        @can('manage orders')
            @can('manage stock adjustment')
                <form method="POST" action="{{ route('shopify.synchronization.automatic') }}" class="d-flex align-items-center" style="gap:8px">
                    @csrf
                    <input type="hidden" name="enabled" value="{{ $automatic?'0':'1' }}">
                    <label class="mb-0" for="automatic-switch">Automatic Synchronization</label>
                    <button id="automatic-switch" type="submit" role="switch" aria-label="Automatic Synchronization" aria-checked="{{ $automatic?'true':'false' }}" class="auto-toggle" @if(!$automatic && !$complete) disabled title="Complete synchronization before enabling" @endif>
                        <span class="auto-toggle-track" aria-hidden="true"></span>
                        <span>{{ $automatic?'ON':'OFF' }}</span>
                    </button>
                </form>
            @endcan
        @endcan
        @if($automatic && !$complete)<div class="small text-muted">Automatic synchronization is processing or requires review. See Auto Sync logs.</div>@endif
    </div>
</div>
@if($rows)
    @if(!empty($counts['blocked_inventory']))<div class="alert alert-warning">{{ $counts['blocked_inventory'] }} inactive local stock destinations require review in <a href="{{ route('shopify.comparison',['different'=>1]) }}">Inventory Comparison</a>. These are excluded from active pending counts.</div>@endif
    <div class="d-flex justify-content-end mb-3">
        <a class="font_13_gray" href="{{ route('shopify.orders') }}">Auto-synced POS orders: {{ $counts['synced_orders'] }}</a>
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
                        <td>{{ $row['product']['title'] }}</td><td>{{ $row['title'] }} / {{ $row['location']['name'] }} / {{ $row['qty'] }} in stock @if(($row['local']??null)!==null)<small class="text-muted d-block">Encore: {{ $row['local'] }}</small>@endif</td><td><span class="sync-badge pending">{{ $row['issue'] }}</span></td><td>@if($row['qty']<0)<span class="text-muted">Correct in Shopify</span>@else<a class="gray_button" href="{{ route('shopify.product',['id'=>basename($row['product']['id']),'location'=>$row['location']['id'],'variant'=>$row['id']]) }}">Sync Inventory</a>@endif</td>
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
