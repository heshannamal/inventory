<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InsideReportController extends Controller
{
    public function inside_report(){

        return view('pages/inside_report/index');
    }
}
