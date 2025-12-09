<?php

namespace App\Http\Controllers\campaigns_user;

use App\Http\Controllers\Controller;
use App\Models\CampaignsUsers;
use App\Models\CampaignCreatorFavorite;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Helpers\PasswordGenerator;
use App\Models\DeliverableCreator;
use App\Models\Deliverable;
use App\Models\ContentSubmission;
use App\Models\CampaignCreator;
use Illuminate\Support\Facades\Auth;

class CampaignUserController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validate request
            try {
                // Validate request
               if($request->is_saved_creator != 'true'){
                    $validated = $request->validate([
                        'name' => 'required|string|max:255',
                        'email' => 'required|email|unique:campaigns_users,email',
                        'status' => 'required|in:0,1',
                        'campaign_id' => 'required|exists:campaigns,id',
                        'profile_image' => 'nullable|image|max:2048'
                    ]);
                }
                else{
                    $validated = $request->validate([
                        'campaign_id' => 'required|exists:campaigns,id',
                        'selected_creator_id' => 'required|exists:campaigns_users,id'
                    ]);
                }
            } catch (\Illuminate\Validation\ValidationException $e) {
                if (isset($e->validator->failed()['email']['Unique'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This email address is already registered in the system.',
                        'field' => 'email'
                    ], 422);
                }
                throw $e;
            }

            // Generate password
            $password = PasswordGenerator::generate($request->name, $request->email);

            if($request->is_saved_creator == 'true'){
                $campaignCreator = new CampaignCreator();
                $campaignCreator->creator_id = $request->selected_creator_id;
                $campaignCreator->campaign_id = $request->campaign_id;
                $campaignCreator->save();

                return response()->json([
                    'success' => true,
                    'message' => 'User added successfully!',
                    'user' => $campaignCreator
                ]);
            }

            // Create user
            $user = new CampaignsUsers();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->status = $request->status;
            $user->campaign_id = $request->campaign_id;
            $user->created_by = auth()->user()->id;
            $user->password = Hash::make($password);

            // Handle profile image
            if ($request->hasFile('profile_image')) {
                $path = $request->file('profile_image')->store('profile-images', 'public');
                $user->profile_image = $path;
            }

            $user->save();

            $campaignCreator = new CampaignCreator();
            $campaignCreator->creator_id = $user->id;
            $campaignCreator->campaign_id = $request->campaign_id;
            $campaignCreator->save();

            if($request->check_favorite_creator == 'true'){
                $favoriteCreator = new CampaignCreatorFavorite();
                $favoriteCreator->campaign_user_id = $user->id;
                $favoriteCreator->campaign_id = $request->campaign_id;
                $favoriteCreator->favorited_by = auth()->id();
                $favoriteCreator->save();
            }

            // Get email content from blade template
            // $emailContent = view('emails.campaign-credentials', [
            //     'user' => $user,
            //     'password' => $password
            // ])->render();
            
            // $headers = "From: " . config('mail.from.address') . "\r\n";
            // $headers .= "Reply-To: " . config('mail.from.address') . "\r\n";
            // $headers .= "MIME-Version: 1.0\r\n";
            // $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            // $headers .= "X-Mailer: PHP/" . phpversion();

            // try {
            //     $mailSent = mail(
            //         $user->email,
            //         'Your Campaign Account Credentials',
            //         $emailContent,
            //         $headers
            //     );

            // } catch (\Exception $e) {
            //     Log::error("Email error for {$user->email}: " . $e->getMessage());
            //     $message = 'User added but email sending failed.';
            // }

            return response()->json([
                'success' => true,
                'message' => 'User added successfully!',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            // \Log::error("User creation error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Error creating user: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $user = CampaignsUsers::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:campaigns_users,email,' . $id,
            'status' => 'required|boolean',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

                // Delete the old image if exists
            if ($request->hasFile('profile_image')) {
                    // Delete the old image if exists
                if ($user->profile_image) {
                    Storage::delete('public/' . $user->profile_image);
                }
                $data['profile_image'] = $request->file('profile_image')->store('campaign_users', 'public');
            }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully!',
            'user' => $user
        ]);
    }

    public function destroy($id, $campaignId)
    {
        try {
            $user = CampaignsUsers::findOrFail($id);
            $campaignCreator = CampaignCreator::where('creator_id', $id)
                ->where('campaign_id', $campaignId)
                ->first();
            $savedCreator = CampaignCreatorFavorite::where('campaign_user_id', $id)
                ->where('campaign_id', $campaignId)
                ->first();

            // Always delete the campaign creator association
            if ($campaignCreator) {
                $campaignCreator->delete();
            }

            // If this is a saved creator, we only remove the campaign association
            if ($savedCreator) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Creator removed from this campaign successfully!'
                ]);
            }

            // If not a saved creator, delete everything associated with this user
            $chatRooms = \App\Models\ChatRoom::where('creator_id', $id)->get();
            
            foreach ($chatRooms as $chatRoom) {
                \App\Models\ChatMessage::where('chat_room_id', $chatRoom->id)->delete();
                
                $chatRoom->delete();
            }

            if ($user->profile_image) {
                Storage::delete('public/' . $user->profile_image);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User and all associated data removed successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing user: ' . $e->getMessage()
            ], 500);
        }
    }
    public function dashboard()
    {
        $creator = Auth::guard('campaigns_users')->user();

        if (!$creator) {
            return redirect()->route('login')->withErrors([
                'error' => 'Session expired. Please log in again.'
            ]);
        }

        $deliverableCreators = DeliverableCreator::where('user_id', $creator->id)->get();
        $deliverableIds = $deliverableCreators->pluck('deliverable_id');
        $deliverables = Deliverable::whereIn('id', $deliverableIds)
        ->with('deliverableGuidelines')
        ->with('deliverableBudgets')
        ->orderBy('launch_date', 'asc')
        ->get();

        $contentSubmissions = ContentSubmission::whereIn('deliverable_id', $deliverableIds)
        ->where('creator_id', session()->get('main_creator')->id)
        ->with(['contentSubmissionHistories' => function($query) {
            $query->orderBy('created_at', 'desc');
        }])
        ->orderBy('updated_at', 'desc')
        ->get()
        ->unique('deliverable_id');



        $creatorData = [
            'name' => $creator->name,
            'email' => $creator->email,
            'deliverables' => $deliverables
        ];

        return view('content.creator.dashboard', compact('creatorData', 'contentSubmissions'));
    }

    public function getCreators(Request $request)
    {
        $campaignId = $request->campaign_id;

        try {

            $creatorsIds = CampaignCreator::where('campaign_id', $campaignId)->pluck('creator_id');
            $creators = CampaignsUsers::whereIn('id', $creatorsIds)
                ->get()
                ->map(function($creator) use ($campaignId) {
                    $isFavorite = CampaignCreatorFavorite::where([
                        'campaign_user_id' => $creator->id,
                        'campaign_id' => $campaignId,
                        'favorited_by' => auth()->id()
                    ])->exists();
                    
                    return [
                        'id' => $creator->id,
                        'name' => $creator->name,
                        'email' => $creator->email,
                        'status' => $creator->status,
                        'campaign_id' => $creator->campaign_id,
                        'profile_image' => $creator->profile_image,
                        'is_favorite' => $isFavorite
                    ];
                });

            return response()->json($creators);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching creators: ' . $e->getMessage()
            ], 500);
        }
    }

    public function assignUser(Request $request)
    {
        $user = CampaignsUsers::findOrFail($request->user_id);

        $user->campaign_id = $request->campaign_id;
        $user->save();

        return response()->json(['message' => 'User assigned successfully']);
    }

    public function creatorDeliverables(){
        $creator = Auth::guard('campaigns_users')->user();

        if (!$creator) {
            return redirect()->route('login')->withErrors([
                'error' => 'Session expired. Please log in again.'
            ]);
        }
        
        $deliverableCreators = DeliverableCreator::where('user_id', $creator->id)->get();
        $deliverableIds = $deliverableCreators->pluck('deliverable_id');
        $deliverables = Deliverable::whereIn('id', $deliverableIds)
        ->with('deliverableGuidelines')
        ->with('deliverableBudgets')
        ->orderBy('launch_date', 'asc')
        ->get();

        $contentSubmissions = ContentSubmission::whereIn('deliverable_id', $deliverableIds)
        ->where('creator_id', $creator->id)
        ->with(['contentSubmissionHistories' => function($query) {
            $query->orderBy('created_at', 'desc');
        }])
        ->orderBy('updated_at', 'desc')
        ->get()
        ->unique('deliverable_id');

        $creatorData = [
            'name' => $creator->name,
            'email' => $creator->email,
            'deliverables' => $deliverables
        ];

        return view('content.creator.creatorDeliverables', compact('creatorData', 'contentSubmissions'));
    }

    public function renderFilteredDeliverables(Request $request)
    {
        $deliverables = $request->input('deliverables');
        
        return view('content.creator.deliverable-cards', [
            'deliverables' => $deliverables
        ])->render();
    }

    public function getDeliverableDetails($id){
        $deliverable = Deliverable::with(['deliverableGuidelines', 'deliverableBudgets'])
            ->find($id);

        if(!$deliverable){
            return response()->json([
                'success' => false,
                'message' => 'Deliverable not found',
            ]);
        }

        return response()->json([
            'success' => true,
            'deliverable' => $deliverable
        ]);
    }

    public function pingActivity()
    {
        $user = Auth::guard('campaigns_users')->user();
        if ($user) {
            $user->last_seen_at = now();
            $user->save();
        }
    }

    public function showUsers(){
        $user = Auth::guard('campaigns_users')->user();

        if($user->id != session()->get('main_creator')->id){
            return redirect()->route('creator.dashboard')->with('error', 'You are not authorized to access this page');
        }

        $creatorUsers = CampaignsUsers::where('parent_campaign_user_id', $user->id)->get();

        return view('content.creator.users', compact('creatorUsers'));
    }

    public function addCreatorUser(){
        return view('content.creator.creatorUserAdd');
    }

    public function storeCreatorUser(Request $request){

        try {
            // Validate request
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:campaigns_users,email',
                'status' => 'required|in:0,1',
                'profile_image' => 'nullable|image|max:2048',
            ]);

            $mainUser = Auth::guard('campaigns_users')->user();

            // Create new user
            $user = new CampaignsUsers();
            $user->campaign_id = $mainUser->campaign_id;
            $user->parent_campaign_user_id = $mainUser->id;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->status = $request->status;
            $user->created_by = $mainUser->created_by;
            $user->password = Hash::make(PasswordGenerator::generate($request->name, $request->email));

            if ($request->hasFile('profile_image')) {
                $user->profile_image = $request->file('profile_image')->store('profile-images', 'public');
            }

            $user->save();
            
            $campaignCreator = new CampaignCreator();
            $campaignCreator->creator_id = $user->id;
            $campaignCreator->campaign_id = $mainUser->campaign_id;
            $campaignCreator->save();

            return response()->json([
                'success' => true,
                'message' => 'User added successfully!',
                'user' => $user
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            if (isset($e->validator->failed()['email']['Unique'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This email address is already registered in the system.',
                    'field' => 'email'
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating user: ' . $e->getMessage()
            ], 500);
        }
    }
}