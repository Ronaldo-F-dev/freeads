<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use App\Models\Category;
use Illuminate\Http\Request;

class AdsController extends Controller
{
    public function new(Request $request)
    {
        $category = Category::all();
        return view('ads.new',compact('category'));
    }
    public function doNew(Request $request)
    {
        $infos = $request->all();
        $validateInfos = $request->validate([

        ]);
        $ads = new Ads();
        $ads->name = $infos['title'];
        $ads->description = $infos['description'];
        $ads->price = $infos['price'];
        $ads->image = "1.jpg";
        $ads->location = $infos['adresse'];
        $ads->category_id = $infos['category_id'];
        $ads->user_id = 1;
        $ads->save();
        return redirect('/');


    }
}
