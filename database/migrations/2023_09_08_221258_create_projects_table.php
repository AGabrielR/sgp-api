<?php

use App\Models\KnowledgeArea;
use App\Models\ProjectCategory;
use App\Models\ProjectTeachingLevel;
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
        Schema::create('projects', function (Blueprint $table) {
            $table->uuid()->primary();
            $table->string('project_code');
            $table->string('title');
            $table->string('institution');
            $table->foreignUuid('advisor_professor_uuid')->references('uuid')->on('users');
            $table->foreignUuid('co_advisor_professor_uuid')->references('uuid')->on('users');
            $table->json('students_name');
            $table->foreignUuid('event_uuid')->references('uuid')->on('events');
            $table->foreignIdFor(KnowledgeArea::class, 'knowledge_area_id');
            $table->foreignIdFor(ProjectTeachingLevel::class, 'project_teaching_level_id');
            $table->foreignIdFor(ProjectCategory::class, 'project_category_id');

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['project_code', 'event_uuid']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
