@extends('layouts.app')

@section('topic')
    <span class="top_topic_text">Shopify Size / Color / Location Mapping</span>
@endsection

@section('content')
    @include('pages.shopify.theme')

    <div class="shopify-page">
        @if (session('shopify_error'))
            <div class="alert alert-danger">{{ session('shopify_error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @can('manage stock adjustment')
            @foreach ($mappingKinds as $kind => $label)
                <form method="POST" action="{{ route('shopify.options.save') }}" class="filter-bar">
                    @csrf
                    <input type="hidden" name="kind" value="{{ $kind }}">
                    <label class="font_13_gray mb-0" style="min-width:90px">{{ $label }}</label>

                    @if ($kind === 'location')
                        <select name="remote_value" required class="form-control filter" style="width:auto">
                            <option value="">Shopify location</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location['id'] }}">{{ $location['name'] }}</option>
                            @endforeach
                        </select>
                    @else
                        <input name="remote_value" class="form-control filter" style="width:auto" required maxlength="191" placeholder="Shopify {{ strtolower($label) }}">
                    @endif

                    <select name="local_id" required class="form-control filter" style="width:auto">
                        <option value="">Local {{ strtolower($label) }}</option>
                        @if ($kind === 'size')
                            @foreach ($sizes as $size)
                                <option value="{{ $size->id }}">{{ $size->size_name }}</option>
                            @endforeach
                        @elseif ($kind === 'color')
                            @foreach ($colors as $color)
                                <option value="{{ $color->id }}">{{ $color->pantone_code ?? $color->hex }}</option>
                            @endforeach
                        @else
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        @endif
                    </select>
                    <button type="submit" class="green_button">Save</button>
                </form>
            @endforeach
        @endcan

        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr><th>Mapping Type</th><th>Shopify Value</th><th>Local Value</th><th>Updated</th></tr>
                </thead>
                <tbody>
                    @if ($mappings->isEmpty())
                        <tr><td colspan="4" class="text-center text-muted">No reusable mappings yet.</td></tr>
                    @else
                        @foreach ($mappings as $mapping)
                            <tr>
                                <td>{{ ucfirst($mapping->kind) }}</td>
                                <td>{{ $mapping->remote_label }}</td>
                                <td>{{ $mapping->local_label ?? 'Unavailable' }}</td>
                                <td>{{ $mapping->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        {{ $mappings->onEachSide(1)->links('includes.pagination') }}
    </div>
@endsection
