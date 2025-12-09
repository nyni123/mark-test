<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Main broadcasting routes for web users
        Broadcast::routes(['middleware' => ['web', 'auth:web,campaigns_users']]);
        
        // Additional routes for campaigns_users
        Broadcast::routes([
            'middleware' => ['web', 'auth:campaigns_users'],
            'prefix' => 'broadcasting',
            'as' => 'broadcasting.'
        ]);

        require base_path('routes/channels.php');
    }
}
