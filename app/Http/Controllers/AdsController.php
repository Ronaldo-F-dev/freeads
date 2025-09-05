<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdsRequest;
use App\Mail\AdsNew;
use App\Models\Ads;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AdsController extends Controller
{
    public function new(Request $request)
    {
        if (!Auth::check()) {
            session()->flash('danger', 'Veuillez-vous connecter.');
            return redirect()->route('login');
        }
        $category = Category::all();
        return view('ads.new', compact('category'));
    }

    public function doNew(Request $request)
    {
        if (!Auth::check()) {
            session()->flash('danger', 'Veuillez-vous connecter.');
            return redirect()->route('login');
        }

         $rules = [
            'title' => ['required','string','max:30',"regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\s\'-]+$/"],
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:100',
            'adresse' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];
        $messages = [
            "price.min" => "Le prix doit être au moins 100 FCFA",
            "title.regex" => "Le titre ne doit pas contenir un chiffre",
            "required" => "Le champs :attribute est obligatoire",
            "images.mimes" => "Image incorrecte ! Formats autorisés : jpeg,jpg,png,webp"
        ];
        $validator = Validator::make(request()->all(), $rules, $messages);
        if ($validator->fails()) {
            if(count($validator->getMessageBag()->getMessages()) > 0){
              $key = array_key_first($validator->getMessageBag()->getMessages());
              $erreur  = $validator->getMessageBag()->getMessages()[$key][0];
              return back()->with("error",$erreur)->withInput();
            }else{
              return back()->withErrors($validator)->withInput();
            }
            
          }
        $uploadedFiles = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('images', $filename, 'public');
                $uploadedFiles[] = $path;
            }
            if(count($uploadedFiles) > 0){
                $ads = new Ads();
                $ads->title = $request->title;
                $ads->description = $request->description;
                $ads->price = $request->price;
                $ads->image = $uploadedFiles[0];
                $ads->image2 = $uploadedFiles[1] ?? null;
                $ads->image3 = $uploadedFiles[2] ?? null;
                $ads->location = $request->adresse;
                $ads->category_id = $request->category_id;
                $ads->user_id = Auth::id();
                $ads->save();
                Mail::to(Auth::user()->email)->send(new AdsNew());
                session()->flash('success', 'Annonce ajoutée avec succès');
                return redirect('/');
            }else{
                return back()->with('error',"Au moins une image est néccéssaire");
            }
        }else{
            return back()->with('error',"Au moins une image est néccéssaire");
        }
            
        
    }

    public function edit(Request $request, $id)
    {
        if (!Auth::check()) {
            session()->flash('danger', 'Veuillez-vous connecter.');
            return redirect()->route('login');
        }

        $ads = Ads::findOrFail($id);

        if ($ads->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $category = Category::all();
        return view('ads.edit', compact('ads', 'category'));
    }

    public function update(Request $request,$id)
    {
        $ads = Ads::findOrFail($id);
        if ($ads->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);
        if ($request->hasFile('image')) {
            if ($ads->image && \Storage::disk('public')->exists($ads->image)) {
                \Storage::disk('public')->delete($ads->image);
            }

            $imageName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $validatedData['image'] = $request->file('image')->storeAs('images', $imageName, 'public');
        }
        $ads->update($validatedData);

        return redirect()->route('annonce.detail',["id" => $id])->with('success', "{$ads->title} mise à jour avec succès.");
    }

    public function delete(Request $request, $id)
    {
        $ads = Ads::findOrFail($id);
        if ($ads->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }
        $ads->delete();
        return redirect()->route('home')->with('success', 'Annonce supprimée avec succès.');
    }
}
