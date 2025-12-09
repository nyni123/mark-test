<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\CampaignsUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
class SettingsController extends Controller
{
    public function index()
    {
        // Get partner password setting if it exists
        $partnerPasswordSetting = Setting::where('key', 'partner_access_password')->first();
        $partnerPasswordLastUpdated = $partnerPasswordSetting ? $partnerPasswordSetting->updated_at->format('M d, Y h:i A') : null;

        $partnerList = CampaignsUsers::where('created_by', Auth::user()->id)->paginate(10);

        return view('content.settings.index', [
            'partnerPasswordLastUpdated' => $partnerPasswordLastUpdated,
            'partnerList' => $partnerList,
            'partnerPasswordSetting' => $partnerPasswordSetting
        ]);
    }
    
    public function updatePartnerPassword(Request $request)
    {
        $request->validate([
            'partner_password' => 'required|min:6',
        ]);

        $partnerPasswordSetting = Setting::where('key', 'partner_access_password')->first();

        if($partnerPasswordSetting){
            $partnerPasswordSetting->update([
                'meta'  => Crypt::encryptString($request->partner_password),
                'value' => Hash::make($request->partner_password)
            ]);
        }
        else{
            Setting::create([
                'key' => 'partner_access_password',
                'meta'  => Crypt::encryptString($request->partner_password),
                'value' => Hash::make($request->partner_password)
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Partner access password has been updated successfully.'
        ]);
    }

    public function updatePartnerAccess(Request $request)
    {
        $request->validate([
            'partner_id' => 'required|exists:campaigns_users,id',
            'status' => 'required|boolean'
        ]);

        $partner = CampaignsUsers::find($request->partner_id);
        $partner->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Partner access has been updated successfully.'
        ]);
    }

}