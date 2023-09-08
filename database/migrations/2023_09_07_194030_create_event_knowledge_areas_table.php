<?php

use App\Models\KnowledgeArea;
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
        Schema::create('event_knowledge_areas', function (Blueprint $table) {
            $table->foreignUuid('event_uuid')->references('uuid')->on('events');
            $table->foreignIdFor(KnowledgeArea::class, 'knowledge_area_id');
            $table->integer('minimum_evaluations')->default(3);
            $table->primary(['event_uuid', 'knowledge_area_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_knowledge_areas');
    }
};
