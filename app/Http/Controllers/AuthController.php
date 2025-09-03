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
            session()->flash('danger', 'Vous êtes déjà connecté.');
            return redirect()->route('home');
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
        session()->flash('success', 'Bye Bye');
        return redirect('/login');
    }
  
    // reset password 
    public function reset_password(){
        
    }

}
