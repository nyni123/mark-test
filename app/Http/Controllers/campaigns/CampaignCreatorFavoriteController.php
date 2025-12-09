<?php

namespace App\Http\Controllers\campaigns;

use App\Http\Controllers\Controller;
use App\Models\CampaignCreatorFavorite;
use App\Models\CampaignsUsers;
use App\Models\Campaigns;
use App\Models\CampaignCreator;
use Illuminate\Http\Request;

class CampaignCreatorFavoriteController extends Controller
{
    public function toggle(Request $request, $creatorId)
    {
        try {
            $campaignId = $request->input('campaign_id');
            
            $favorite = CampaignCreatorFavorite::where([
                'campaign_user_id' => $creatorId,
                'campaign_id' => $campaignId,
                'favorited_by' => auth()->id()
            ])->first();

            if ($favorite) {
                $favorite->delete();
                $isFavorite = false;
            } else {
                CampaignCreatorFavorite::create([
                    'campaign_user_id' => $creatorId,
                    'campaign_id' => $campaignId,
                    'favorited_by' => auth()->id()
                ]);
                $isFavorite = true;
            }

            return response()->json([
                'success' => true,
                'is_favorite' => $isFavorite,
                'message' => $isFavorite ? 'Successfully added to favorites' : 'Successfully removed from favorites'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating favorite status'
            ], 500);
        }
    }

    public function getFavorites()
    {
        $favorites = CampaignCreatorFavorite::where('favorited_by', auth()->id())
            ->with('campaignUser')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $favorites
        ]);
    }

    public function delete($creatorId)
    {
        if (!$creatorId) {
            return response()->json(['success' => false, 'message' => 'Invalid ID'], 400);
        }

        $favorite = CampaignCreatorFavorite::where('campaign_user_id', $creatorId)->first();
        if (!$favorite) {
            return response()->json(['success' => false, 'message' => 'Favorite not found'], 404);
        }
        $favorite->delete();

        return response()->json(['success' => true, 'message' => 'Creator deleted successfully!']);
    }

    public function index(Request $request)
    {
        $query = CampaignsUsers::whereIn('id', function($query) {
            $query->select('campaign_user_id')
                  ->from('campaign_creator_favorites')
                  ->where('favorited_by', auth()->id());
        });

        $campaigns = Campaigns::where('created_by', auth()->id())->get();

        $campaignCreatorsIds = CampaignCreator::pluck('creator_id')->toArray();


        $campaignsUsers = CampaignsUsers::whereIn('id', $campaignCreatorsIds)
            ->get();
        $savedCreators = $query->paginate(10);

        if ($request->ajax()) {
            return view('content.saved_creators.index', compact('savedCreators', 'campaigns', 'campaignsUsers'))->render();
        }

        return view('content.saved_creators.index', compact('savedCreators', 'campaigns', 'campaignsUsers'));
    }

    public function search(Request $request)
    {
        $query = CampaignsUsers::whereIn('id', function($query) {
            $query->select('campaign_user_id')
                ->from('campaign_creator_favorites')
                ->where('favorited_by', auth()->id());
        });

        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Get all matching results without pagination
        $savedCreators = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $savedCreators,
            'count' => $savedCreators->count()
        ]);
    }
    
    public function addCreatorToCampaign(Request $request)
    {
        try {
            $request->validate([
                'creator_id' => 'required|exists:campaigns_users,id',
                'campaign_id' => 'required|exists:campaigns,id',
            ]);
            
            $existingCreator = CampaignCreator::where('campaign_id', $request->campaign_id)
                ->where('creator_id', $request->creator_id)
                ->first();
             

            if ($existingCreator) {
                return response()->json([
                    'success' => false,
                    'message' => 'This creator is already added to the selected campaign.'
                ]);
            }
            
            $campaignUser = new CampaignCreator();
            $campaignUser->campaign_id = $request->campaign_id;
            $campaignUser->creator_id = $request->creator_id;
            $campaignUser->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Creator successfully added to campaign.'
            ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
                'message' => 'Error adding creator to campaign: ' . $e->getMessage()
            ]);
        }
    }

    public function getRelationships()
    {
        $relationships = CampaignCreator::all()->map(function($relation) {
            return [
                'creator_id' => $relation->creator_id,
                'campaign_id' => $relation->campaign_id
            ];
        });
        
        return response()->json([
            'success' => true,
            'relationships' => $relationships
        ]);
    }
}