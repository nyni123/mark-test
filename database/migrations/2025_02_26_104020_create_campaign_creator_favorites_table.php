<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampaignCreatorFavoritesTable extends Migration
{
    public function up()
    {
        Schema::create('campaign_creator_favorites', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campaign_id');
            $table->unsignedBigInteger('campaign_user_id');
            $table->unsignedBigInteger('favorited_by');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('campaign_id')->references('id')->on('campaigns')->onDelete('cascade');
            $table->foreign('campaign_user_id')->references('id')->on('campaigns_users')->onDelete('cascade');
            $table->foreign('favorited_by')->references('id')->on('users')->onDelete('cascade');

            // Unique constraint to prevent duplicate favorites
            $table->unique(['campaign_id', 'campaign_user_id', 'favorited_by'], 'unique_campaign_creator_favorite');
        });
    }

    public function down()
    {
        Schema::dropIfExists('campaign_creator_favorites');
    }
} 