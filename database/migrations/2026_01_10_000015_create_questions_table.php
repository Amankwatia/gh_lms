<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Questions - quiz/exam questions with multiple types
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            $table->text('question_text');
            $table->enum('type', ['multiple_choice', 'true_false', 'short_answer', 'essay'])->default('multiple_choice');
            $table->json('options')->nullable(); // For MCQ: ["Option A", "Option B", "Option C", "Option D"]
            $table->text('correct_answer')->nullable(); // Index for MCQ, text for others
            $table->decimal('marks', 4, 2)->default(1.00);
            $table->text('explanation')->nullable(); // Answer explanation
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
            
            $table->index(['quiz_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
