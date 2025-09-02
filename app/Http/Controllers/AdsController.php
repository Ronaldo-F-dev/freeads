<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdsRequest;
use App\Mail\AdsNew;
use App\Models\Ads;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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
        /*$request->validate([
            "title" => "required",
            "description" => "required",
            "category_id" => "required",
            "price" => "required",
            "user_id" => "required",
            "adresse" => "required",
            "image" => "required|image|mimes:jpeg,png,jpg,gif|max:2048"
        ]);*/
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $ads = new Ads();
            $ads->name = $infos['title'];
            $ads->description = $infos['description'];
            $ads->price = $infos['price'];
            $ads->image = $path;
            $ads->location = $infos['adresse'];
            $ads->category_id = $infos['category_id'];
            $ads->user_id = 1;
            $ads->save();
            Mail::to('destinataire@example.com')->send(new AdsNew());
            session()->flash('success', 'Ads ajouté avec succès');
            return redirect('/');
        }else{
            redirect()->back()->withInput();

        }




    }
}
