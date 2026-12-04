<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use domain\Facades\ShippingFacade\ShippingFacade;

class ShippoController extends Controller
{
    
    public function getShippingFee(Request $request)
    {
        $data = $request->all();
        $shipment = ShippingFacade::getShippingFee($data);
        return response()->json($shipment);
    }
}
