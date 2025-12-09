<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\CampaignsUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CreatorAuthController extends Controller
{
    // Static password for all creators
    const CREATOR_PASSWORD = 'creator123';

    public function showLogin()
    {
        return view('content.authentications.creator-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check if creator exists in campaigns_users table
        $creator = CampaignsUsers::where('creator_email', $request->email)->first();

        if (!$creator) {
            return back()->withErrors([
                'email' => 'No creator account found with this email.',
            ]);
        }

        // Check if user exists in users table, if not create one
        $user = User::firstOrCreate(
            ['email' => $creator->creator_email],
            [
                'name' => $creator->creator_name,
                'password' => Hash::make(self::CREATOR_PASSWORD),
                'role' => 'creator'
            ]
        );

        // Verify static password
        if ($request->password !== self::CREATOR_PASSWORD) {
            return back()->withErrors([
                'password' => 'Invalid password.',
            ]);
        }

        // Log the user in
        Auth::login($user);

        return redirect()->route('creator.dashboard');
    }
}