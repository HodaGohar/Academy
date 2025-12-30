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
        Schema::create('content_open_questions', function (Blueprint $table) {
            $table->id();
            $table->longText('question');
            $table->longText('correct_answer');
            $table->enum('type', \App\Models\Lesson::$types)->default(\App\Models\Lesson::TYPE_OPEN_QUESTION);
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_open_questions');
    }
};
