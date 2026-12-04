@extends('layouts.pos.app')

@section('posContent')

<style>
    .draft_orders_main_div {
        padding: 15px;
        background-color: white;
        margin-top: 20px;
        border-radius: 5px;
    }
    .draft_order_topic {
        font-size: 25px;
        font-weight: 600;
    }
    /* Remove borders */
    .table.no-border,
    .table.no-border th,
    .table.no-border td {
        border: none !important;
    }

    .custom-table tbody tr:nth-child(odd) {
        background-color: #f5f5f5;
    }

    .custom-table tbody tr:nth-child(even) {
        background-color: #ffffff;
    }
    .custom-table tbody tr td{
        background-color: transparent;
    }

    /* Optional: hover effect */
    .table.no-border tbody tr:hover {
        background-color: #eaeaea;
    }
    .table_head tr th {
        background-color: black;
        color: white;
        font-weight: 100;
        font-size: 13px;
    }
    .t_body tr td {
        font-weight: 100;
        font-size: 14px;
    }
    .text_center {
        text-align: center;
    }
    .text_right {
        text-align: right;
        padding-right: 15px;
    }
    .search_section_hide {
        display: none;
    }
    .add_button {
        background-color: gray;
        color: white;
    }
    .add_button:hover {
        background-color: rgb(176, 176, 176);
    }
    .modal-content {
        border-radius: 10px;
        color: white;
        background-color: #2B2B2B;
    }

    .modal-body label {
        font-size: 13px;
        font-weight: 500;
    }
    .close_btn {
        font-size: 10px;
        color: white;
        background-color: red;
        border-radius: 50%;
    }
    .add_customer {
        padding: 15px;
        border-top: 0.1px solid;
        margin: unset;
        border-bottom: 0.1px solid;
    }
    .input_style {
        background-color: #D9D9D999;
        border: unset;
    }
    .register_btn {
        width: 100%;
        background-color: #BA0009;
        border: unset;
    }
    .register_btn:hover {
        background-color: #910007;
    }
    .phone_input {
    width: 100%;
    padding-left: 52px !important; /* space for flag + code */
    border-radius: 6px;
    height: 42px;
    font-size: 14px;
    border: 1px solid #ccc;
    transition: 0.2s ease;
}

.phone_input:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 2px rgba(74,144,226,0.15);
}

/* intl-tel-input container fix */
.iti {
    width: 100%;
}

.iti__flag-container {
    padding-left: 8px;
}

.iti__selected-flag {
    background: transparent !important;
    border-right: 1px solid #ddd;
    padding-right: 8px;
}

/* dropdown */
.iti__country-list {
    border-radius: 8px;
    font-size: 13px;
}
.iti__country-name {
    color: gray;
}
#mobile {
    padding-left: 90px !important;
}
.main-content {
    width: calc(100% - 100px);
}
</style>

<div class="row" style="margin: unset;">
    <div class="col-lg-12 padding_unset">
        <div class="top_nav_bar">
            @include('layouts.pos.navbar.topbar')
        </div>


        <div class="draft_orders_main_div">
            <div style="padding-bottom: 15px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">

                <!-- LEFT -->
                <span class="draft_order_topic">CUSTOMERS</span>

                <!-- RIGHT -->
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">

                    <!-- 🔍 Search by ID -->
                    <input type="text" id="searchId"
                        placeholder="Search ID"
                        style="padding:6px 10px; border-radius:5px; border:1px solid #ccc; font-size:13px; width:120px;">

                    <!-- 🔍 Search by Name -->
                    <input type="text" id="searchName"
                        placeholder="Search Name"
                        style="padding:6px 10px; border-radius:5px; border:1px solid #ccc; font-size:13px; width:160px;">

                    <!-- 🔍 Search by Mobile -->
                    {{-- <input type="text" id="searchMobile"
                        placeholder="Search Mobile"
                        style="padding:6px 10px; border-radius:5px; border:1px solid #ccc; font-size:13px; width:140px;"> --}}

                    <!-- 🎯 Filter Button -->
                    {{-- <button class="btn btn-sm btn-dark" id="filterBtn">
                        <i class="fa fa-filter"></i>
                    </button> --}}

                    <!-- ➕ Add Button -->
                    <button class="btn btn-sm add_button" id="addCustomerBtn">
                        <i class="fa fa-plus"></i> Add
                    </button>

                </div>

            </div>

            <div>
                <table class="table no-border custom-table">
                    <thead class="table_head">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Mobile Number</th>
                            <th>Email</th>
                            <th>Reg. Date</th>
                            <th>Last date</th>
                            <th class="text_right"></th>
                        </tr>
                    </thead>

                    <tbody class="t_body">
                        @foreach($users as $user)
                            <tr>

                                <td>
                                    <a href="#" style="text-decoration:none; color: black;" class="editCustomer" data-id="{{ $user->id }}">
                                        #00{{ $user->id }}
                                    </a>
                                </td>

                                <td>
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->mobile }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ $user->created_at->format('m/d/Y') }}
                                </td>

                                <td>

                                </td>

                                <!-- Delete -->
                                <td class="text_right">
                                    <i class="fa-solid fa-pen editCustomer"
                                        data-id="{{ $user->id }}"
                                        style="padding: 0px 10px; cursor:pointer;"></i>
                                    <i class="fa-solid fa-trash text-danger"></i>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

        {{-- <div class="rightbar_wrapper " style="padding-right: unset;  height: 100vh;" id="rightBarWrapper">
            @include('layouts.pos.navbar.rightbar')
        </div> --}}

    </div>
