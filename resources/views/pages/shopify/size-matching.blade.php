<p class="small text-muted">Match each Shopify size to an Encore Inventory size once. These selections become defaults for all products; existing stock mappings are unchanged.</p>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('shopify.synchronization.sizes') }}">
    @csrf
    <div class="table-responsive"><table class="table table-sm">
        <thead><tr><th>Shopify Size</th><th>Encore Inventory Size</th><th>Status</th></tr></thead>
        <tbody>
        @if($rows->isEmpty())
            <tr><td colspan="3" class="text-center text-muted">No active Shopify size options found.</td></tr>
        @else
            @foreach($rows as $index=>$label)
                @php
                    $savedSize = $sizeMappings->get(\App\Services\ShopifySizeMappingService::normalize($label));
                @endphp
                <tr>
                    <td>{{ $label }}<input type="hidden" name="sizes[{{ $index }}][label]" value="{{ $label }}"></td>
                    <td><select class="form-control form-control-sm" name="sizes[{{ $index }}][size_id]" @cannot('manage stock adjustment') disabled @endcannot>
                        <option value="">Not matched</option>
                        @foreach($localSizes as $size)
                            <option value="{{ $size->id }}" @if(($savedSize->size_id??null)==$size->id) selected @endif>{{ $size->size_name }}</option>
                        @endforeach
                    </select></td>
                    <td><span class="sync-badge {{ $savedSize?'ok':'pending' }}">{{ $savedSize?'Matched':'Not matched' }}</span></td>
                </tr>
            @endforeach
        @endif
        </tbody>
    </table></div>
    @can('manage stock adjustment')
        @if($rows->isNotEmpty())<div class="d-flex justify-content-end"><button type="submit" class="green_button">Save Size Mappings</button></div>@endif
    @endcan
</form>
