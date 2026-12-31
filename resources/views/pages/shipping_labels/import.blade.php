@extends('layouts.app')

@section('back')
    <a href="{{ route('shipping_labels.index') }}" class="back-link text-uppercase fw-bold">
        <i class="fas fa-chevron-left"></i> Back to Shipping Labels
    </a>
@endsection

@section('topic')
    <div>
        <span class="top_topic_text">Import USPS Shipping History</span>
    </div>
@endsection

@section('content')

<style>
    /* ===== Import USPS labels  ===== */
    .ui-card { background: #fff; border-radius: 6px; padding: 16px; margin-bottom: 16px; }
    .ui-title { margin: 0 0 4px; font-size: 16px; font-weight: 600; color: #14191D; }
    .ui-subtitle { margin-bottom: 14px; font-size: 14px; color: #5C656D; }

    /* Upload box */
    .ui-drop { position: relative; max-width: 620px; padding: 30px 16px; border: 1px dashed #D6D8DA; border-radius: 6px; background: #F4F5F7; text-align: center; transition: border-color .2s; }
    .ui-drop:hover, .ui-drop.has-file { border-color: #47D6B6; }
    .ui-drop input[type="file"] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    .ui-drop-icon { font-size: 26px; color: #8A9198; }
    .ui-drop-text { margin: 6px 0 12px; font-size: 13px; color: #A0A6AB; }
    .ui-drop.has-file .ui-drop-text { color: #14191D; font-weight: 600; }
    .ui-btn { position: relative; z-index: 2; display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border: 0; border-radius: 4px; background: #47D6B6; color: #fff; font-size: 14px; font-weight: 600; text-transform: uppercase; box-shadow: 0 3px 10px #196F6F29; }
    .ui-btn:hover { background: #3cc3a5; }

    /* Preview table */
    .usps-import-table { min-width: 1200px; margin-bottom: 0; }
    .usps-import-table th { background: #6F6F6F !important; color: #fff !important; border: 0; padding: 12px 10px; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .usps-import-table td { border: 0; border-bottom: 1px solid #ECEDEE; padding: 10px; min-width: 120px; font-size: 14px; vertical-align: middle; }
    .usps-import-table .form-control { min-width: 120px; height: 36px; font-size: 14px; border-color: #D6D8DA; }
    .usps-import-table input[type="checkbox"] { width: 16px; height: 16px; accent-color: #47D6B6; }

    .usps-import-badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .usps-import-badge.success { background: #E8F8EE; color: #3BAA6B; }
    .usps-import-badge.warning { background: #FFF6D6; color: #B58900; }
    .usps-import-badge.danger { background: #FDECEC; color: #E5484D; }
    .usps-import-header-chip { padding: 3px 10px; border-radius: 20px; background: #F4F5F6; border: 1px solid #E1E3E5; color: #5C656D; font-size: 12px; }
    /* Desktop: mobile-only head hidden */
    .ui-mobile-head { display: none; }

    /* ===== MOBILE ONLY (up to 767px)  ===== */
    @media (max-width: 767.98px) {
        .ui-mobile-head { display: block; margin: 0 12px; padding: 12px 0 6px; }
        .ui-mobile-head .ui-back { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 600; color: #14191D; text-transform: uppercase; text-decoration: none; }
        .ui-mobile-head .ui-back i { font-size: 10px; }
        .ui-mobile-head .ui-mobile-title { margin-top: 10px; font-size: 16px; font-weight: 600; color: #14191D; }

        .ui-card { margin: 0 12px 12px; padding: 12px; border-radius: 8px; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
        /* first card: the help text sits above the upload box, like the design */
        .ui-card.ui-upload-card { padding: 0; background: transparent; box-shadow: none; }
        .ui-upload-card .ui-title { display: inline; font-size: 11px; color: #5C656D; }
        .ui-upload-card .ui-subtitle { display: inline; font-size: 11px; color: #5C656D; }
        .ui-upload-card > form { margin-top: 12px; padding: 12px; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
        .ui-upload-card .alert { margin: 10px 0 0; font-size: 12px; }
        .ui-drop { max-width: none; padding: 22px 12px; border-radius: 8px; }
        .ui-drop-icon { font-size: 22px; }
        .ui-drop-text { margin: 4px 0 10px; font-size: 12px; }
        .ui-btn { padding: 7px 12px; font-size: 12px; text-transform: none; }

        /* preview table scrolls sideways inside its card */
        .ui-card:not(.ui-upload-card) .ui-title { font-size: 15px; }
        .usps-import-table th { padding: 10px 8px; font-size: 11px; }
        .usps-import-table td { padding: 8px; font-size: 12px; }
        .usps-import-table .form-control { height: 32px; font-size: 12px; }
    }
</style>

{{-- Mobile only: back link + page title (the top bar hides them on phones) --}}
<div class="ui-mobile-head">
    <a href="{{ route('shipping_labels.index') }}" class="ui-back"><i class="fas fa-chevron-left"></i> Back to Shipping Labels</a>
    <div class="ui-mobile-title">Import USPS Shipping History</div>
</div>

<div class="ui-card ui-upload-card">
    <h3 class="ui-title">Upload XLSX, XLS, or CSV.</h3>
    <div class="ui-subtitle">The file is previewed first; nothing is saved until you click Save All Imported Labels.</div>

    @if (session('import_errors'))
        <div class="alert alert-danger">
            <strong>Import Errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach (session('import_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('usps.labels.import.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="ui-drop" id="usps_import_drop">
            {{-- the file input covers the whole box: click it or drop a file on it --}}
            <input type="file" name="xlsx_file" id="usps_import_file" accept=".xlsx,.xls,.csv,.txt" required
                aria-label="USPS Shipping History File">
            <div class="ui-drop-icon"><i class="fa-regular fa-file-excel"></i></div>
            <div class="ui-drop-text" id="usps_import_file_name">Choose file to upload</div>
            <button type="submit" class="ui-btn"><i class="fa fa-plus"></i> Upload &amp; Preview</button>
        </div>
        @error('xlsx_file')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </form>
</div>

@if (is_array($previewRows) && count($previewRows))
    <div class="ui-card">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <h4 class="ui-title">Review Imported Data</h4>
                <div class="ui-subtitle mb-0">
                    {{ count($previewRows) }} row(s) from <strong>{{ $sourceFileName }}</strong>. Edit any value and optionally attach a PDF label to each row.
                </div>
            </div>
            <div class="ui-subtitle mb-0">Uncheck a row to skip it.</div>
        </div>

        @if (!empty($detectedHeaders))
            <div class="mt-3 ui-subtitle mb-0">
                Detected columns:
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @foreach ($detectedHeaders as $header)
                        <span class="usps-import-header-chip">{{ $header }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('usps.labels.import.save') }}" enctype="multipart/form-data" id="usps-import-save-form">
            @csrf

            <div class="overflow-auto mt-3">
                <table class="table usps-import-table">
                    <thead>
                        <tr>
                            <th style="min-width: 55px; text-align: center;">Save</th>
                            <th>Source Row</th>
                            <th>Reference Number</th>
                            <th>Tracking Number</th>
                            <th>Service Type</th>
                            <th>Cost</th>
                            <th>Date</th>
                            <th>Order</th>
                            <th>Shipment</th>
                            <th>Existing PDF</th>
                            <th>Upload / Replace Label PDF</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($previewRows as $row)
                            @php $i = $row['index']; @endphp
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" name="rows[{{ $i }}][include]" value="1" {{ $row['order_exists'] ? 'checked' : '' }}>
                                </td>
                                <td>#{{ $row['source_row'] }}</td>
                                <td>
                                    <input type="text" class="form-control" name="rows[{{ $i }}][reference_number]" value="{{ $row['reference_number'] }}" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="rows[{{ $i }}][tracking_number]" value="{{ $row['tracking_number'] }}" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="rows[{{ $i }}][service_type]" value="{{ $row['service_type'] }}">
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="rows[{{ $i }}][cost]" value="{{ $row['cost'] }}" min="0" step="0.01">
                                </td>
                                <td>
                                    <input type="date" class="form-control" name="rows[{{ $i }}][date]" value="{{ $row['date'] }}">
                                </td>
                                <td>
                                    @if ($row['order_exists'])
                                        <span class="usps-import-badge success"><i class="fa fa-check me-1"></i> Found</span>
                                    @else
                                        <span class="usps-import-badge danger"><i class="fa fa-times me-1"></i> Not Found</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($row['shipment_exists'])
                                        <span class="usps-import-badge warning">Update #{{ $row['existing_shipment_id'] }}</span>
                                    @else
                                        <span class="usps-import-badge success">New</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($row['existing_label'])
                                        <span class="usps-import-badge success">Saved</span>
                                    @else
                                        <span class="text-muted">None</span>
                                    @endif
                                </td>
                                <td>
                                    <input type="file" name="label_files[{{ $i }}]" class="form-control" accept="application/pdf,.pdf">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="ui-btn">
                    <i class="fa fa-save"></i> Save All Imported Labels
                </button>
            </div>
        </form>
    </div>
@endif

<script>
    // Show the chosen file name inside the upload box
    $('#usps_import_file').on('change', function () {
        var name = this.files && this.files.length ? this.files[0].name : '';
        $('#usps_import_file_name').text(name || 'Choose file to upload');
        $('#usps_import_drop').toggleClass('has-file', !!name);
    });
</script>

@endsection
