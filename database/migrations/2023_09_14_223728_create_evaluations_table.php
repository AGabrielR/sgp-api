<?php

use App\Models\Criterion;
use App\Models\SubCriterion;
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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->uuid()->primary();
            $table->foreignIdFor(Criterion::class, 'criterion_id');
            $table->foreignIdFor(SubCriterion::class, 'sub_criterion_id');
            $table->unsignedDecimal('score', 4, 2);
            $table->boolean('active');

            $table->foreignUuid('created_by')->references('uuid')->on('users');
            $table->foreignUuid('updated_by')->references('uuid')->on('users');
            $table->foreignUuid('deleted_by')->references('uuid')->on('users');

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['created_by', 'sub_criterion_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};





