@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Auto Sync Logs</span>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
@if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="filter-bar"><a class="gray_button" href="{{ route('shopify.synchronization') }}">Synchronization</a><a class="gray_button" href="{{ route('shopify.auto-sync') }}">Refresh</a></div>
@if($movements->isNotEmpty())
@can('manage orders')
@can('manage stock adjustment')
<form method="POST" action="{{ route('shopify.auto-sync.reconcile') }}" class="filter-bar">@csrf<label class="small"><input type="checkbox" name="verified" value="1" required> I verified each pending transaction in both systems and reconciled stock without duplicate adjustments.</label><button class="gray_button" type="submit">Close Reviewed Movements</button></form>
@endcan
@endcan
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Transaction</th><th>Quantity Change</th><th>Status</th><th>Error</th></tr></thead><tbody>
@foreach($movements as $movement)
<tr><td>{{ $movement->transaction_log_id }}</td><td>{{ $movement->delta }}</td><td>{{ $movement->status }}</td><td>{{ $movement->error }}</td></tr>
@endforeach
</tbody></table></div>
@endif
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date / Time</th><th>Action</th><th>Status</th><th>Message</th></tr></thead><tbody>
@if($logs->isEmpty())
<tr><td colspan="4" class="text-center text-muted">No automatic synchronization logs.</td></tr>
@else
@foreach($logs as $log)
<tr><td>{{ $log->created_at->format('d M Y H:i:s') }}</td><td>{{ ucwords(str_replace('_',' ',$log->action)) }}</td><td><span class="sync-badge {{ $log->status==='success'?'ok':'pending' }} {{ $log->status==='error'?'text-danger':'' }}">{{ ucfirst($log->status) }}</span></td><td>{{ $log->message }}</td></tr>
@endforeach
@endif
</tbody></table></div>
{{ $logs->onEachSide(1)->links('includes.pagination') }}
</div>
@endsection
