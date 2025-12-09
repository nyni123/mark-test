<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Campaigns;

class CheckCampaignOwnership
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $campaignId = $request->route('id');
        
        if (!$campaignId) {
            return $next($request);
        }

        $campaign = Campaigns::find($campaignId);
        
        if (!$campaign || $campaign->created_by != auth()->id()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to access this campaign',
                    'redirect_url' => route('campaigns.index')
                ], 403);
            }
            
            return redirect()->route('campaigns.index')->with('error', 'You are not authorized to access this campaign');
        }

        return $next($request);
    }
} 