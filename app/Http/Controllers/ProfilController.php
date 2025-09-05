<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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

        $rules = [
            "current_password" => "required",
            "new_password" => ["required","min:8","confirmed","regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/"],
        ];

        $messages = [
           "validation.confirmed" => "Current password incorrect",
            "new_password.regex" => "Le mot de passe doit contenir des chiffres,lettres,caracères spéciaux",
            "new_password.min" => "Le mot de passe doit être 08 caractères.",
        ];
    
        $validator = Validator::make(request()->all(), $rules, $messages);

        /*if ($validator->fails()) {
            if(count($validator->getMessageBag()->getMessages()) > 0){
              $key = array_key_first($validator->getMessageBag()->getMessages());
              $erreur  = $validator->getMessageBag()->getMessages()[$key][0];
              return back()->with("error",$erreur)->withInput();
            }else{
              return back()->withErrors($validator)->withInput();
            }
            
          }*/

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
