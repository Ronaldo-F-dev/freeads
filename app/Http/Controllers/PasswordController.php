<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordController extends Controller
{
    // Cette méthode affiche le formulaire de nouveau mot de passe
    public function reset(Request $request)
    {
        $token = $request->route('token');
        $email = $request->query('email');

        return view("reset_password", [
            'token' => $token,
            'email' => $email
        ]);
    }

    public function sendLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? redirect()->route("password.reset.sent")->with("status", __($status))->with("success","Mail de réinitialisation envoyé.")
            : back()->withErrors(["email" => __($status)]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => bcrypt($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))->with("success","Mot de passe modifié avec succès")
            : back()->withErrors(['email' => [__($status)]]);
    }
}
