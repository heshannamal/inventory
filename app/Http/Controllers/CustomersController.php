<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerCreateRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Models\Country;
use App\Traits\UserHelper;
use domain\Facades\InventoryFacade\InventoryTypeFacade;
use domain\Facades\UserFacade\CustomerFacade;
use Illuminate\Http\Request;

use App\Exports\CustomerExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class CustomersController extends Controller
{
    use UserHelper;
    public function customers(Request $request)
    {
        if(auth()->user()->can('manage customers')){
            $user = auth()->user();
            $canManageAllInventory = $user->canManageAllInventoryTypes();
            $inventoryTypes = $user->getAccessibleInventoryTypes();
            $canSelectInventoryType = $canManageAllInventory || $inventoryTypes->count() > 1;
            $customers = CustomerFacade::getPaginatedCustomers($request);
            $usHelper = $this;
            $countries = Country::all();
            return view('pages.customers.index', compact(
                'customers',
                'countries',
                'inventoryTypes',
                'usHelper',
                'canManageAllInventory',
                'canSelectInventoryType'
            ));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function exportCustomers(Request $request)
    {
        if(auth()->user()->can('manage customers')){
            $search_input = $request->input('search_input');
            $country = $request->input('country');
            $inventory_type_id = $request->input('inventory_type_id');

            $filename = 'customer_report_' . Carbon::now()->format('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(
                new CustomerExport($search_input, $country, $inventory_type_id),
                $filename
            );
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function storeCustomer(CustomerCreateRequest $request)
    {
        if(auth()->user()->can('create customers')){
            CustomerFacade::storeCustomer($request->all());
            return redirect()->back()->with('success', 'Customer Saved Successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function editCustomer($id)
    {
        $customer = CustomerFacade::getUserById($id);
        $customerDetail = CustomerFacade::getCustomerByUserId($id);
        
        return response()->json([
            'customer' => $customer,
            'customerDetail' => $customerDetail,
        ]);
    }

    public function updateCustomer(CustomerUpdateRequest $request, $id)
    {
        if(auth()->user()->can('edit customers')){
            CustomerFacade::updateCustomer($request->all(), $id);
            return redirect()->back()->with('success', 'Customer Updated Successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function deleteCustomer($id)
    {
        if(auth()->user()->can('delete customers')){
            try {
                CustomerFacade::deleteCustomer($id);
                return response()->json([
                    'icon' => 'success',
                    'title' => 'Success!',
                    'message' => 'Customer Deleted Successfully!',
                ]);
            } catch (\Throwable $th) {
                return response()->json([
                    'icon' => 'error',
                    'title' => 'Error!',
                    'message' => $th->getMessage(),
                ]);
            }
        } else {
            return response()->json([
                'icon' => 'error',
                'title' => 'Error!',
                'message' => 'Permission Error!',
            ]);
        }
    }
}
