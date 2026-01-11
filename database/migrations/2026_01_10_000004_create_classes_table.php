<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Classes table - stores class/form information (Form 1, 2, 3 with streams)
     */
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Form 1A", "Form 2 Science"
            $table->enum('level', ['Form 1', 'Form 2', 'Form 3']);
            $table->string('stream')->nullable(); // Science, Arts, Business, General Arts, etc.
            $table->unsignedInteger('capacity')->default(40);
            $table->string('room')->nullable(); // Classroom location
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['school_id', 'is_active']);
            $table->index('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
