<?php

namespace App\Http\Controllers\campaigns;

use App\Http\Controllers\Controller;
use App\Models\Campaigns;
use App\Models\CampaignsUsers;
use App\Models\Deliverable;
use App\Models\DeliverableCreator;
use App\Models\CampaignCreatorFavorite;
use App\Models\ContentSubmission;
use App\Models\CampaignUsers;
use App\Models\CampaignCreator;
use Illuminate\Http\Request;

class CampaignsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('campaign.owner')->only(['editShow', 'updatePost', 'destroy']);
    }

    public function index(Request $request)
    {
        $query = Campaigns::where('created_by', auth()->user()->id);

        if ($request->has('search') && !empty($request->search)) {
            $query->where('campaign_name', 'like', '%' . $request->search . '%');
        }

        $campaigns = $query->paginate(10);

        return view('content.campaigns.index', compact('campaigns'));
    }

    public function createShow()
    {
        $campaignUsers = CampaignsUsers::with('campaign')
            ->get();
        return view('content.campaigns.create');
    }

    public function editShow(string $id)
    {

        $updatecampaign = Campaigns::findOrFail($id);
        $campaignCreatorsIds = CampaignCreator::where('campaign_id', $id)->pluck('creator_id');

        $campaignUsers = CampaignsUsers::whereIn('id', $campaignCreatorsIds)
        ->select('id', 'name', 'email', 'profile_image', 'status')
        ->get();

        $campaigns = Campaigns::where('created_by', auth()->user()->id)->get();
        $allCreators = CampaignsUsers::where('campaign_id', $id)->get();
        $favoriteCreators = CampaignCreatorFavorite::where('favorited_by', auth()->user()->id)->get();

        $favoriteCreatorsList = [];
        foreach($favoriteCreators as $favoriteCreator) {
            $favoriteCreatorsList[] = CampaignsUsers::where('id', $favoriteCreator->campaign_user_id)->get();
        }

        $upcomingDeliverable = Deliverable::where('campaign_id', $id)
        ->where(function($query) {
            $currentDate = now()->format('Y-m-d');
            $currentTime = now()->format('H:i:s');
            
            $query->where('launch_date', '>', $currentDate)
                ->orWhere(function($q) use ($currentDate, $currentTime) {
                    $q->where('launch_date', '=', $currentDate)
                    ->where('launch_time', '>', $currentTime)
                    ->where('status', '!=', 'completed');
                });
        })
        ->where('status', '!=', 'completed')
        ->orderBy('launch_date', 'asc')
        ->orderBy('launch_time', 'asc')
        ->limit(1)
        ->get();

        $latestLateDeliverable = Deliverable::where('campaign_id', $id)
            ->where('status', '!=', 'completed')
            ->where(function($query) {
                $currentDate = now()->format('Y-m-d');
                $currentTime = now()->format('H:i:s');
                
                $query->where('launch_date', '<', $currentDate)
                    ->orWhere(function($q) use ($currentDate, $currentTime) {
                        $q->where('launch_date', '=', $currentDate)
                        ->where('launch_time', '<', $currentTime);
                    });
            })
            ->orderBy('launch_date', 'desc')
            ->orderBy('launch_time', 'desc')
            ->limit(1)
            ->get();

        $deliverables = Deliverable::where('campaign_id', $id)
            ->with('user')
            ->with('deliverableCreators')
            ->with('deliverableGuidelines')
            ->with('deliverableBudgets')
            ->with('contentApprovals')
            ->orderBy('launch_date', 'asc')
            ->orderBy('launch_time', 'asc')
            ->get();

        $contentApprovals = ContentSubmission::whereIn('deliverable_id', $deliverables->pluck('id'))
            ->where('status', 'pending')
            ->get();

        return view('content.campaigns.edit', compact('updatecampaign', 'campaignUsers', 'deliverables', 'campaigns', 'upcomingDeliverable', 'favoriteCreators', 'latestLateDeliverable', 'favoriteCreatorsList', 'contentApprovals'));
    }

    public function updatePost(Request $request, $id)
    {
        $request->validate([
            'campaign_name' => 'required|string|max:255',
        ]);

        $campaign = Campaigns::findOrFail($id);
        $campaign->campaign_name = $request->input('campaign_name');
        $campaign->save();

        return response()->json(['success' => true, 'campaign_id' => $campaign->id, 'campaign_name' => $campaign->campaign_name]);
    }



    public function create(Request $request)
    {
        $campaign = new Campaigns();
        $campaign->campaign_name = $request->input('campaign_name');
        $campaign->created_by = auth()->user()->id;
        $campaign->save();

        // Store campaign ID in session
        session(['campaign' => $campaign->id]);

        return response()->json(['success' => true, 'campaign_id' => $campaign->id]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:campaigns,id',
            'campaign_name' => 'required|string|max:255',
        ]);

        $campaign = Campaigns::find($request->id);
        $campaign->update(['campaign_name' => $request->campaign_name]);

        // Store campaign ID in session
        session(['campaign' => $campaign->id]); 

        return response()->json(['success' => true]);
    }

    public function updateLaunchDate(Request $request)
    {
        try {
            $validated = $request->validate([
                'campaign_id' => 'required|exists:campaigns,id',
                'launch_date' => 'required|date',
            ]);

            $campaign = Campaigns::findOrFail($validated['campaign_id']);
            $campaign->launch_date = $validated['launch_date'];
            $campaign->save();

            return response()->json([
                'success' => true,
                'message' => 'Launch date updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update launch date: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        $campaign = Campaigns::findOrFail($id);

        foreach ($campaign->users as $user) {
            if ($user->profile_image && file_exists(storage_path('app/public/' . $user->profile_image))) {

                unlink(storage_path('app/public/' . $user->profile_image));
            }
        }

        $campaign->users()->delete();

        $campaign->delete();

        return redirect()->back()->with('success', 'Campaign and its users deleted successfully');
    }

    public function search(Request $request)
    {
        $query = Campaigns::query();

        if ($search = $request->input('search')) {
            $query->where('campaign_name', 'like', '%' . $search . '%');
        }

        // Get all matching results without pagination
        $campaigns = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $campaigns,
            'count' => $campaigns->count()
        ]);
    }
}