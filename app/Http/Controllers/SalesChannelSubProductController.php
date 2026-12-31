<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use domain\Facades\SalesChannelSubProductFacade\SalesChannelSubProductFacade;
use domain\Facades\SalesChannelFacade\SalesChannelFacade;
use domain\Facades\InventoryFacade\InventoryTypeFacade;
use Illuminate\Http\Request;

class SalesChannelSubProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($salesChannelId)
    {
        if(auth()->user()->can('manage sales channel sub product')){
            $salesChannel = SalesChannelFacade::getChannelById($salesChannelId);
            if (!$salesChannel) {
                return redirect()->route('sales_channel.index')->with('error', 'Sales Channel not found!');
            }
            $subProducts = SalesChannelSubProductFacade::getAllByChannel($salesChannelId);
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            return view('pages.settings.sales_channel.sub_products.index', compact('subProducts', 'salesChannel', 'inventoryTypes'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $salesChannelId)
    {
        if(auth()->user()->can('create sales channel sub product')){
            try {
                $request->validate([
                    'sub_product_id' => ['required', 'integer'],
                    'inventory_type_id' => ['required', 'integer', 'exists:inventory_types,id'],
                ]);
                $request->merge(['sales_channel_id' => $salesChannelId]);
                SalesChannelSubProductFacade::storeSalesChannelSubProduct($request->all());
                return redirect()->back()->with('success', 'Sub Product Added Successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if(auth()->user()->can('edit sales channel sub product')){
            try {
                $channelSubProduct = SalesChannelSubProductFacade::getById($id);
                if (!$channelSubProduct) {
                    return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>'Sub Product not found!']);
                }
                
                // Get sub product details from mysql2
                $subProduct = \App\Models\SubProduct::find($channelSubProduct->sub_product_id);
                
                return response()->json([
                    'status'=>'success', 
                    'title'=>'Success', 
                    'data'=>[
                        'id' => $channelSubProduct->id,
                        'sub_product_id' => $channelSubProduct->sub_product_id,
                        'sub_product_name' => $subProduct ? ($subProduct->product_name ?? $subProduct->sub_product_no) : 'N/A',
                        'sub_product_no' => $subProduct ? $subProduct->sub_product_no : 'N/A',
                        'inventory_type_id' => $channelSubProduct->inventory_type_id,
                        'inventory_type_name' => $channelSubProduct->inventoryType ? $channelSubProduct->inventoryType->name : 'N/A',
                        'is_active' => $channelSubProduct->is_active,
                    ]
                ]);
            } catch (\Throwable $th) {
                return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>$th->getMessage()]);
            }
        } else {
            return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>'Permission Error!']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if(auth()->user()->can('edit sales channel sub product')){
            try {
                $data = $request->all();
                // Ensure is_active is 0 or 1
                $data['is_active'] = isset($data['is_active']) && $data['is_active'] == 1 ? 1 : 0;
                SalesChannelSubProductFacade::updateSalesChannelSubProduct($data, $id);
                return redirect()->back()->with('success', 'Sub Product Updated Successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(auth()->user()->can('delete sales channel sub product')){
            try {
                SalesChannelSubProductFacade::destroySalesChannelSubProduct($id);
                return response()->json(['status'=>'success', 'title'=>'Success', 'message'=>'Sub Product Removed Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>$th->getMessage()]);
            }
        } else {
            return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>'Permission Error!']);
        }
    }

    public function change_status(Request $request, $id)
    {
        if(auth()->user()->can('edit sales channel sub product')){
            try {
                $channelSubProductData = SalesChannelSubProductFacade::updateSalesChannelSubProduct($request->all(), $id);
                $activeStatus = $channelSubProductData->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status'=>'success', 'title'=>'Success', 'message'=>"Sub Product $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>$th->getMessage()]);
            }
        } else {
            return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>'Permission Error!']);
        }
    }

    public function getSubProducts(Request $request, $salesChannelId)
    {
        try {
            $inventoryTypeId = $request->get('inventory_type_id', $request->get('inventory_type'));
            $search = $request->get('search');
            $subProducts = SalesChannelSubProductFacade::getSubProductsForSelect($salesChannelId, $inventoryTypeId, $search);
            return response()->json(['results' => $subProducts]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }
}