</div>

<div class="modal fade" id="customerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <input type="hidden" id="customer_id">

            <!-- Header (only close button right side) -->
            <div class="modal-header border-0">
                <button type="button" class="btn-close ms-auto close_btn" data-bs-dismiss="modal"></button>
            </div>

            <!-- Title centered -->
            <div style="text-align:center; padding: 15px;">
                <h5 style="font-weight:600;" class="add_customer">Customer Registration</h5>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id="customerForm">

                    <!-- First + Last Name same row -->
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label>First Name</label>
                            <input type="text" class="form-control input_style" id="first_name" required>
                        </div>

                        <div class="col-6 mb-2">
                            <label>Last Name</label>
                            <input type="text" class="form-control input_style" id="last_name" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-2">
                        <label>Email</label>
                        <input type="email" class="form-control input_style" id="email">
                    </div>

                    <!-- Mobile -->
                    <div class="mb-2">
                            <label>Mobile Number</label>
                            <input type="tel" id="mobile" class="form-control input_style phone_input" style="padding-left: 90px !important;">
                    </div>

                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0">
                {{-- <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button> --}}
                <button class="btn btn-primary register_btn" id="saveCustomerBtn"> REGISTER</button>
            </div>

        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/css/intlTelInput.css">

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/intlTelInput.min.js"></script>

<script>

$(document).on('keyup', '#searchId, #searchName, #searchMobile', function () {

    let idVal = $('#searchId').val().toLowerCase();
    let nameVal = $('#searchName').val().toLowerCase();
    let mobileVal = $('#searchMobile').val().toLowerCase();

    $('.t_body tr').filter(function () {

        let id = $(this).find('td:eq(0)').text().toLowerCase();
        let name = $(this).find('td:eq(1)').text().toLowerCase();
        let mobile = $(this).find('td:eq(2)').text().toLowerCase();

        let matchId = id.includes(idVal);
        let matchName = name.includes(nameVal);
        let matchMobile = mobile.includes(mobileVal);

        // 🔥 ALL filters must match (AND condition)
        $(this).toggle(matchId && matchName && matchMobile);

    });

});

$(document).on('click', '#addCustomerBtn', function () {

    $('#customerForm')[0].reset();
    $('#customer_id').val('');

    $('.add_customer').text('Customer Registration');
    $('#saveCustomerBtn').text('REGISTER');

    $('#customerModal').modal('show');
});

$(document).on('click', '.editCustomer', function () {

    let id = $(this).data('id');

    $.ajax({
        url: "{{ url('getPosCustomerDetails') }}/" + id,
        method: "GET",

        success: function (res) {
            // console.log('res');
            // split name
            let names = res.name.split(' ');

            $('#customer_id').val(res.id);
            $('#first_name').val(names[0] ?? '');
            $('#last_name').val(names.slice(1).join(' ') ?? '');
            $('#email').val(res.email);
            $('#mobile').val(res.mobile);

            $('.add_customer').text('Edit Customer');
            $('#saveCustomerBtn').text('UPDATE');

            $('#customerModal').modal('show');
        }
    });

});

$(document).on('click', '#saveCustomerBtn', function () {

    let customerId = $('#customer_id').val();

    let data = {
        first_name: $('#first_name').val(),
        last_name: $('#last_name').val(),
        email: $('#email').val(),
        mobile: $('#mobile').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    let url = "{{ route('createPosCustomers') }}";

    // 🔥 if editing → change URL
    if (customerId) {
        data.id = customerId;
        url = "{{ route('updatePosCustomers') }}";
    }

    $.ajax({
        url: url,
        method: "POST",
        data: data,

        success: function (res) {
            $('#customerModal').modal('hide');
            $('#customerForm')[0].reset();
            $('#customer_id').val('');

            posAlert('success', 'Success', res.message || 'Customer saved successfully.').then(function () {
                location.reload();
            });
        },

        error: function (xhr) {
            console.log(xhr.responseText);
            posAlert('error', 'Save Failed', xhr.responseJSON?.message || 'Error saving customer.');
        }
    });

});

const input = document.querySelector("#mobile");

const iti = window.intlTelInput(input, {
    initialCountry: "us",   // 🇺🇸 default
    separateDialCode: true,
    preferredCountries: ["us", "gb", "in", "lk"],
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js"
});
</script>

@endsection
