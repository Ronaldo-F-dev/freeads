<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
        if(Auth::check()){
            session()->flash('danger', 'Vous êtes déjà connecté.');
            return redirect()->route('home');
        }
        return view('login');
    }

    public function login(Request $request){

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
    public function logout(){
        Auth::logout();
        session()->flash('success', 'Bye Bye');
        return redirect('/login');
    }

}
