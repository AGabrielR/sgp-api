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
        Schema::create('user_role_event', function (Blueprint $table) {
            $table->foreignUuid('role_uuid')->references('uuid')->on('roles');
            $table->foreignUuid('user_uuid')->references('uuid')->on('users');
            $table->foreignUuid('event_uuid')->references('uuid')->on('events');
            $table->unique(['role_uuid', 'user_uuid', 'event_uuid']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_role_event');
    }
};
