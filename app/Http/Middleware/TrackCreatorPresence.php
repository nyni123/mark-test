<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Events\UserPresenceChanged;

class TrackCreatorPresence
{
    public function handle(Request $request, Closure $next)
    {
        // Execute the request
        $response = $next($request);

        if (auth()->guard('campaigns_users')->check()) {
            $creator = auth()->guard('campaigns_users')->user();
            
            // Always update last_seen_at on any request
            $creator->update([
                'last_seen_at' => now()
            ]);

            // Update status on login/logout
            if ($request->is('creator/login')) {
                $creator->updateOnlineStatus('online');
                event(new UserPresenceChanged($creator->id, 'online'));
            } elseif ($request->is('creator/logout')) {
                $creator->updateOnlineStatus('offline');
                event(new UserPresenceChanged($creator->id, 'offline'));
            }
        }

        return $response;
    }
}