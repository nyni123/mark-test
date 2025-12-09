<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Pusher\Pusher;
use App\Models\ChatRoom;
use Illuminate\Support\Facades\Auth;

class PusherController extends Controller
{
    /**
     * Authenticate Pusher channels
     */
    public function authenticate(Request $request)
    {
        // Check both guards for authentication
        $user = Auth::guard('web')->check() ? Auth::guard('web')->user() 
             : (Auth::guard('campaigns_users')->check() ? Auth::guard('campaigns_users')->user() 
             : null);

        if (!$user) {
            return response('Unauthorized', 401);
        }

        $socketId = $request->input('socket_id');
        $channelName = $request->input('channel_name');

        // Create pusher instance
        $pusher = new \Pusher\Pusher(
            config('broadcasting.connections.pusher.key'),
            config('broadcasting.connections.pusher.secret'),
            config('broadcasting.connections.pusher.app_id'),
            config('broadcasting.connections.pusher.options')
        );

        // Generate auth signature
        try {
            $auth = $pusher->authorizeChannel($channelName, $socketId);
            return response()->json($auth);
        } catch (\Exception $e) {
            \Log::error('Pusher auth error: ' . $e->getMessage());
            return response('Error authenticating', 403);
        }
    }

    /**
     * Authenticate presence channels
     */
    public function authenticatePresence(Request $request)
    {
        $socketId = $request->socket_id;
        $channelName = $request->channel_name;

        $pusher = new Pusher(
            config('broadcasting.connections.pusher.key'),
            config('broadcasting.connections.pusher.secret'),
            config('broadcasting.connections.pusher.app_id'),
            [
                'cluster' => config('broadcasting.connections.pusher.options.cluster'),
                'useTLS' => true
            ]
        );

        // For presence channels
        $presenceData = [
            'user_id' => auth()->id(),
            'user_info' => [
                'name' => auth()->user()->name
            ]
        ];

        $auth = $pusher->authorizePresenceChannel($channelName, $socketId, $presenceData);

        return response()->json($auth);
    }
} 