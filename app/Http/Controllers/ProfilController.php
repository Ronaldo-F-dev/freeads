<?php

namespace App\Http\Controllers;

use App\Models\User;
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
            "email" => "required|email|unique:users,email," . $user->id,
            "name" => "required|string|max:255",
        ]);

        $user->update($validatedData);

        return redirect()->route("show.profil")->with("success", "Informations personnelles mises à jour");
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            "current_password" => "required",
            "new_password" => "required|min:8|confirmed",
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return redirect()->route("show.profil")->with("success", "Mot de passe changé avec succès");
    }

    public function destroy($idUser)
{
    $user = User::findOrFail($idUser);
    $user->ads()->delete();
    $user->delete();
    return redirect()->route('home')->with('success', 'Compte supprimé avec succès.');
}
}
