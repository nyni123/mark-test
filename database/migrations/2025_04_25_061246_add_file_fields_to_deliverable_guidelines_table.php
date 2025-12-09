<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('deliverable_guidelines', function (Blueprint $table) {
            $table->string('file')->nullable()->after('type');
            $table->string('file_type')->nullable()->after('file');
        });
    }

    public function down(): void
    {
        Schema::table('deliverable_guidelines', function (Blueprint $table) {
            $table->dropColumn(['file', 'file_type']);
        });
    }
};