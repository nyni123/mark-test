<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handlePusherWebhook(Request $request)
    {
        Log::info('Pusher webhook received', [
            'events' => $request->all()
        ]);

        return response()->json(['success' => true]);
    }
} 