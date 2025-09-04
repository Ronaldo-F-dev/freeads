<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\ConfirmationEmail;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
     public function showRegister ()
    {
        return view('register');
    }


public function register (Request $request)
{
      /*$request->validate([
        'name' =>'required|string|max:255',
        'email'=>'required|email|unique:users,email',
        'number'=>'required',
        'password'=>'required|string|min:6|confirmed',
      ]);*/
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
