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
    .green_button:hover {
        background-color: #45bda2;
        color: #FFFFFF;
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
    .padding_5px_lr {
        padding: 0px 5px;
    }
    .text_link {
        color: black;
        font-weight: 500;
        text-decoration: unset;
        cursor: pointer;
    }
    .text_link:hover {
        text-decoration: underline;
    }
    .pending_card {
        color: #F4991A;
        background-color: #FFECD1;
        padding: 3px 8px;
        border-radius: 15px;
    }
    .paid_card {
        color: #84994F;
        background-color: #EEFEC6;
        padding: 3px 8px;
        border-radius: 15px;
    }
    .withdrawn_card {
        color: #5C656D;
        background-color: #EBECED;
        padding: 3px 8px;
        border-radius: 15px;
    }
    .inv_type_badge {
        display: inline-block;
        background-color: #eef6f4;
        color: #0f766e;
        border: 1px solid #b5e4d9;
        font-weight: 500;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 12px;
        margin: 1px 2px;
        white-space: nowrap;
    }
</style>

    @section('topic')
        <div>
            <span class="top_topic_text">System Inventory Orders</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('inventory_orders') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    @endsection

    <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;" >
            {{-- <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-auto" style="padding: unset;">
                    <div class="row" style="margin: unset;">
                        <div class="col-auto">
                            <a href="{{ route('inventory_orders') }}" class="gray_button" style="text-decoration: none;">Back</a>
                        </div>
                    </div>
                </div>
                <div class="col-auto ml-auto">
                    <span class="font_13_gray">{{ $inventoryAddedOrders->total() }} Pending Orders</span>
                </div>
            </div> --}}

            <div class="recent_order" style="padding: 0px 13px; overflow-x: auto; width: 100%;">
                <div class="col-auto ml-auto">
                    <span class="font_13_gray">{{ $inventoryAddedOrders->total() }} Pending Orders</span>
                </div>
                <table class="table align-items-center" id="inventory_added_orders_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text">Status</th>
                        <th scope="col" class="table_header_text">Sent By</th>
                        <th scope="col" class="table_header_text">Responded By</th>
                        <th scope="col" class="table_header_text">Inventory ID</th>
                        <th scope="col" class="table_header_text">Date</th>
                        <th scope="col" class="table_header_text text-center">Action</th>
                    </thead>

                    <tbody id="inventory_added_orders_body">
                        @foreach ($inventoryAddedOrders as $addedOrder)
                            <tr style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2">
                                    <a href="{{ route('inventory_orders.system.order', $addedOrder->order_id) }}" class="text_link">
                                        #{{ $addedOrder->order_id }}
                                    </a>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    @php $invTypeNames = $addedOrder->unique_inventory_type_names; @endphp
                                    @if(!empty($invTypeNames))
                                        @foreach($invTypeNames as $typeName)
                                            <span class="inv_type_badge">{{ $typeName }}</span>
                                        @endforeach
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    @if($addedOrder->status == 1)
                                        <span class="pending_card">Pending</span>
                                    @elseif($addedOrder->status == 2)
                                        <span class="paid_card">Accepted</span>
                                    @else
                                        <span class="withdrawn_card">Rejected</span>
                                    @endif
                                </td>
                                <td scope="col" class="table_body_text_2">{{ $addedOrder->sentBy->name ?? 'N/A' }}</td>
                                <td scope="col" class="table_body_text_2">{{ $addedOrder->respondedBy->name ?? 'N/A' }}</td>
                                <td scope="col" class="table_body_text_2">{{ $addedOrder->inventory_id ?? 'N/A' }}</td>
                                <td scope="col" class="table_body_text_2">{{ $addedOrder->created_at->format('d M, Y') }}</td>
                                <td scope="col" class="table_body_text_2 text-center">
                                    <a href="{{ route('inventory_orders.system.order', $addedOrder->order_id) }}" class="green_button" style="text-decoration: none;">
                                        Add To Inventory
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-center mt-3">
                    {{ $inventoryAddedOrders->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection

