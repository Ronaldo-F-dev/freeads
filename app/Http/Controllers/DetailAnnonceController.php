<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DetailAnnonceController extends Controller
{
    //
     public function show($id)

    {   $category = Category::all();
        $ads = Ads::with(['category', 'user']);

        $annonce= Ads::findOrFail($id);
        return view('ads.detail', compact('annonce','ads', 'category'));
    }
}
