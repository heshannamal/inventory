@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Sync Queue</span>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
<div class="filter-bar"><span class="font_13_gray">{{ $jobs->total() }} Stock Movements</span><span class="sync-badge">{{ config('services.shopify.automatic_sync') ? 'Automatic processing enabled' : 'Automatic processing disabled' }}</span><a class="gray_button ml-auto" href="{{ route('shopify.queue') }}">Refresh</a></div>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Created</th><th>Mapping</th><th>Transaction</th><th>Adjustment</th><th>Status</th><th>Attempts</th><th>Details</th><th>Action</th></tr></thead><tbody>
@forelse($jobs as $job)
<tr><td>{{ $job->created_at->format('d M Y H:i') }}</td><td>{{ $job->stock_match_id }}</td><td>{{ $job->transaction_log_id }}</td><td>{{ $job->delta > 0 ? '+' : '' }}{{ $job->delta }}</td><td><span class="sync-badge {{ $job->status==='completed'?'ok':'pending' }}">{{ ucfirst($job->status) }}</span></td><td>{{ $job->attempts }}</td><td>{{ $job->last_error }}</td><td>@can('manage stock adjustment') @if(in_array($job->status,['retry','review']) && (!$job->first_attempt_at || $job->first_attempt_at->gt(now()->subHours(20))))<form method="POST" action="{{ route('shopify.queue.retry',$job->id) }}">@csrf<button class="gray_button">Retry</button></form>@endif @endcan</td></tr>
@empty<tr><td colspan="8" class="text-center text-muted">No outbound stock movements.</td></tr>@endforelse
</tbody></table></div>{{ $jobs->onEachSide(1)->links('includes.pagination') }}
</div>
@endsection
