<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordController extends Controller
{
    public function reset(Request $request)
    {
        return view("reset_password");
    }

    public function sendLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink(
            $request->only('email')
        );
        return $status === Password::RESET_LINK_SENT ? redirect()->route("password.reset.send")->with("status", __($status)) : back()->withErrors(["email" => __($status)]);
    }
}
