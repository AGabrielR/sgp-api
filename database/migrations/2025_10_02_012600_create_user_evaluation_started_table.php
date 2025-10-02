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
        Schema::create('user_evaluation_started', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_uuid')->references('uuid')->on('users');
            $table->foreignUuid('project_uuid')->references('uuid')->on('projects');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_evaluation_started');
    }
};
