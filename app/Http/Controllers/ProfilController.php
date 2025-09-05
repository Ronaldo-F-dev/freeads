<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view("profil", compact("user"));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $validatedData = $request->validate([
            "email" => "required|email",
            "name" => "required",
        ]);
        $user->update($validatedData);
        session()->flash("success","Informations personnelles mise à jour");
        return redirect()->route("show.profil");
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();
        $validatedData = $request->validate([
            "current_password" => "required",
            "new_password" => "required|min:8",
            "password_confirmation" => "required|same:new_password"
        ]);
        if (Hash::check($request->current_password, $user->password)) {
            $user->password = Hash::make($request->new_password);
            $user->save();
            session()->flash("success","Mot de passe changer avec succès");
            return redirect()->route("show.profil");
        }

        return redirect()->route("show.profil");
    }
}
