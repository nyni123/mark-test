<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('campaigns_users', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_campaign_user_id')->nullable()->after('campaign_id');
            $table->unsignedBigInteger('created_by')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('campaigns_users', function (Blueprint $table) {
            $table->dropColumn('parent_campaign_user_id');
            $table->dropColumn('created_by');
        });
    }

};

