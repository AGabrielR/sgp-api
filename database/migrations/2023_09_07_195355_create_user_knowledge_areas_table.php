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
        Schema::create('user_knowledge_areas', function (Blueprint $table) {
            $table->foreignIdFor(KnowledgeArea::class, 'knowledge_area_id');
            $table->foreignUuid('user_uuid')->references('uuid')->on('users');
            $table->primary(['knowledge_area_id', 'user_uuid']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_knowledge_areas');
    }
};
