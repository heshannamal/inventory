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
    address {
        margin-bottom: 0;
    }
    /* compact address: street on one line, city/state small below */
    .cust-addr { max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .select2-container {
        font-size: 12px;
    }
    /* ---------- Toolbar: one row ---------- */
.customers-toolbar {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.customers-toolbar .filter_card {
    display: flex;
    align-items: center;
    gap: 6px;
    min-height: 34px;
    flex: 0 0 auto;
}

.customers-toolbar .filter_card > .filter_text:first-child {
    white-space: nowrap;
}

.customers-toolbar .filter_card > select {
    min-width: 90px;
    max-width: 160px;
    padding: 0;
    border: 0;
    outline: none;
    background: transparent;
    text-overflow: ellipsis;
}

/* Select2 use karanawanam */
.customers-toolbar .filter_card .select2-container {
    width: 140px !important;
}

/* ---------- Clear filters: icon only ---------- */
.clear-filters-icon {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgb(228, 228, 228);
    border-radius: 50%;
    background: #fff;
    color: #8a94a0;
    font-size: 12px;
    cursor: pointer;
    transition: color .2s ease, border-color .2s ease;
}

.clear-filters-icon:hover {
    color: #dc3545;
    border-color: #dc3545;
}

/* ---------- Search (ithuru space eka okkoma) ---------- */
.customers-toolbar__search {
    position: relative;
    flex: 1 1 220px;
    min-width: 200px;
}

/* ---------- Buttons ---------- */
.customers-toolbar__actions {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
    flex: 0 0 auto;
}

/* ---------- Total customers (table ekata udin, podi) ---------- */
.customers-count {
    padding: 0 13px 0;
    margin-top: 2px;
}

.customers-count .font_13_gray {
    font-size: 11px;
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    .customers-toolbar > .filter_card,
    .customers-toolbar__search,
    .customers-toolbar__actions {
        flex: 1 1 100%;
    }

    .customers-toolbar__actions {
        justify-content: space-between;
        margin-left: 0;
    }

    .customers-toolbar__actions > button {
        flex: 1 1 0;
    }

    .customers-toolbar .filter_card > select {
        flex: 1 1 0;
        max-width: none;
    }
}
    .modal-footer {
        justify-content: end !important;
    }
</style>

    @section('topic')
        <div>
            <span class="top_topic_text">Customers</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('dashboard') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Home
        </a>
    @endsection

    {{-- <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="margin: unset">
                <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Inventory Type |</span>
                        <select class="filter_text col-sm-7 p-0" name="inventory_type_id" id="inventory_type_id">
                            <option class="filter_text" value="" {{ request('inventory_type_id') === null || request('inventory_type_id') === '' ? 'selected' : '' }}>All</option>
                            @foreach ($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}" {{ request('inventory_type_id') == $inventoryType->id ? 'selected' : '' }}>{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Country |</span>
                        <select class="filter_text col-sm-7 p-0" name="country" id="country">
                            <option class="filter_text" value="" {{ request('country') === null || request('country') === '' ? 'selected' : '' }}>All</option>
                            @foreach ($countries as $country)
                                <option class="filter_text" value="{{ $country->id }}" {{ request('country') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-auto ml-auto padding_5px_lr" id="clear_filters_container" style="display: {{ (request('inventory_type_id') !== null && request('inventory_type_id') !== '' || request('country') !== null && request('country') !== '' || request('search_input') !== null && request('search_input') !== '') ? 'block' : 'none' }};">
                    <div class="filter_card" style="display: flex; align-items: center; gap: 6px;">
                        <span id="clear_filters_btn" class="text-muted filter_text" style="cursor: pointer; font-size: 11px;"><i class="fa fa-times"></i> Clear Filters</span>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;">

            <!-- Toolbar: filters + clear + search + buttons (one row) -->
            <div class="customers-toolbar">

                @if ($canSelectInventoryType)
                    <div class="filter_card">
                        <span class="filter_text">Inventory Type |</span>
                        <select class="filter_text" name="inventory_type_id" id="inventory_type_id">
                            <option class="filter_text" value="" {{ request('inventory_type_id') === null || request('inventory_type_id') === '' ? 'selected' : '' }}>{{ $canManageAllInventory ? 'All' : 'All My Inventories' }}</option>
                            @foreach ($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}" {{ request('inventory_type_id') == $inventoryType->id ? 'selected' : '' }}>{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="filter_card">
                    <span class="filter_text">Country |</span>
                    <select class="filter_text" name="country" id="country">
                        <option class="filter_text" value="" {{ request('country') === null || request('country') === '' ? 'selected' : '' }}>All</option>
                        @foreach ($countries as $country)
                            <option class="filter_text" value="{{ $country->id }}" {{ request('country') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="clear_filters_container" style="display: {{ (request('inventory_type_id') !== null && request('inventory_type_id') !== '' || request('country') !== null && request('country') !== '' || request('search_input') !== null && request('search_input') !== '') ? 'block' : 'none' }};">
                    <span id="clear_filters_btn" class="clear-filters-icon" title="Clear Filters" aria-label="Clear Filters">
                        <i class="fa fa-times"></i>
                    </span>
                </div>

                <div class="search-container customers-toolbar__search">
                    <i class="fa fa-search"
                        style="font-size: 19px; color: #B3B3B3; position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                    </i>
                    <input type="text" id="search_input" name="search_input" class="form-control" placeholder="Search Customer..."
                        value="{{ request('search_input') }}"
                        style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                </div>

                <div class="customers-toolbar__actions">
                    <button type="button" class="gray_button export_btn">Export</button>
                    @can('create customers')
                        <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                            Add Customer
                        </button>
                    @endcan
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 10px;">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="display: flex; align-items: center; margin: unset; padding-bottom: 5px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-md-4 d-flex d-block d-md-none mb-3" style="padding: unset;">
                    <div class="justify-content-between row w-100" style="margin: unset;">
                        <div class="col-auto">
                            <button type="button" class="gray_button export_btn">Export</button>
                        </div>
                        @can('create customers')
                        <div class="col-auto">
                            <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                                Add Customer
                            </button>
                        </div>
                        @endcan
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 d-none d-md-block">
                    <span class="font_13_gray">{{ $usHelper->getAllCustomerCount() }} Total Customers</span>
                </div>
                {{-- <div class="col-md-4 col-sm-12 d-flex align-items-center">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" id="search_input" name="search_input" class="form-control" placeholder="Search Customer..."
                            value="{{ request('search_input') }}"
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div> --}}
                <div class="col-md-4 col-sm-12 d-block d-md-none mt-2">
                    <span class="font_13_gray">{{ $usHelper->getAllCustomerCount() }} Total Customers</span>
                </div>
                {{-- <div class="col-md-4 d-flex d-none d-md-block" style="padding: unset;">
                    <div class="justify-content-end row w-100" style="margin: unset;">
                        <div class="col-auto">
                            <button type="button" class="gray_button export_btn">Export</button>
                        </div>
                        @can('create customers')
                        <div class="col-auto">
                            <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                                Add Customer
                            </button>
                        </div>
                        @endcan
                    </div>
                </div> --}}

            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text">Customer Email</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text">Orders</th>
                        <th scope="col" class="table_header_text" style="text-align: right;"> Amount Spend</th>
                        <th scope="col" class="table_header_text">First Name</th>
                        <th scope="col" class="table_header_text">Last Name</th>
                        <th scope="col" class="table_header_text">Delivery Address</th>
                        <th scope="col" class="table_header_text">Country</th>
                        @can('delete customers')
                        <th scope="col" class="table_header_text"></th>
                        @endcan
                    </thead>

                    <tbody id="pending_orders">
                        @foreach ($customers as $customer)
                            <tr style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2">
                                    @can('edit customers')
                                        <a href="javascript:void(0)" class="text-decoration-none edit-customer" data-id="{{ $customer->id }}">{{ $customer->email }}</a>
                                    @else
                                        {{ $customer->email }}
                                    @endcan
                                </td>
                                <td scope="col" class="table_body_text_2">{{ $customer->inventoryTypeDetail->name ?? '' }}</td>
                                <td scope="col" class="table_body_text_2">{{ $customer->orderSummation['orders_count'] }} order</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${{ number_format($customer->orderSummation['orders_amount'], 2) }}</td>
                                <td scope="col" class="table_body_text_2">{{ $customer->customerDetail->first_name ?? '' }}</td>
                                <td scope="col" class="table_body_text_2">{{ $customer->customerDetail->last_name ?? '' }}</td>
                                <td scope="col" class="table_body_text_2">
                                    <address class="cust-addr" title="{{ $customer->customerDetail->address ?? '' }}, {{ $customer->customerDetail->street ?? '' }}">{{ $customer->customerDetail->address ?? '' }}, {{ $customer->customerDetail->street ?? '' }}</address>
                                    <div class="cell-sub">{{ $customer->customerDetail->city ?? '' }}{{ !empty($customer->customerDetail->state) ? ', '.$customer->customerDetail->state : '' }}</div>
                                </td>
                                <td scope="col" class="table_body_text_2">{{ $customer->customerDetail->country ?? '' }}</td>
                                @can('delete customers')
                                <td scope="col" class="table_body_text_2">
                                    <button class="btn btn-sm text-danger delete-customer" data-id="{{ $customer->id }}" title="Delete Customer" >
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    @include('pages.customers.create')
    @include('pages.customers.edit')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
    $(document).ready(function() {
        // Trigger filters
        function filterCustomers() {
            var queryParams = new URLSearchParams(window.location.search);
            queryParams.set('inventory_type_id', $('#inventory_type_id').val() || '');
            queryParams.set('country', $('#country').val() || '');
            queryParams.set('search_input', $('#search_input').val() || '');
            queryParams.set('page', 1); // Reset to page 1 on new filter/search
            window.location.href = window.location.pathname + '?' + queryParams.toString();
        }

        function toggleClearFilters() {
            var hasFilter = $('#inventory_type_id').val() ||
                            $('#country').val() ||
                            $('#search_input').val();
            if (hasFilter) {
                $('#clear_filters_container').show();
            } else {
                $('#clear_filters_container').hide();
            }
        }

        $('#inventory_type_id, #country').on('change', function () {
            toggleClearFilters();
            filterCustomers();
        });

        var searchTimer;
        $('#search_input').on('keyup input', function () {
            toggleClearFilters();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                filterCustomers();
            }, 500);
        });

        $('#search_input').on('keypress', function (e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                clearTimeout(searchTimer);
                filterCustomers();
            }
        });

        $('#clear_filters_btn').on('click', function () {
            $('#inventory_type_id').val('');
            $('#country').val('');
            $('#search_input').val('');
            toggleClearFilters();
            filterCustomers();
        });

        $('.export_btn').on('click', function () {
            var queryParams = new URLSearchParams();
            queryParams.set('inventory_type_id', $('#inventory_type_id').val() || '');
            queryParams.set('country', $('#country').val() || '');
            queryParams.set('search_input', $('#search_input').val() || '');

            var exportUrl = "{{ route('customers.export') }}";
            window.location.href = exportUrl + '?' + queryParams.toString();
        });

        // Auto-open edit modal if edit_user_id query param is present
        var urlParams = new URLSearchParams(window.location.search);
        var editUserId = urlParams.get('edit_user_id');
        if (editUserId) {
            var editUrl = "{{ route('customers.edit', ':id') }}".replace(':id', editUserId);
            $.ajax({
                url: editUrl,
                type: 'GET',
                success: function(response) {
                    var customer = response.customer;
                    var detail = response.customerDetail;

                    $('#editCustomerForm').attr('action', "{{ route('customers.update', ':id') }}".replace(':id', editUserId));

                    $('#edit_inventory_id').val(customer.inventory_id);
                    $('#edit_first_name').val(detail ? detail.first_name : '');
                    $('#edit_last_name').val(detail ? detail.last_name : '');
                    $('#edit_customer_email').val(customer.email);
                    $('#edit_phone_number').val(detail ? detail.phone_number : '');
                    $('#edit_address').val(detail ? detail.address : '');
                    $('#edit_street').val(detail ? detail.street : '');
                    $('#edit_city').val(detail ? detail.city : '');
                    $('#edit_state').val(detail ? detail.state : '');
                    $('#edit_postal_code').val(detail ? detail.postal_code : '');

                    if (detail && detail.country_id) {
                        $('#edit_country_id').val(detail.country_id).trigger('change');
                    } else {
                        $('#edit_country_id').val('').trigger('change');
                    }

                    $('#editCustomerModal').modal('show');
                }
            });
        }

        $('.edit-customer').on('click', function() {
            var customerId = $(this).data('id');
            var url = "{{ route('customers.edit', ':id') }}";
            url = url.replace(':id', customerId);

            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    var customer = response.customer;
                    var detail = response.customerDetail;

                    $('#editCustomerForm').attr('action', "{{ route('customers.update', ':id') }}".replace(':id', customerId));

                    $('#edit_inventory_id').val(customer.inventory_id);
                    $('#edit_first_name').val(detail ? detail.first_name : '');
                    $('#edit_last_name').val(detail ? detail.last_name : '');
                    $('#edit_customer_email').val(customer.email);
                    $('#edit_phone_number').val(detail ? detail.phone_number : '');
                    $('#edit_address').val(detail ? detail.address : '');
                    $('#edit_street').val(detail ? detail.street : '');
                    $('#edit_city').val(detail ? detail.city : '');
                    $('#edit_state').val(detail ? detail.state : '');
                    $('#edit_postal_code').val(detail ? detail.postal_code : '');

                    if (detail && detail.country_id) {
                        $('#edit_country_id').val(detail.country_id).trigger('change');
                    } else {
                        $('#edit_country_id').val('').trigger('change');
                    }

                    $('#editCustomerModal').modal('show');
                }
            });
        });

        // Fix error placement for Select2 fields
        $("#addCustomerForm").validate().settings.errorPlacement = function(error, element) {
            if (element.hasClass("select2-hidden-accessible")) {
                error.insertAfter(element.next('.select2'));
            } else {
                error.insertAfter(element);
            }
        };

        $("#editCustomerForm").validate().settings.errorPlacement = function(error, element) {
            if (element.hasClass("select2-hidden-accessible")) {
                error.insertAfter(element.next('.select2'));
            } else {
                error.insertAfter(element);
            }
        };

        $('.delete-customer').on('click', function() {
            var customerId = $(this).data('id');
            var row = $(this).closest('tr');
            var url = "{{ route('customers.delete', ':id') }}";
            url = url.replace(':id', customerId);

            Swal.fire({
                title: 'Are you sure?',
                text: 'Once you confirm this, it cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#47D6B6',
                cancelButtonColor: '#B3B3B3',
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        beforeSend: function() {
                            $(".main-loading").fadeIn();
                        },
                        success: function(response) {
                            $(".main-loading").fadeOut();
                            row.remove();
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.icon,
                                showCancelButton: false,
                                confirmButtonColor: '#47D6B6',
                                confirmButtonText: 'Ok',
                                // cancelButtonColor: '#B3B3B3',
                                // cancelButtonText: 'Cancel'
                            });
                        }
                    });
                }
            });
        });
    });
</script>

{!! JsValidator::formRequest('App\Http\Requests\CustomerCreateRequest', '#addCustomerForm') !!}
{!! JsValidator::formRequest('App\Http\Requests\CustomerUpdateRequest', '#editCustomerForm') !!}
@endsection
