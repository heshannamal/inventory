<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InventoryType;
use domain\Facades\InventoryFacade\InventoryTypeFacade;
use Illuminate\Http\Request;

class InventoryTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->can('manage inventory type')){
            $inventoryTypes = InventoryTypeFacade::getAllTypes();
            return view('pages.settings.inventory_type.index', compact('inventoryTypes'));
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
    public function store(Request $request)
    {

        if(auth()->user()->can('create inventory type')){
            InventoryTypeFacade::storeInventoryType($request->all());
            return redirect()->back()->with('success', 'Inventory Type Saved Successfully!');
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
        if(auth()->user()->can('edit inventory type')){
            try {
                $type = InventoryTypeFacade::getTypeById($id);
                return response()->json(['status'=>'success', 'title'=>'Success', 'data'=>$type]);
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
        if(auth()->user()->can('edit inventory type')){
            try {
                InventoryTypeFacade::updateInventoryType($request->all(), $id);
                return redirect()->back()->with('success', 'Inventory Type Updated Successfully!');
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
        if(auth()->user()->can('delete inventory type')){
            try {
                InventoryTypeFacade::destroyInventoryType($id);
                return response()->json(['status'=>'success', 'title'=>'Success', 'message'=>'Inventory Type Deleted Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>$th->getMessage()]);
            }
        } else {
            return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>'Permission Error!']);
        }
    }

    public function change_status(Request $request, $id)
    {
        if(auth()->user()->can('edit inventory type')){
            try {
                $typeData = InventoryTypeFacade::updateInventoryType($request->all(), $id);
                $activeStatus = $typeData->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status'=>'success', 'title'=>'Success', 'message'=>"Inventory Type $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>$th->getMessage()]);
            }
        } else {
            return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>'Permission Error!']);
        }
    }
}
