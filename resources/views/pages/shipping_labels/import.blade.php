@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Import USPS Shipping History</span>
    </div>
@endsection

@section('content')

<style>
    .usps-import-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
        padding: 20px;
        margin-bottom: 20px;
    }

    .usps-import-title {
        margin: 0 0 6px;
        font-size: 18px;
        font-weight: 700;
        color: #333F48;
    }

    .usps-import-subtitle {
        color: #717070;
        font-size: 12px;
        margin-bottom: 16px;
    }

    .usps-import-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .usps-import-table {
        min-width: 1200px;
        margin-bottom: 0;
    }

    .usps-import-table th {
        background: #333F48;
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        vertical-align: middle !important;
    }

    .usps-import-table td {
        vertical-align: middle !important;
        min-width: 120px;
        font-size: 12px;
    }

    .usps-import-table .form-control {
        min-width: 120px;
        font-size: 12px;
        height: 34px;
    }

    .usps-import-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 14px;
        padding: 4px 8px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .usps-import-badge.success {
        background: #e9fbf5;
        color: #117a65;
    }

    .usps-import-badge.warning {
        background: #fff7d6;
        color: #8a5a00;
    }

    .usps-import-badge.danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .usps-import-header-list {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    .usps-import-header-chip {
        background: #f3f4f6;
        color: #333F48;
        border-radius: 12px;
        padding: 4px 8px;
        font-size: 10px;
    }
</style>

<div class="col-lg-12" style="padding-top: 15px; padding-bottom: 40px;">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('shipping_labels.index') }}" class="btn btn-sm btn-secondary">
            <i class="fa fa-arrow-left me-1"></i> Back to Shipping Labels
        </a>
    </div>

    <div class="usps-import-card">
        <h3 class="usps-import-title">Import USPS Shipping History</h3>
        <div class="usps-import-subtitle">
            Upload XLSX, XLS, or CSV. The file is previewed first; nothing is saved until you click Save All Imported Labels.
        </div>

        @if(session('import_errors'))
            <div class="alert alert-danger">
                <strong>Import Errors:</strong>
                <ul class="mb-0 mt-1">
                    @foreach(session('import_errors') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('usps.labels.import.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row align-items-end g-2">
                <div class="col-md-9">
                    <label class="form-label" style="font-size: 12px; font-weight: 600;">USPS Shipping History File</label>
                    <input type="file" name="xlsx_file" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
                    @error('xlsx_file')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa fa-search me-1"></i> Upload &amp; Preview
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if(is_array($previewRows) && count($previewRows))
        <div class="usps-import-card">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h4 class="usps-import-title" style="font-size: 16px;">Review Imported Data</h4>
                    <div class="usps-import-subtitle mb-0">
                        {{ count($previewRows) }} row(s) from <strong>{{ $sourceFileName }}</strong>. Edit any value and optionally attach a PDF label to each row.
                    </div>
                </div>
                <div style="font-size: 11px; color: #717070;">Uncheck a row to skip it.</div>
            </div>

            @if(!empty($detectedHeaders))
                <div class="mt-3" style="font-size: 11px; color: #717070;">
                    Detected columns:
                    <div class="usps-import-header-list">
                        @foreach($detectedHeaders as $header)
                            <span class="usps-import-header-chip">{{ $header }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('usps.labels.import.save') }}" enctype="multipart/form-data" id="usps-import-save-form">
                @csrf

                <div class="usps-import-table-wrap mt-3">
                    <table class="table table-bordered usps-import-table">
                        <thead>
                            <tr>
                                <th style="min-width:55px;text-align:center;">Save</th>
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
                            @foreach($previewRows as $row)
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
                                        @if($row['order_exists'])
                                            <span class="usps-import-badge success"><i class="fa fa-check me-1"></i> Found</span>
                                        @else
                                            <span class="usps-import-badge danger"><i class="fa fa-times me-1"></i> Not Found</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['shipment_exists'])
                                            <span class="usps-import-badge warning">Update #{{ $row['existing_shipment_id'] }}</span>
                                        @else
                                            <span class="usps-import-badge success">New</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['existing_label'])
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
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Save All Imported Labels
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>

@endsection
