<p class="small text-muted mb-2">Map each Shopify size to an Encore Inventory size. These selections will apply as defaults across all products. Existing stock mappings will remain unchanged.</p>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('shopify.synchronization.sizes') }}">
    @csrf
    <div class="table-responsive"><table class="table table-sm sy-table">
        <thead><tr><th style="width:32%">Shopify Size</th><th style="width:40%">Encore Inventory Size</th><th>Status</th></tr></thead>
        <tbody>
        @if($rows->isEmpty())
            <tr><td colspan="3" class="text-center text-muted p-3">No active Shopify size options found.</td></tr>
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
        @if($rows->isNotEmpty())<div class="d-flex justify-content-end mt-3"><button type="submit" class="green_button" style="padding:6px 14px!important;font-size:12px!important;text-transform:uppercase">Save Size Mappings</button></div>@endif
    @endcan
</form>
