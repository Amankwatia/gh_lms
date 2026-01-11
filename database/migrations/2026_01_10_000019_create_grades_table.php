<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Grades - terminal/semester grades per subject (Ghana SHS grading system)
     */
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('student_profiles')->onDelete('cascade');
            $table->foreignId('class_subject_id')->constrained('class_subject')->onDelete('cascade');
            $table->foreignId('term_id')->constrained()->onDelete('cascade');
            $table->decimal('class_score', 5, 2)->nullable(); // Continuous assessment (30%)
            $table->decimal('exam_score', 5, 2)->nullable(); // End of term exam (70%)
            $table->decimal('total_score', 5, 2)->nullable(); // Calculated total
            $table->string('grade_letter', 2)->nullable(); // A1, B2, C3, etc.
            $table->text('remarks')->nullable(); // Teacher remarks
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->unique(['student_id', 'class_subject_id', 'term_id']);
            $table->index(['student_id', 'term_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
