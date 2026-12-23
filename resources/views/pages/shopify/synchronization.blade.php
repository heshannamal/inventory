@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Synchronization</span>@endsection
@section('content')
@include('pages.shopify.theme')
<style>
/* ===== Shopify Synchronization  ===== */
.shopify-synchronization{margin:0 12px}
/* tabs sit on the gray page, above the white card */
.shopify-synchronization .sync-tabs{display:flex;align-items:stretch;gap:24px;border-bottom:1px solid #D6D8DA;margin-bottom:12px;overflow-x:auto}
.shopify-synchronization .sync-tab{display:inline-flex;align-items:center;gap:6px;padding:10px 2px;border-bottom:2px solid transparent;color:#8A9198;font-size:12px;text-transform:uppercase;text-decoration:none;white-space:nowrap}
.shopify-synchronization .sync-tab:hover{color:#14191D}
.shopify-synchronization .sync-tab.is-active{border-bottom-color:#14191D;color:#14191D}
.shopify-synchronization .tab-count{font-size:11px;padding:1px 7px;border-radius:10px;background:#E6E7E8;color:#5C656D}
.shopify-synchronization .is-active .tab-count{background:#FFF6D6;color:#E0A800}
.shopify-synchronization .sy-card{display:flex;flex-direction:column;min-height:calc(100vh - 200px);background:#fff;border-radius:6px;padding:12px 16px}
/* top row: automatic switch (left) | status + auto-synced orders (right) */
.shopify-synchronization .sync-overview{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;padding-bottom:10px;margin-bottom:14px;border-bottom:1px solid #ECEDEE}
.shopify-synchronization .sy-auto label{font-size:13px;color:#14191D}
.shopify-synchronization .sy-help{margin-top:2px;font-size:12px;color:#5C656D}
.shopify-synchronization .auto-toggle{display:inline-flex;align-items:center;border:0;background:transparent;padding:2px 0;cursor:pointer}
.shopify-synchronization .auto-toggle-track{position:relative;width:32px;height:18px;border-radius:18px;background:#C3C7CB;transition:background .15s}
.shopify-synchronization .auto-toggle-track:after{content:"";position:absolute;top:2px;left:2px;width:14px;height:14px;border-radius:50%;background:#fff;box-shadow:0 1px 2px #0002;transition:transform .15s}
.shopify-synchronization .auto-toggle[aria-checked="true"] .auto-toggle-track{background:#47D6B6}
.shopify-synchronization .auto-toggle[aria-checked="true"] .auto-toggle-track:after{transform:translateX(14px)}
.shopify-synchronization .auto-toggle:disabled{opacity:.45;cursor:not-allowed}
.shopify-synchronization .auto-toggle:focus-visible,.shopify-synchronization .sync-tab:focus-visible{outline:2px solid #198d76;outline-offset:3px}
.shopify-synchronization .sy-state{display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-size:12px;color:#5C656D}
.shopify-synchronization .sy-divider{width:1px;height:16px;background:#E1E3E5}
.shopify-synchronization .sy-orders{display:inline-flex;align-items:center;gap:5px;color:#8A9198;font-size:11px;text-transform:uppercase;text-decoration:none}
.shopify-synchronization .sy-orders:hover{color:#14191D}
.shopify-synchronization .sync-badge{display:inline-block;padding:2px 10px;border-radius:12px;font-size:11px;white-space:nowrap;border:1px solid transparent}
.shopify-synchronization .sync-badge.ok{background:#E8F8EE;color:#3BAA6B;border-color:#CDEFD9}
.shopify-synchronization .sync-badge.pending{background:#FFF6D6;color:#E0A800;border-color:#FBE6A2}
/* table */
.shopify-synchronization .sy-table{margin:0}
.shopify-synchronization .sy-table thead th{background:#6F6F6F;color:#fff;font-size:12px;font-weight:600;text-transform:uppercase;padding:10px 8px;border:0;white-space:nowrap}
.shopify-synchronization .sy-table td{font-size:13px;padding:8px;vertical-align:middle;border-top:0;border-bottom:1px solid #ECEDEE}
.shopify-synchronization .sy-table tbody tr:hover{background:#FAFBFB}
.shopify-synchronization .sy-table .sy-sub{display:block;font-size:11px;color:#8A9198}
.shopify-synchronization .sy-table .green_button{padding:5px 12px!important;font-size:12px!important;text-transform:uppercase}
.shopify-synchronization .sy-table select.form-control{height:30px;padding:2px 8px;font-size:13px;border:1px solid #D6D8DA;border-radius:4px;box-shadow:none}
.shopify-synchronization .sy-table select.form-control:focus{border-color:#47D6B6}
/* page numbers: small boxes like the other pages */
.shopify-synchronization #pagination-container{border-top:0!important;padding:14px 0 0!important;margin-top:auto}
.shopify-synchronization #pagination-info{font-size:12px!important;color:#8A9198!important}
.shopify-synchronization #pagination-controls{gap:6px!important}
.shopify-synchronization #pagination-controls .gray_button,.shopify-synchronization #pagination-controls .green_button{min-width:28px!important;height:28px;padding:0 8px!important;display:inline-flex!important;align-items:center;justify-content:center;border-radius:4px!important;box-shadow:none!important;font-size:12px!important}
.shopify-synchronization #pagination-controls .gray_button{background:none!important;border:1px solid transparent!important;color:#8A9198!important}
.shopify-synchronization #pagination-controls .green_button{background:#F4F5F6!important;border:1px solid #D6D8DA!important;color:#14191D!important}
.shopify-synchronization #pagination-controls .gray_button:disabled{color:#D0D3D6!important}
@media(max-width:767px){.shopify-synchronization{margin:0}.shopify-synchronization .sync-tabs{gap:16px}}
</style>
<div class="shopify-synchronization">
<nav class="sync-tabs" aria-label="Synchronization sections">
    @foreach(['products'=>'Unmatched Products','inventory'=>'Pending Stock','sizes'=>'Size Matching'] as $key=>$label)
        <a class="sync-tab {{ $tab===$key?'is-active':'' }}" href="{{ route('shopify.synchronization',['tab'=>$key]) }}" @if($tab===$key) aria-current="page" @endif>
            {{ $label }}
            @if(isset($counts[$key]))<span class="tab-count">{{ $counts[$key] }}</span>@endif
        </a>
    @endforeach
</nav>

<div class="sy-card">
@if($error)<div class="alert alert-warning">{{ $error }}</div>@endif
@if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif

<div class="sync-overview">
    <div class="sy-auto">
        @can('manage orders')
            @can('manage stock adjustment')
                <form method="POST" action="{{ route('shopify.synchronization.automatic') }}" class="d-flex align-items-center" style="gap:8px">
                    @csrf
                    <input type="hidden" name="enabled" value="{{ $automatic?'0':'1' }}">
                    <label class="mb-0" for="automatic-switch">Automatic Synchronization</label>
                    <button id="automatic-switch" type="submit" role="switch" aria-label="Automatic Synchronization" aria-checked="{{ $automatic?'true':'false' }}" class="auto-toggle" @if(!$automatic && !$complete) disabled title="Complete synchronization before enabling" @endif>
                        <span class="auto-toggle-track" aria-hidden="true"></span>
                        <span class="visually-hidden sr-only">{{ $automatic?'ON':'OFF' }}</span>
                    </button>
                </form>
            @endcan
        @endcan
        @if($automatic && !$complete)<div class="sy-help">Automatic synchronization is processing or requires review. Check the Auto Sync logs.</div>@endif
    </div>
    <div class="sy-state">
        <span>Synchronization Status</span>
        <span class="sync-badge {{ $complete?'ok':'pending' }}">{{ $error?'Unable to verify':($complete?'Completed':'Incomplete') }}</span>
        @if(isset($counts['synced_orders']))
            <span class="sy-divider"></span>
            <a class="sy-orders" href="{{ route('shopify.orders') }}"><i class="fas fa-external-link-alt"></i> Auto-synced POS orders ({{ $counts['synced_orders'] }})</a>
        @endif
        @if(!$channelActive && !$error)<div class="small text-danger w-100 text-end">Sales channel 2 is unavailable.</div>@endif
    </div>
</div>

@if($rows)
    @if(!empty($counts['blocked_inventory']))<div class="alert alert-warning">{{ $counts['blocked_inventory'] }} inactive local stock destinations require review in <a href="{{ route('shopify.comparison',['different'=>1]) }}">Inventory Comparison</a>. These are excluded from active pending counts.</div>@endif
    @if($tab==='sizes')
        @include('pages.shopify.size-matching')
    @else
    <div class="table-responsive"><table class="table table-sm sy-table">
        <thead><tr><th style="width:32%">Product</th><th style="width:30%">Details</th><th>Status</th><th class="text-center" style="width:150px">Action</th></tr></thead>
        <tbody>
        @if($rows->isEmpty())
            <tr><td colspan="4" class="text-center text-muted p-3">No pending records.</td></tr>
        @else
            @foreach($rows as $row)
                <tr>
                    @if($tab==='products')
                        <td>{{ $row['title'] }}</td><td>{{ ucfirst(strtolower($row['status'])) }}</td><td><span class="sync-badge pending">Not matched</span></td><td class="text-center"><a class="green_button" href="{{ route('shopify.product',['id'=>basename($row['id'])]) }}">Match Product</a></td>
                    @else
                        <td>{{ $row['product']['title'] }}</td><td>{{ $row['title'] }} / {{ $row['location']['name'] }} / {{ $row['qty'] }} in stock @if(($row['local']??null)!==null)<span class="sy-sub">Encore: {{ $row['local'] }}</span>@endif</td><td><span class="sync-badge pending">{{ $row['issue'] }}</span></td><td class="text-center">@if($row['qty']<0)<span class="text-muted small">Correct in Shopify</span>@else<a class="green_button" href="{{ route('shopify.product',['id'=>basename($row['product']['id']),'location'=>$row['location']['id'],'variant'=>$row['id']]) }}">Sync Inventory</a>@endif</td>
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
</div>
@endsection
