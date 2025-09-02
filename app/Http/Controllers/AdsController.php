<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdsRequest;
use App\Mail\AdsNew;
use App\Models\Ads;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        if(!Auth::check()){
            session()->flash('danger', 'Veuillez-vous connecter.');
            return redirect()->route('login');
        }
        $infos = $request->all();
        /*$request->validate([
            'title' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'location' => 'required',
            'category_id' => 'required',
            'image' => 'mimes:jpeg,jpg,png',
            'user_id' => 'required',
        ]);*/
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $ads = new Ads();
            $ads->title = $infos['title'];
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

    public function edit(Request $request,$id)
    {
        if(!Auth::check()){
            session()->flash('danger', 'Veuillez-vous connecter.');
            return redirect()->route('login');
        }
        $ads = Ads::findOrFail($id);
        $category = Category::all();
        return view('ads.edit',compact('ads','category'));
    }

    public function update(Request $request,Ads $ads)
    {
        /*$request->validate([
            'title' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'location' => 'required',
            'category_id' => 'required',
            'user_id' => 'required',
        ]);*/
        $ads->update($request->all());
        return redirect()->route('home')->with('success', 'Publicité mise à jour avec succès.');

    }
}
