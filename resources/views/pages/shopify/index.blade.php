@extends('layouts.app')
@section('topic')
    <span class="top_topic_text">Shopify</span>
@endsection
@section('back')
    <a href="{{ route('dashboard') }}" class="back-link"><i class="fas fa-arrow-left"></i> Home</a>
@endsection
@section('content')
<div class="container-fluid py-3">
    <div class="card shadow-sm p-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <div><h4 class="mb-1">Shopify</h4><small class="text-muted">Live store products, inventory and orders</small></div>
            <a class="btn btn-sm btn-outline-secondary" href="{{ request()->fullUrl() }}"><i class="fas fa-sync"></i> Refresh</a>
        </div>
        <nav class="nav nav-tabs mb-3">
            @foreach(['products'=>'Shopify Products','inventory'=>'Inventory','orders'=>'Customer Orders'] as $key=>$label)
                <a class="nav-link {{ $tab === $key ? 'active' : '' }}" href="{{ route('shopify.index',['tab'=>$key]) }}">{{ $label }}</a>
            @endforeach
        </nav>
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('shopify_error')) <div class="alert alert-danger">{{ session('shopify_error') }}</div> @endif
        @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        @if($error) <div class="alert alert-warning">{{ $error }}</div> @endif
        @if($detail)
            <a href="{{ route('shopify.index',['tab'=>$tab]) }}" class="btn btn-sm btn-outline-secondary mb-3">Back to list</a>
            <h5>{{ $record['title'] ?? $record['sku'] ?? $record['name'] ?? 'Details' }}</h5>
        @else
            <form method="GET" action="{{ route('shopify.index') }}" class="form-inline mb-3">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input class="form-control mr-2 mb-2" name="search" value="{{ $search }}" maxlength="200" placeholder="Search Shopify">
                <button class="btn btn-dark mb-2">Search</button>
            </form>
        @endif
        @if($listing)
        <div class="table-responsive">
            <table class="table table-hover align-middle">
            <thead class="thead-dark"><tr>
                @if($tab==='products' && !$detail)
                    <th>Product</th><th>Description</th><th>Price range</th><th>Status</th><th></th>
                @elseif($tab==='products')
                    <th>Variant</th><th>Options</th><th>SKU</th><th>Price</th><th>Stock</th>
                @elseif($tab==='inventory' && !$detail)
                    <th>Product / Variant</th><th>SKU</th><th>Total available</th><th>Tracking</th><th></th>
                @elseif($tab==='inventory')
                    <th>Location</th><th>Available</th><th>Update stock</th>
                @elseif(!$detail)
                    <th>Order</th><th>Date</th><th>Payment</th><th>Fulfillment</th><th>Total</th><th></th>
                @else
                    <th>Product</th><th>Variant</th><th>SKU</th><th>Quantity</th><th>Unit price</th>
                @endif
            </tr></thead>
            <tbody>
            @forelse($listing['nodes'] as $row)
                <tr>
                @if($tab==='products' && !$detail)
                    <td style="min-width:180px">@if(!empty($row['featuredImage']['url']))<img loading="lazy" src="{{ $row['featuredImage']['url'] }}" alt="" width="52" height="52" style="object-fit:cover;border-radius:6px" class="mr-2">@endif {{ $row['title'] }}</td>
                    <td style="min-width:240px"><details><summary>{{ \Illuminate\Support\Str::limit($row['description'],100) }}</summary><p>{{ $row['description'] }}</p></details></td>
                    <td>{{ $row['priceRangeV2']['minVariantPrice']['amount'] }} – {{ $row['priceRangeV2']['maxVariantPrice']['amount'] }} {{ $row['priceRangeV2']['minVariantPrice']['currencyCode'] }}</td>
                    <td>{{ $row['status'] }}</td><td><a class="btn btn-sm btn-outline-dark" href="{{ route('shopify.index',['tab'=>$tab,'detail'=>$row['id']]) }}">Variants</a></td>
                @elseif($tab==='products')
                    <td>{{ $row['title'] }}</td><td>@foreach($row['selectedOptions'] as $option)<div>{{ $option['name'] }}: {{ $option['value'] }}</div>@endforeach</td><td>{{ $row['sku'] }}</td><td>{{ $row['price'] }}</td><td>{{ $row['inventoryQuantity'] ?? '—' }}</td>
                @elseif($tab==='inventory' && !$detail)
                    <td>{{ $row['product']['title'] }} / {{ $row['title'] }}</td><td>{{ $row['sku'] }}</td><td>{{ $row['inventoryQuantity'] ?? '—' }}</td><td>{{ $row['inventoryItem']['tracked'] ? 'Tracked' : 'Not tracked' }}</td>
                    <td>@if($row['inventoryItem']['tracked'])<a class="btn btn-sm btn-outline-dark" href="{{ route('shopify.index',['tab'=>$tab,'detail'=>$row['inventoryItem']['id']]) }}">Locations / Edit</a>@endif</td>
                @elseif($tab==='inventory')
                    @php($quantity = $row['quantities'][0]['quantity'] ?? null)
                    <td>{{ $row['location']['name'] }}</td><td>{{ $quantity ?? '—' }}</td>
                    <td>
                    @if($quantity !== null && $record['tracked'])
                    <form method="POST" action="{{ route('shopify.inventory.update') }}" class="d-flex flex-wrap align-items-center" style="gap:6px" onsubmit="return confirm('Apply this stock change to Shopify?')">
                        @csrf
                        <input type="hidden" name="item" value="{{ $detail }}">
                        <input type="hidden" name="location" value="{{ $row['location']['id'] }}">
                        <input type="hidden" name="current" value="{{ $quantity }}">
                        <input type="hidden" name="key" value="{{ \Illuminate\Support\Str::uuid() }}">
                        <select name="operation" class="form-control form-control-sm" style="width:auto" aria-label="Stock operation"><option value="set">Set quantity</option><option value="increase">Increase</option><option value="decrease">Decrease</option></select>
                        <input name="amount" type="number" min="0" max="2147483647" required class="form-control form-control-sm" style="width:110px" aria-label="Quantity" placeholder="Quantity">
                        <button class="btn btn-sm btn-success">Update</button>
                    </form>
                    @endif
                    </td>
                @elseif(!$detail)
                    <td>{{ $row['name'] }}</td><td>{{ $row['createdAt'] }}</td><td>{{ $row['displayFinancialStatus'] }}</td><td>{{ $row['displayFulfillmentStatus'] }}</td><td>{{ $row['totalPriceSet']['shopMoney']['amount'] }} {{ $row['totalPriceSet']['shopMoney']['currencyCode'] }}</td>
                    <td><a class="btn btn-sm btn-outline-dark" href="{{ route('shopify.index',['tab'=>$tab,'detail'=>$row['id']]) }}">View order</a></td>
                @else
                    <td>{{ $row['title'] }}</td><td>{{ $row['variantTitle'] }}</td><td>{{ $row['sku'] }}</td><td>{{ $row['quantity'] }}</td><td>{{ $row['originalUnitPriceSet']['shopMoney']['amount'] }} {{ $row['originalUnitPriceSet']['shopMoney']['currencyCode'] }}</td>
                @endif
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No results found.</td></tr>
            @endforelse
            </tbody></table>
        </div>
        <div class="d-flex justify-content-between">
            @if($cursor)<a class="btn btn-outline-secondary btn-sm" href="{{ route('shopify.index',array_filter(['tab'=>$tab,'detail'=>$detail,'search'=>$search])) }}">First page</a>@else<span></span>@endif
            @if($listing['pageInfo']['hasNextPage'])<a class="btn btn-outline-dark btn-sm" href="{{ route('shopify.index',array_filter(['tab'=>$tab,'detail'=>$detail,'search'=>$search,'cursor'=>$listing['pageInfo']['endCursor']])) }}">Next page</a>@endif
        </div>
        @endif
    </div>
</div>
@endsection
