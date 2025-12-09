<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContentSubmissionsTable extends Migration
{
    public function up()
    {
        Schema::create('content_submissions', function (Blueprint $table) {
            $table->id();
            $table->integer('deliverable_id');
            $table->foreignId('creator_id')->references('id')->on('campaigns_users')->onDelete('cascade');
            $table->string('file_path')->nullable();
            $table->string('file_type'); // 'image', 'video', 'text'
            $table->text('caption')->nullable();
            $table->enum('status', ['pending', 'approved', 'changes_requested', 'rejected'])->default('pending');
            $table->text('feedback')->nullable();
            $table->timestamps();
            
            // Add foreign key separately after table creation
            $table->foreign('deliverable_id')->references('id')->on('deliverables')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('content_submissions');
    }
}