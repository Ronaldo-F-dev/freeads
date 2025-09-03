<?php

namespace App\Http\Controllers;

use Dotenv\Util\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Container\Attributes\DB;

class ForgotPasswordController extends Controller
{
    //methode
    public function forgotPasswordForm(){
        return view("forgotPassword");
    }
}


class ForgotPasswordControllerPost extends Controller
{
    //methode
    public function forgotPasswordForm(Request $request){
        $request ->validate([
            'email' => 'required|email|exists:users',
        ]);

        $token= Str::random(20);
        DB::table('password_reset_token')->insert([
            'email'=>$request->email,
            'email'=>$token,
            'email'=>now(),
            'email'=>now(),
        ]);

        Mail::send("forgotPassword", ["token"=>$token],
        function($message) use ($request){
            $message->to($request->email);
            $message->subject("Forgot password");

        });
        return redirect()->route('login')->with("success", "Un mail vous a été envoyé");
    }
}

