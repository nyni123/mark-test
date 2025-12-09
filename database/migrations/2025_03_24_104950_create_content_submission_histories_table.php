<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContentSubmissionHistoriesTable extends Migration
{
    public function up()
    {
        Schema::create('content_submission_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_submission_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['submitted', 'approved', 'changes_requested', 'rejected']);
            $table->text('feedback')->nullable();
            $table->string('file_path')->nullable();
            $table->text('caption')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->string('updated_by_type'); // 'admin' or 'creator'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('content_submission_histories');
    }
}