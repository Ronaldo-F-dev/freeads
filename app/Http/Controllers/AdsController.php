<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdsController extends Controller
{
    public function new(Request $request)
    {
        return view('ads.new');
    }
    public function doNew(Request $request)
    {
        $infos = $request->all();
        dd($infos);
    }
}
