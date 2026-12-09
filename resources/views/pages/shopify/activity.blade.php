@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Activity History</span>@endsection
@section('back')<a href="{{ route('dashboard') }}" class="back-link"><i class="fas fa-arrow-left"></i> Home</a>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
<div class="filter-bar"><span class="font_13_gray">{{ $activity->total() }} Total Activities</span><a href="{{ route('shopify.activity') }}" class="gray_button ml-auto"><i class="fas fa-sync"></i> Refresh</a></div>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th>Activity</th><th>Description</th><th>Performed by</th><th>Details</th></tr></thead><tbody>
@forelse($activity as $row)
<tr><td>{{ \Carbon\Carbon::parse($row->created_at)->format('m/d/Y H:i') }}</td><td><span class="sync-badge ok">{{ ucwords(str_replace('_',' ',$row->action)) }}</span></td><td>{{ $row->description }}</td><td>{{ $users[$row->user_id]??'Unknown' }}</td><td><details><summary>View</summary><pre style="white-space:pre-wrap;font-size:11px">{{ json_encode(json_decode($row->details??'{}'),JSON_PRETTY_PRINT) }}</pre></details></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted">No synchronization activity yet.</td></tr>@endforelse
</tbody></table></div><div class="d-flex justify-content-center mt-3">{{ $activity->onEachSide(1)->links('includes.pagination') }}</div></div>
@endsection