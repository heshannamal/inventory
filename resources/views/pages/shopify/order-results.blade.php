@if(session('shopify_order_results'))
    <div class="mb-3">
        @foreach(session('shopify_order_results') as $result)
            <div class="small {{ $result['success'] ? 'text-success' : 'text-danger' }}">Shopify {{ basename($result['order']) }}: {{ $result['message'] }}</div>
        @endforeach
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif
