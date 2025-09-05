<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\ConfirmationEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Propaganistas\LaravelPhone\Rules\Phone;

class RegisterController extends Controller
{
     public function showRegister ()
    {
        return view('register');
    }


public function register (Request $request)
{
    $rules = [
      'name' =>["required","string","regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\s\'-]+$/","max:255"],
      'email'=>'required|email|unique:users,email',
      'number'=>["required",(new Phone())->country(['BJ'])],
      'password'=>["required","confirmed","string","min:8","regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/"]
    ];
    $messages = [
      'required' => 'Le champ :attribute est obligatoire.',
      'name' => "Le nom ne doit contenir que des lettres ",
      'unique' => "Adresse email déjà utilisée",
      'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
      'number' => "Le numéro doit être un numéro Béninois.",
      "password.min" => "Le mot de passe doit être 08 caractères.",
      "password.confirmed" => "Vos deux mots de passe ne concordent pas",
      "password.regex" => "Le mot de passe doit contenir des chiffres,lettres,caracères spéciaux",
     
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
      $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'number' => $request->number,
        'password' => Hash::make($request->password)
      ]);
      if($user && Mail::to($user->email)->send(new ConfirmationEmail($user))){
        return redirect()->route("login")->with('success','Inscription réussie.');
      }
      return back()->with('error','Inscription échouée');
  }
}
