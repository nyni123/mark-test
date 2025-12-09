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
        Schema::create('deliverable_guideline_creators', function (Blueprint $table) {
            $table->id();
            $table->integer('guideline_id')->unsigned(false);
            $table->unsignedBigInteger('campaign_user_id');
            $table->timestamps();

            // Use a shorter name for the unique constraint
            $table->unique(['guideline_id', 'campaign_user_id'], 'unique_guideline_creator');

            $table->foreign('guideline_id')
                  ->references('id')
                  ->on('deliverable_guidelines')
                  ->onDelete('cascade');

            $table->foreign('campaign_user_id')
                  ->references('id')
                  ->on('campaigns_users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliverable_guideline_creators');
    }
};