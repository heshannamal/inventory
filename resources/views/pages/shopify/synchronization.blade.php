@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Synchronization</span>@endsection
@section('back')<a href="{{ route('shopify.inventory') }}" class="back-link"><i class="fas fa-arrow-left"></i> Inventory</a>@endsection
@section('content')
@include('pages.shopify.theme')
<div class="shopify-page">
    @if(session('shopify_error'))<div class="alert alert-danger">{{ session('shopify_error') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="filter-bar">
        <span class="font_13_gray">{{ $rows->total() }} Stock Mappings</span>
        <a href="{{ route('shopify.inventory') }}" class="gray_button ml-auto">Initial Stock Sync</a>
    </div>
    <p class="font_13_gray">Automatic processing is {{ config('services.shopify.automatic_sync') ? 'enabled' : 'disabled' }} globally. Request POS import activation first. Enable outbound movements only after a controlled cutover with both quantities equal and all pending sales accounted for. Pausing stops processing but retains queued changes.</p>
    <form method="POST" action="{{ route('shopify.activation') }}">
        @csrf
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th><input type="checkbox" id="select-sync-mappings" aria-label="Select mappings"></th><th>Local Product</th><th>Variant / Location</th><th>Initial Qty</th><th>Local Qty</th><th>Initial Sync At</th><th>Status</th><th>Outbound</th></tr></thead>
                <tbody>
                @forelse($rows as $row)
                    @php
                        $match = $matches->get($row->product_match_id);
                        $product = $products->get($match->sub_product_id ?? null);
                        $label = $row->paused_at ? 'Paused' : ($row->sync_requested_at ? 'Activation pending' : ($row->initialized_at ? 'Initialized' : 'Verify baseline'));
                    @endphp
                    <tr>
                        <td>@can('manage stock adjustment')<input type="checkbox" name="ids[]" value="{{ $row->id }}" class="sync-mapping-choice" @unless($row->initialized_at) disabled @endunless>@endcan</td>
                        <td>{{ $product->product_name ?? 'Unavailable' }}</td>
                        <td>{{ basename($row->variant_gid) }} / {{ basename($row->location_gid) }}</td>
                        <td>{{ $row->initial_quantity ?? '—' }}</td>
                        <td>{{ $quantities[$row->id] ?? '—' }}</td>
                        <td>{{ $row->initialized_at?->format('d M Y H:i') ?? '—' }}</td>
                        <td><span class="sync-badge {{ $label === 'Initialized' ? 'ok' : 'pending' }}">{{ $label }}</span></td><td>{{ $row->outbound_enabled_at ? ($row->paused_at ? 'Paused' : 'Enabled') : 'Not enabled' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">No stock mappings yet. Match products and initialize inventory first.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @can('manage stock adjustment')
        <div class="d-flex justify-content-end" style="gap:8px">
            <button name="action" value="pause" class="gray_button" type="submit">Pause Selected</button>
            <button name="action" value="request" class="green_button" type="submit" onclick="return confirm('Request automatic synchronization for these verified mappings? ')">Request Activation</button>
            <label class="small mb-0"><input type="checkbox" name="verified" value="1"> Verified cutover; no pending sales or stock movements</label>
            <button formaction="{{ route('shopify.outbound') }}" class="green_button" type="submit">Enable Outbound</button>
        </div>
        @endcan
    </form>
    {{ $rows->onEachSide(1)->links('includes.pagination') }}
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('select-sync-mappings').addEventListener('change', function () {
        document.querySelectorAll('.sync-mapping-choice:not(:disabled)').forEach(input => input.checked = this.checked);
    });
});
</script>
@endsection
