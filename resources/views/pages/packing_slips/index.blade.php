@extends('layouts.app')

@section('content')

    <style>
        .filter_text {
            font-size: 11px;
            color: gray;
        }

        .filter_card {
            padding: 3px 17px;
            border: 1px solid rgb(228, 228, 228);
            border-radius: 23px;
        }

        .main_filter_card {
            padding: 5px;
            border-radius: initial;
            border: unset;
        }

        .font_13_gray {
            color: #5C656D;
            font-size: 13px;
        }

        .gray_button {
            background-color: #EFF1F4;
            border: 1px solid #D6D8DA;
            padding: 4px 10px;
            box-shadow: 0px 3px 8px 0px #9CA7A729;
            /* border-radius: 5px; */
            color: #5C656D;
        }

        .green_button {
            background-color: #47D6B6;
            padding: 5px 10px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            /* border-radius: 5px; */
            color: #FFFFFF;
            border: unset;
            text-decoration: none;
            display: inline-block;
        }

        .green_button:hover {
            color: #FFFFFF;
            background-color: #3bbfa1;
        }

        .table_header_text {
            border: unset;
            background-color: rgba(50, 50, 50, 1) !important;
            color: white !important;
            font-size: 11px;
            font-weight: 400;
        }

        .table_body_text_2 {
            color: #14191D !important;
            font-size: 12px;
            font-weight: 300;
            border: unset !important;
            vertical-align: middle !important;
        }

        .table_body_text {
            border: unset !important;
            vertical-align: middle;
        }

        .form-control-sm {
            font-size: 12px;
            padding: 4px 8px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #5C656D;
            margin-bottom: 5px;
        }

        .select2-container--default .select2-selection--single {
            height: 31px;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 29px;
            padding-left: 8px;
            font-size: 12px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 29px;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-results__option {
            font-size: 12px;
            padding: 4px 8px;
        }
        .btn.btn-sm.btn-info.edit-slip-btn {
            padding: 2px 7px;
            font-size: 13px;
        }
        .modal-header {
            border-bottom: unset;
        }
        .modal-footer {
            border-top: unset !important;
         }
         .border_radius_unset {
            border-radius: unset !important;
        }
        #packingSlipModalBody table th {
            background-color: rgba(50, 50, 50, 1) !important;
            color: white !important;
        }
        .btn.btn-sm.btn-info.edit-slip-btn {
            color: #0dcaf0 !important;
            background-color: transparent;
            padding: 2px 6px;
            font-size: 12px;
        }
    </style>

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

    <div class="col-lg-12" style="">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="d-flex align-items-center justify-content-end"
                style="margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-md-auto col-sm-12">
                    @can('create packing slips')
                    <button type="button" class="green_button w-100" data-bs-toggle="modal"
                        data-bs-target="#addPackingSlipModal">
                        Add Packing Slip
                    </button>
                    @endcan
                </div>
            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="packing_slips_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <tr>
                            <th scope="col" class="table_header_text">ID</th>
                            <th scope="col" class="table_header_text">Order Number</th>
                            <th scope="col" class="table_header_text">Customer</th>
                            <th scope="col" class="table_header_text">Created At</th>
                            @if (Gate::check('edit packing slips') || Gate::check('delete packing slips'))
                            <th scope="col" class="table_header_text">Action</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody id="packing_slips_body">
                        @forelse ($packingSlips as $slip)
                            <tr style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2">{{ $slip->id }}</td>
                                <td scope="col" class="table_body_text_2">#{{ $slip->order->id }}</td>
                                <td scope="col" class="table_body_text_2">{{ $slip->order->userDetails->name ?? 'N/A' }}
                                </td>
                                <td scope="col" class="table_body_text_2">{{ $slip->created_at->format('Y-m-d H:i') }}</td>
                                @if (Gate::check('edit packing slips') || Gate::check('delete packing slips'))
                                <td scope="col" class="table_body_text_2">
                                    @can('edit packing slips')
                                    <button type="button" class="btn btn-sm btn-info edit-slip-btn"
                                        data-id="{{ $slip->id }}" title="View">
                                        <i class="fas fa-eye"></i>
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
                                <td colspan="6" class="text-center table_body_text_2">No packing slips found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('pages.packing_slips.create_modal')
    @include('pages.packing_slips.edit_modal')

    <!-- View Packing Slip Modal -->
    <div class="modal fade" id="viewPackingSlipModal" tabindex="-1" aria-labelledby="viewPackingSlipModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewPackingSlipModalLabel">View Packing Slip</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="packingSlipModalBody" style=" min-height: 400px; padding: 20px;">
                    <!-- Packing Slip HTML will be inserted here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="print-slip-btn">Print</button>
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

                // Add some print-specific styles
                var styles = '<style>body{margin:20px; font-family: Arial, sans-serif;} table{width:100%; border-collapse:collapse;} th,td{padding:8px; border-bottom:1px solid #eee; text-align:left;} .title{font-size:24px; font-weight:bold;} @media print {.no-print {display:none;}}</style>';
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
                        $('.se-pre-con').fadeIn('slow');
                    },
                    success: function (response) {
                        $('.se-pre-con').fadeOut('slow');
                        if (response.status === 'success') {
                            $('#packingSlipModalBody').html(response.html);
                            $('#viewPackingSlipModal').modal('show');
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function () {
                        $('.se-pre-con').fadeOut('slow');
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
        });
    </script>

@endsection
