<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-register-basic');
  }
  public function register(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|string|email|max:255|unique:users,email',
      'password' => 'required',
      'confirm_password' => 'required|same:password',
      'terms' => 'accepted',
      'security_question_1' => 'required|string',
      'security_answer_1' => 'required|string',
      'security_question_2' => 'nullable|string',
      'security_answer_2' => 'nullable|string',
    ], [
      'security_question_1.required' => 'At least one security question is required.',
      'security_answer_1.required' => 'Please provide an answer for the security question.',
    ]);

    $security_question = [];

    $security_question[] = [
        'question' => $validated['security_question_1'],
        'answer' => $validated['security_answer_1'],
    ];

    if (!empty($validated['security_question_2']) && !empty($validated['security_answer_2'])) {
        $security_question[] = [
            'question' => $validated['security_question_2'],
            'answer' => $validated['security_answer_2'],
        ];
    }

    $user = User::create([
      'name' => $validated['name'],
      'email' => $validated['email'],
      'password' => Hash::make($validated['password']),
      'security_questions' => json_encode($security_question),
    ]);

    auth()->login($user);
    $request->session()->put('main_user', $user);

    return redirect()->route('dashboard');
  }
}