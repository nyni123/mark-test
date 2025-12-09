<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */

    protected function redirectTo(Request $request): ?string
    {
        $isAdmin = Auth::guard('web')->check() && 
                  Str::endsWith(Auth::guard('web')->user()->email ?? '', '@creatorspilot.com');
        $isCreator = Auth::guard('campaigns_users')->check();

        if (!$isAdmin && !$isCreator) {
            if ($request->is('creator*') || $request->is('chat*')) {
                return route('creator.login');
            }
            return route('login');
        }

        return null;
    }
}
