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
        Schema::create('roles', function (Blueprint $table) {
            $table->uuid()->primary();
            $table->string('name')->nullable(false)->unique();
            $table->string('searchable')->nullable(false)->unique();
            $table->integer('level')->nullable(false);
            $table->boolean('is_admin')->nullable(false);
            $table->boolean('is_evaluator')->nullable(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
