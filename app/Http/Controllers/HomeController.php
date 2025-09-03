<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index(Request $request)
    {
        //$categories = Category::all();
        $categories = Category::withCount('ads')->get();
        $ads = Ads::with(['category', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(6);
        return view('index', compact('categories','ads'));
    }



}
