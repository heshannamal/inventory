<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductReportController extends Controller
{
    public function product_report(){

        return view('pages/product_report/index');
    }
}
