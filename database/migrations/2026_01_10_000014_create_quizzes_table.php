<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Quizzes - online quizzes, tests, and examinations
     */
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_subject_id')->constrained('class_subject')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable(); // Instructions
            $table->enum('type', ['quiz', 'test', 'exam'])->default('quiz');
            $table->decimal('total_marks', 5, 2)->default(10.00);
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->unsignedTinyInteger('attempts_allowed')->default(1);
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('show_results')->default(true); // Show results to students after completion
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            
            $table->index(['class_subject_id', 'is_published']);
            $table->index(['start_time', 'end_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
