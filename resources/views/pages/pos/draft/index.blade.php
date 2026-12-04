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

    /* Alternate row colors */
    .table.no-border tbody tr:nth-child(odd) {
        background-color: #f5f5f5;
    }

    .table.no-border tbody tr:nth-child(even) {
        background-color: #ffffff;
    }
    .table.no-border tbody tr td{
        background-color: transparent;
    }

    /* Optional: hover effect */
    .table.no-border tbody tr:hover {
        background-color: #eaeaea;
    }
    .table_head tr th {
        background-color: 212529;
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
    .main-content {
        width: 100%;
    }
</style>

<div class="row layout_wrapper" id="layoutWrapper" style="margin: unset;">
    <div class=" padding_unset left_content" id="leftContent">
        <div class="top_nav_bar">
            @include('layouts.pos.navbar.topbar')
        </div>


        <div class="draft_orders_main_div">
            <div style="padding-bottom: 15px;">
                <span class="draft_order_topic">DRAFT ORDERS</span>
            </div>

            <div>
                <table class="table no-border">
                    <thead class="table_head">
                        <tr>
                            <!-- Select All -->
                            <th class="text_center">
                                <input type="checkbox" id="selectAll">
                            </th>

                            <th>Draft ID</th>
                            <th>Customer Name</th>
                            <th>Date</th>
                            <th>Amount ($)</th>
                            <th>Time</th>
                            <th class="text_right"><i class="fa-solid fa-trash text-danger"></i></th>
                        </tr>
                    </thead>

                    <tbody class="t_body">
                        @foreach($drafts as $draft)
                            <tr>
                                <!-- Row Checkbox -->
                                <td class="text_center">
                                    <input type="checkbox" class="rowCheckbox" value="{{ $draft->id }}">
                                </td>

                                <td>
                                    <a href="{{ route('pos.loadDraft', $draft->id) }}" style="text-decoration:none;">
                                        #00{{ $draft->id }}
                                    </a>
                                </td>

                                <td>
                                    {{ $draft->customer_name ?? 'Walk-in' }}
                                </td>

                                <!-- Date only -->
                                <td>
                                    {{ $draft->created_at->format('Y-m-d') }}
                                </td>

                                <!-- Amount -->
                                <td>
                                    $ {{ number_format($draft->total_amount ?? 0, 2) }}
                                </td>

                                <!-- Time with AM/PM -->
                                <td>
                                    {{ $draft->created_at->format('h:i A') }}
                                </td>

                                <!-- Delete -->
                                <td class="text_right">
                                    <i class="fa-solid fa-trash text-danger"></i>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    </div>

    <div class="rightbar_wrapper " style="padding-right: unset;  height: 100vh;" id="rightBarWrapper">
        @include('layouts.pos.navbar.rightbar')
    </div>

</div>

<script>
document.getElementById('selectAll').addEventListener('change', function () {

    let checkboxes = document.querySelectorAll('.rowCheckbox');

    checkboxes.forEach(cb => {
        cb.checked = this.checked;
    });

});
</script>

@endsection
