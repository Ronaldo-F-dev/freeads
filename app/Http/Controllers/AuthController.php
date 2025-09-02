<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Redirect if user connected
    public function showLogin(){
        if(Auth::check()){
            return redirect()->route('index');
        }
        return view('login');
    }

    // logique login
    public function login(Request $request){ 
   
        /*$request ->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);*/
        $info =$request->all() ;
        $credentials=[
            'email' => $info['email'],
            'password' => $info['password'],
        ];

        if(Auth::attempt($credentials)){
           session()->regenerate();
            return redirect()->route('login.submit');
        }
        return back()->withErrors(['email' => 'Mauvais Email ou mot de passe.']);

    }


    // Fonction logout 

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }

}
