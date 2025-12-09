<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountSettingsAccount extends Controller
{
  public function index()
  {
    $user = Auth::user();

    
    $securityQuestionsSetting = $user->where('id', session()->get('main_user')->id)->select('security_questions', 'updated_at')->first();
    $securityQuestionsData = json_decode($securityQuestionsSetting->security_questions, true) ?? [];

    $allSecurityQuestions = config('app.security_questions');

    $securityQuestions = [];

    foreach ($securityQuestionsData as $item) {
        $key = $item['question'];
        $answer = $item['answer'];
        $lastUpdated = $securityQuestionsSetting->updated_at->format('M d, Y h:i A');
        $securityQuestions[] = [
            'question' => $allSecurityQuestions[$key] ?? $key,
            'answer' => $answer,
            'last_updated' => $lastUpdated
        ];
    }

    return view('content.pages.pages-account-settings-account', ['user' => $user, 'securityQuestions' => $securityQuestions]);
  }

  public function update(Request $request)
  {
    $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:users,email,' . session()->get('main_user')->id,
      'profile' => 'nullable|image|max:800',
    ]);

    $user = session()->get('main_user');

    if ($request->hasFile('profile')) {
      if ($user->profile && Storage::exists('public/' . $user->profile)) {
        Storage::delete('public/' . $user->profile);
      }

      // Upload new image
      $file = $request->file('profile');
      $originalName = $file->getClientOriginalName();
      $profilePath = $file->storeAs('user_profile', $originalName, 'public');
      $user->profile = $profilePath;
    }

    $user->update($request->only(['name', 'email']));

    return redirect()->back()->with('success', 'Profile updated successfully.');
  }

  public function changePassword(Request $request)
  {
    $user = session()->get('main_user') ?? auth()->user();

    if(!Hash::check($request->currentPassword, $user->password)) {
      return back()->withErrors([
        'currentPassword' => 'Current password is incorrect.'
      ]);
    }
    
    $request->validate([
      'currentPassword' => 'required',
      'newPassword' => 'required|confirmed|min:8',
    ]);

    $user->update(['password' => Hash::make($request->newPassword)]);
    return redirect()->back()->with('success', 'Password changed successfully.');
  }

  public function deleteAccount(Request $request)
  {
    $user = auth()->user();

    if ($user->profile) {
      Storage::disk('public')->delete($user->profile);
    }

    $user->delete();

    return redirect('/')->with('success', 'Account deleted successfully.');
  }
}
