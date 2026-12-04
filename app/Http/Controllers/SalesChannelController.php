<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SalesChannel;
use domain\Facades\SalesChannelFacade\SalesChannelFacade;
use Illuminate\Http\Request;

class SalesChannelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->can('manage sales channel')){
            $salesChannels = SalesChannelFacade::getAllChannels();
            return view('pages.settings.sales_channel.index', compact('salesChannels'));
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

        if(auth()->user()->can('create sales channel')){
            SalesChannelFacade::storeSalesChannel($request->all());
            return redirect()->back()->with('success', 'Sales Channel Saved Successfully!');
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
        if(auth()->user()->can('edit sales channel')){
            try {
                $channel = SalesChannelFacade::getChannelById($id);
                return response()->json(['status'=>'success', 'title'=>'Success', 'data'=>$channel]);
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
        if(auth()->user()->can('edit sales channel')){
            try {
                SalesChannelFacade::updateSalesChannel($request->all(), $id);
                return redirect()->back()->with('success', 'Sales Channel Updated Successfully!');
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
        if(auth()->user()->can('delete sales channel')){
            try {
                SalesChannelFacade::destroySalesChannel($id);
                return response()->json(['status'=>'success', 'title'=>'Success', 'message'=>'Sales Channel Deleted Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>$th->getMessage()]);
            }
        } else {
            return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>'Permission Error!']);
        }
    }

    public function change_status(Request $request, $id)
    {
        if(auth()->user()->can('edit sales channel')){
            try {
                $channelData = SalesChannelFacade::updateSalesChannel($request->all(), $id);
                $activeStatus = $channelData->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status'=>'success', 'title'=>'Success', 'message'=>"Sales Channel $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>$th->getMessage()]);
            }
        } else {
            return response()->json(['status'=>'error', 'title'=>'Error', 'message'=>'Permission Error!']);
        }
    }
}

