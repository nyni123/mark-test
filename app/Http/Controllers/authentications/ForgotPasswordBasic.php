<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-forgot-password-basic');
  }
  public function post(Request $request)
  {
    // Validate email
    $request->validate([
      'email' => 'required|email|exists:users,email',
    ]);

    // Send password reset link
    $status = Password::sendResetLink($request->only('email'));

    if ($status === Password::RESET_LINK_SENT) {
      return back()->with('status', __($status));
    }

    return back()->withErrors(['email' => __($status)]);
  }
}
