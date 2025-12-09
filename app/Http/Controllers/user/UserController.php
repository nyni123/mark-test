<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if(session()->get('main_user')->id != Auth::user()->id){

            return redirect()->route('dashboard')->with('error', 'You are not authorized to access this page');
        }
        $query = User::where('parent_user_id', $user->id);

        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $users = $query->paginate(10);
        return view('content.users.index', compact('users'));
    }
    public function add()
    {
        return view('content.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'main_user_id' => 'required|exists:users,id',
            'security_question_1' => 'required|string',
            'security_answer_1' => 'required|string',
            'security_question_2' => 'nullable|string',
            'security_answer_2' => 'nullable|string',
            // 'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image
        ]);

        // Handle file upload
        $profilePath = null;
        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $originalName = $file->getClientOriginalName();
            $profilePath = $file->storeAs('user_profile', $originalName, 'public');
        }

        $mainUserId = $request->main_user_id ?? null;

        $security_question = [];

        $security_question[] = [
            'question' => $request->security_question_1,
            'answer' => $request->security_answer_1,
        ];

        if (!empty($request->security_question_2) && !empty($request->security_answer_2)) {
            $security_question[] = [
                'question' => $request->security_question_2,
                'answer' => $request->security_answer_2,
            ];
        }

        // Create the user
        $user = User::create([
            'parent_user_id' => $mainUserId,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profile' => $profilePath,
            'security_questions' => json_encode($security_question),
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id); // Fetch the user by ID or throw a 404 error if not found
        return view('content.users.edit', compact('user'));
    }


    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
            'profile' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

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

        // Update user details
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->status = $request->input('status');
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Check if the user has a profile image
        if ($user->profile && Storage::exists('public/' . $user->profile)) {
            Storage::delete('public/' . $user->profile); // Delete the profile image
        }

        // Delete the user
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = User::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%');
        }

        $users = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $users,
            'count' => $users->count()
        ]);
    }
    // verify user password
    public function verifyUser(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        $securityQuestions = false;
        $user = User::where('id', session()->get('main_user')->id)->first();

        if($user->security_questions){
            $securityQuestions = true;
        }

        if(!Hash::check($request->password, $user->password)){
            return response()->json([
                'success' => false,
                'message' => 'The password you entered is incorrect. Please try again.'
            ]);
        }

        return response()->json([
            'success' => true,
            'securityQuestions' => $securityQuestions
        ]);
    }
    
    // update security questions
    public function updateSecurityQuestions(Request $request)
    {
        $request->validate([
            'question1' => 'required|string',
            'answer1'   => 'required|string',
            'question2' => 'nullable|string',
            'answer2'   => 'nullable|string',
        ]);

        $userId = session()->get('main_user')->id;

        $securityQuestions = [];

        $securityQuestions[] = [
            'question' => $request->question1,
            'answer'   => $request->answer1,
        ];

        if ($request->filled('question2') && $request->filled('answer2')) {
            $securityQuestions[] = [
                'question' => $request->question2,
                'answer'   => $request->answer2,
            ];
        }

        User::where('id', $userId)
            ->update(['security_questions' => json_encode($securityQuestions)]);

        return response()->json([
            'success' => true,
            'message' => 'Security questions updated successfully!',
        ]);
    }

}