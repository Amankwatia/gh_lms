<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Assignments - homework, classwork, projects created by teachers
     */
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_subject_id')->constrained('class_subject')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable(); // Instructions
            $table->enum('type', ['homework', 'classwork', 'project'])->default('homework');
            $table->decimal('total_marks', 5, 2)->default(10.00);
            $table->dateTime('due_date');
            $table->boolean('allow_late')->default(false);
            $table->string('attachment_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            
            $table->index(['class_subject_id', 'is_published']);
            $table->index(['due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
