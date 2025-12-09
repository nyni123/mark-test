<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliverableCreatorTable extends Migration
{
    public function up()
    {
        Schema::create('deliverable_creator', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deliverable_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('deliverable_creator');
    }
} 
