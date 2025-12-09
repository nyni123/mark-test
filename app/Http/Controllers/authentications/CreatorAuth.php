<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\CampaignsUsers;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use App\Events\UserPresenceChanged;
use Carbon\Carbon;

class CreatorAuth extends Controller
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
        $creator = CampaignsUsers::where('email', $request->email)->first();

        $parentUser = CampaignsUsers::where("id", $creator->parent_campaign_user_id)->first();
        
        if(!$parentUser){
            $parentUser = $creator;
        }

        $partnerPassword = Setting::where('key', 'partner_access_password')->first();
        if($partnerPassword){
            $partnerPassword = $partnerPassword->value;
        }

        if (!$creator) {
            return back()->withErrors([
                'email' => 'No creator account found with this email.',
            ]);
        }

        if (!Hash::check($request->password, $partnerPassword)) {
            return back()->withErrors([
                'password' => 'Invalid password.',
            ]);
        }
        if($creator && ($creator->status == null || $creator->status == 0)){
            return back()->withErrors([
                'password' => 'Your account is not active please contact to admin.',
            ]);
        }

        try {
            // Clear any existing sessions and authentication
            Auth::guard('web')->logout();
            Auth::guard('campaigns_users')->logout();
            $request->session()->flush();
            
            // Set the password hash for the creator if it's not set
            if (!$creator->password) {
                $creator->password = Hash::make(self::CREATOR_PASSWORD);
                $creator->save();
            }

            // Log the creator in using Laravel authentication
            Auth::guard('campaigns_users')->login($parentUser);
            
            // Set specific session for creator
            $request->session()->put('auth.campaigns_users', true);
            $request->session()->put('main_creator', $creator);
            
            // Regenerate the session
            $request->session()->regenerate();

            event(new UserPresenceChanged($creator->id, true));

            return redirect()->intended(route('creator.dashboard'));
        } catch (\Exception $e) {
            \Log::error('Authentication Error: ' . $e->getMessage());
            return back()->withErrors([
                'error' => 'Authentication failed. Please try again.',
            ]);
        }
    }

    public function logout(Request $request)
    {
        $creator = Auth::guard('campaigns_users')->user();
        if ($creator) {
            $creator->update([
                'is_online' => false,
                'last_seen_at' => Carbon::now()
            ]);
            
            event(new UserPresenceChanged($creator->id, false));
        }
        
        // Clear all guards first
        Auth::guard('web')->logout();
        Auth::guard('campaigns_users')->logout();
        
        // Clear all sessions
        $request->session()->flush();
        
        // Clear specific auth session
        $request->session()->forget('auth.campaigns_users');
        
        // Invalidate and regenerate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Clear authentication cookies if any
        if ($request->hasCookie('campaigns_users') || $request->hasCookie('web')) {
            Cookie::forget('campaigns_users');
            Cookie::forget('web');
        }
        
        return redirect()->route('creator.login')->with('message', 'Successfully logged out');
    }
}