@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Activity History</span>@endsection
@section('back')<a href="{{ route('dashboard') }}" class="back-link"><i class="fas fa-arrow-left"></i> Home</a>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="sx-page">
<div class="sx-toolbar"><span class="sx-count">{{ $activity->total() }} Total Activities</span><a href="{{ route('shopify.activity') }}" class="sx-btn ms-auto ml-auto"><i class="fas fa-sync"></i> Refresh</a></div>
<div class="table-responsive"><table class="table table-sm sx-table"><thead><tr><th style="width:15%">Date</th><th style="width:16%">Activity</th><th>Description</th><th style="width:15%">Performed By</th><th style="width:16%">Details</th></tr></thead><tbody>
@forelse($activity as $row)
<tr><td>{{ \Carbon\Carbon::parse($row->created_at)->format('m/d/Y · h:i A') }}</td><td>{{ ucwords(str_replace('_',' ',$row->action)) }}</td><td>{{ $row->description }}</td><td>{{ $users[$row->user_id]??'Unknown' }}</td><td><details class="sx-details"><summary>View</summary><pre>{{ json_encode(json_decode($row->details??'{}'),JSON_PRETTY_PRINT) }}</pre></details></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted p-3">No synchronization activity yet.</td></tr>@endforelse
</tbody></table></div>{{ $activity->onEachSide(1)->links('includes.pagination') }}</div>
@endsection
