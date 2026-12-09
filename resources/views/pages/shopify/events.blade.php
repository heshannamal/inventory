@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Webhook Events</span>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
<div class="filter-bar"><span class="font_13_gray">{{ $events->total() }} Events</span><a class="gray_button ml-auto" href="{{ route('shopify.events') }}">Refresh</a></div>
<p class="font_13_gray">Events are captured securely for later processing. Paid POS orders can be imported manually from Shopify POS Orders. Automatic event processing is not enabled.</p>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Received</th><th>Topic</th><th>Order</th><th>Status</th></tr></thead><tbody>
@forelse($events as $event)
<tr><td>{{ $event->created_at->format('d M Y H:i:s') }}</td><td>{{ $event->topic }}</td><td>{{ $event->order_gid?basename($event->order_gid):'—' }}</td><td><span class="sync-badge pending">{{ ucwords(str_replace('_',' ',$event->status)) }}</span></td></tr>
@empty<tr><td colspan="4" class="text-center text-muted">No events received.</td></tr>@endforelse
</tbody></table></div>{{ $events->onEachSide(1)->links('includes.pagination') }}
</div>
@endsection
