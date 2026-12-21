@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Packing Slips</span>
    </div>
@endsection

@section('back')
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Home
    </a>
@endsection

@section('content')

    <style>
        /* ===== Packing Slips page  ===== */
        .ps-card { background: #fff; border-radius: 6px; padding: 12px 16px; min-height: calc(100vh - 120px); }
        .ps-count { font-size: 15px; color: #5C656D; }
        .ps-search { position: relative; width: 300px; max-width: 100%; }
        .ps-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
        .ps-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
        .ps-search input:focus { border-bottom-color: #47D6B6; }

        .ps-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-width: 110px; padding: 8px 14px; border: 0; border-radius: 4px; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #fff; white-space: nowrap; }
        .ps-btn-green { background: #47D6B6; box-shadow: 0 3px 10px #196F6F29; }
        .ps-btn-green:hover { background: #3cc3a5; }
        .ps-btn-gray { background: #B3B3B3; }
        .ps-btn-gray:hover { background: #a1a1a1; }

        /* Table */
        #packing_slips_table { min-width: 700px; margin: 0; }
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; }
        .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 10px !important; border: 0 !important; vertical-align: middle !important; }
        #packing_slips_body tr { border-bottom: 1px solid #ECEDEE; }
        .ps-eye { background: none; border: 0; padding: 2px 6px; color: #8A9198; font-size: 16px; }
        .ps-eye:hover { color: #47D6B6; }

        /* Popups on this page */
        .ps-modal .modal-content { border: 0; border-radius: 4px; padding: 0 18px 18px; }
        .ps-modal .modal-header { padding: 16px 0 12px; }
        .ps-modal .modal-title { font-size: 22px; font-weight: 600; color: #14191D; }
        .ps-modal .modal-body { padding: 16px 0 0; }

        /* Select2 (order dropdown in the create popup) */
        #addPackingSlipModal .select2-container { width: 100% !important; }
        #addPackingSlipModal .select2-selection--single { height: 36px; border-color: #D6D8DA; border-radius: 0; }
        #addPackingSlipModal .select2-selection__rendered { line-height: 34px !important; font-size: 14px; }
        #addPackingSlipModal .select2-selection__arrow { height: 34px !important; }
        #addPackingSlipModal .select2-results__option { font-size: 14px; }

        /* Friendly rows */
        .ps-order { color: #14191D; font-weight: 600; text-decoration: none; cursor: default; }
        #packing_slips_table { min-width: 0; }
    </style>

    <div class="ps-card">
        {{-- ===== Toolbar ===== --}}
        <div class="row g-2 align-items-center pb-3">
            <div class="col-6 col-lg-4">
                <span class="ps-count"><span id="ps_count">{{ $packingSlips->count() }}</span> Packing Slips</span>
            </div>
            <div class="col-12 col-lg-4 order-last order-lg-0 d-flex justify-content-center">
                <div class="ps-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="ps_search" placeholder="Order Search" autocomplete="off">
                </div>
            </div>
            <div class="col-6 col-lg-4 d-flex justify-content-end">
                @can('create packing slips')
                    <button type="button" class="ps-btn ps-btn-green" data-bs-toggle="modal" data-bs-target="#addPackingSlipModal">
                        <i class="fa fa-plus"></i> Add Packing Slip
                    </button>
                @endcan
            </div>
        </div>

        {{-- ===== Table ===== --}}
        <div class="overflow-auto">
            <table class="table" id="packing_slips_table">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text" style="width: 80px;">ID</th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Customer</th>
                        <th scope="col" class="table_header_text">Created Date</th>
                        @if (Gate::check('edit packing slips') || Gate::check('delete packing slips'))
                            <th scope="col" class="table_header_text text-center" style="width: 100px;">Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody id="packing_slips_body">
                    @forelse ($packingSlips as $slip)
                        <tr class="ps-row">
                            <td class="table_body_text_2">{{ $slip->id }}</td>
                            <td class="table_body_text_2 cell-nowrap"><span class="ps-order">#{{ sprintf('%04d', $slip->order->id) }}</span></td>
                            <td class="table_body_text_2">{{ $slip->order->userDetails->name ?? 'N/A' }}</td>
                            <td class="table_body_text_2 cell-nowrap">
                                {{ $slip->created_at->format('m/d/Y') }}
                                <span class="cell-sub ms-1">{{ $slip->created_at->format('h:i A') }}</span>
                            </td>
                            @if (Gate::check('edit packing slips') || Gate::check('delete packing slips'))
                                <td class="table_body_text_2 text-center">
                                    @can('edit packing slips')
                                        <button type="button" class="ps-eye edit-slip-btn" data-id="{{ $slip->id }}" title="View">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    @endcan
                                    {{-- <form action="{{ route('packing_slips.destroy', $slip->id) }}" method="POST"
                                        style="display:inline-block;" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger delete-btn" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form> --}}
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center table_body_text_2 p-4">No packing slips found.</td>
                        </tr>
                    @endforelse
                    <tr id="ps_no_match" style="display: none;">
                        <td colspan="5" class="text-center table_body_text_2 p-4">No packing slips match your search.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    @include('pages.packing_slips.create_modal')
    @include('pages.packing_slips.edit_modal')

    <!-- View Packing Slip Modal -->
    <div class="modal fade ps-modal" id="viewPackingSlipModal" tabindex="-1" aria-labelledby="viewPackingSlipModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: min(920px, 95vw);">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewPackingSlipModalLabel">View Packing Slip</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="packingSlipModalBody">
                    <!-- Packing Slip HTML will be inserted here -->
                </div>
                <div class="d-flex justify-content-end gap-2 pt-4">
                    <button type="button" class="ps-btn ps-btn-gray" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="ps-btn ps-btn-green" id="print-slip-btn">Print</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            // Function to print packing slip using jQuery logic
            $('#print-slip-btn').on('click', function() {
                var printContents = $('#packingSlipModalBody').html();

                // Open a new window for printing
                var printWindow = window.open('', '_blank', 'height=600,width=800');
                $(printWindow.document.body).html(printContents);

                // Add some print-specific styles (the slip brings its own styles too)
                var styles = '<style>body{margin:20px; font-family: Arial, sans-serif;} @media print {.no-print {display:none;}}</style>';
                $(printWindow.document.head).append('<title>Print Packing Slip</title>' + styles);

                // Wait for content to load then print
                setTimeout(function() {
                    printWindow.print();
                    printWindow.close();
                }, 500);
            });

            // Initialize Select2 in the create modal
            $('#addPackingSlipModal').on('shown.bs.modal', function () {
                $('.select2-create').select2({
                    width: '100%',
                    dropdownParent: $('#addPackingSlipModal'),
                    placeholder: 'Search for an order...'
                });
            });

            // View Slip Logic
            $('.edit-slip-btn').on('click', function () {
                var slipId = $(this).data('id');
                var showUrl = "{{ route('packing_slips.show', ':id') }}".replace(':id', slipId);

                $.ajax({
                    url: showUrl,
                    method: 'GET',
                    beforeSend: function () {
                        $('.main-loading').fadeIn('slow');
                    },
                    success: function (response) {
                        $('.main-loading').fadeOut('slow');
                        if (response.status === 'success') {
                            $('#packingSlipModalBody').html(response.html);
                            $('#viewPackingSlipModal').modal('show');
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function () {
                        $('.main-loading').fadeOut('slow');
                        Swal.fire('Error', 'Failed to fetch packing slip.', 'error');
                    }
                });
            });

            $('.delete-btn').on('click', function () {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#47D6B6',
                    cancelButtonColor: '#B3B3B3',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Search (filters the rows already on the page)
            var $psRows = $('#packing_slips_body tr.ps-row');
            $('#ps_search').on('input', function () {
                var term = $.trim($(this).val()).toLowerCase();
                var shown = 0;
                $psRows.each(function () {
                    var match = term === '' || $(this).text().replace(/\s+/g, ' ').toLowerCase().indexOf(term) !== -1;
                    $(this).toggle(match);
                    if (match) shown++;
                });
                $('#ps_count').text(shown);
                $('#ps_no_match').toggle($psRows.length > 0 && shown === 0);
            });
        });
    </script>

@endsection
