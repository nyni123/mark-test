<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create the pivot table for many-to-many relationship
        Schema::create('campaign_creator', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campaign_id');
            $table->unsignedBigInteger('creator_id');
            $table->boolean('completed')->default(false);
            $table->timestamps();
            
            $table->foreign('campaign_id')->references('id')->on('campaigns')->onDelete('cascade');
            $table->foreign('creator_id')->references('id')->on('campaigns_users')->onDelete('cascade');
            
            $table->unique(['campaign_id', 'creator_id']);
        });

        // Add is_completed column to campaigns table
        Schema::table('campaigns', callback: function (Blueprint $table) {
            $table->boolean('is_completed')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the added columns
        Schema::table('campaigns', callback: function (Blueprint $table) {
            $table->dropColumn('is_completed');
        });

        // Drop the pivot table
        Schema::dropIfExists('campaign_creator');
    }
};
