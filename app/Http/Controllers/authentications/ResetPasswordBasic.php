<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

class ResetPasswordBasic extends Controller
{
    public function index(Request $request, $token = null)
    {
        return view(
            'content.authentications.auth-reset-password-basic',
            [
                'token' => $token,
                'email' => $request->email, // This comes from the reset link
            ]
        );
    }

    // public function post(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email|exists:users,email',
    //         'password' => 'required|confirmed|min:8',
    //         'token' => 'required',
    //     ]);

    //     $status = Password::reset(
    //         $request->only('email', 'password', 'password_confirmation', 'token'),
    //         function ($user, $password) {
    //             $user->password = Hash::make($password);
    //             $user->save();
    //         }
    //     );

    //     if ($status === Password::PASSWORD_RESET) {
    //         return redirect()->route('dashboard')->with('status', __('Your password has been reset successfully.'));
    //     }

    //     return back()->withErrors(['email' => __($status)]);
    // }

    public function post(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:8',
            'token' => 'required',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            // Automatically log the user in
            $user = \App\Models\User::where('email', $request->email)->first();
            if ($user) {
                auth()->login($user); // Log the user in after password reset
            }

            return redirect()->route('dashboard')->with('status', __('Your password has been reset successfully.'));
        }

        return back()->withErrors(['email' => __($status)]);
    }
}
