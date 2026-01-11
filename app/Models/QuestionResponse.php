<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_attempt_id',
        'question_id',
        'response',
        'is_correct',
        'marks_obtained',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'marks_obtained' => 'decimal:2',
        ];
    }

    /**
     * Get the quiz attempt.
     */
    public function quizAttempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class);
    }

    /**
     * Get the question.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Check if this response has been graded.
     */
    public function isGraded(): bool
    {
        return $this->marks_obtained !== null;
    }

    /**
     * Grade this response manually.
     */
    public function grade(float $marks, bool $isCorrect): void
    {
        $this->update([
            'marks_obtained' => $marks,
            'is_correct' => $isCorrect,
        ]);
    }
}
