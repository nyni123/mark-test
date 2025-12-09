<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class LoginBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-login-basic');
  }

  public function verifyCredentials(Request $request)
  {
      $credentials = $request->validate([
          'email' => 'required|email',
          'password' => 'required',
      ]);

      if (Auth::validate($credentials)) {
          $user = User::where('email', $request->email)->first();

          $parentUser = User::where("id", $user->parent_user_id)->first();

          $securityQuestionsData = json_decode($user->security_questions, true) ?? [];
          $allSecurityQuestions = config('app.security_questions');

          $formattedQuestions = [];
          foreach ($securityQuestionsData as $item) {
              $questionKey = $item['question'];
              $formattedQuestions[] = [
                  'question' => $allSecurityQuestions[$questionKey] ?? $questionKey,
                  'answer' => $item['answer']
              ];
          }

          if(empty($formattedQuestions)){
            return response()->json([
              'success' => false,
              'message' => 'No security questions found contact your administrator.'
            ]);
          }

          // Get one random question
          $randomIndex = array_rand($formattedQuestions);
          $selectedQuestion = $formattedQuestions[$randomIndex];
          
          // Store credentials and question data in session
          session([
              'temp_credentials' => $credentials,
              'security_question_index' => $randomIndex,
              'remember_me' => $request->has('remember-me'),
              'parent_user' => $parentUser
          ]);
          
          return response()->json([
              'success' => true,
              'security_question' => $selectedQuestion['question']
          ]);
      }

      return response()->json([
          'success' => false,
          'message' => 'The provided credentials do not match our records.'
      ]);
  }

  public function login(Request $request)
  {
    $tempCredentials = session('temp_credentials');
    $questionIndex = session('security_question_index');
    
    if (!$tempCredentials || !is_numeric($questionIndex)) {
        return response()->json([
            'success' => false,
            'message' => 'Please verify your credentials first.'
        ]);
    }

    $user = User::where('email', $tempCredentials['email'])->first();
    $parentUser = User::where("id", $user->parent_user_id)->first();
    $securityQuestionsData = json_decode($user->security_questions, true) ?? [];
    
    if(!$parentUser){
        $parentUser = $user;
    }

    $userAnswer = strtolower(trim($request->security_answer));
    $storedAnswer = strtolower(trim($securityQuestionsData[$questionIndex]['answer']));
    
    if ($userAnswer === $storedAnswer) {
        Auth::login($parentUser, session('remember_me', false));
        session()->forget(['temp_credentials', 'security_question_index', 'remember_me']);

        session()->put('main_user', $user);
        
        return response()->json([
            'success' => true,
            'redirect' => route('dashboard')
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Incorrect security answer.'
    ]);
  }
}