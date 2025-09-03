<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function search(Request $request)
    {

        $search = $request->annonce;
        $resultat = DB::table('ads')->where('title', 'like', '%' . $search . '%')->get();

        return json_encode($resultat);

    }
}
