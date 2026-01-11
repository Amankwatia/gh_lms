<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    /**
     * Quiz type constants
     */
    public const TYPE_QUIZ = 'quiz';
    public const TYPE_TEST = 'test';
    public const TYPE_EXAM = 'exam';

    protected $fillable = [
        'class_subject_id',
        'teacher_id',
        'title',
        'description',
        'type',
        'total_marks',
        'duration_minutes',
        'start_time',
        'end_time',
        'attempts_allowed',
        'shuffle_questions',
        'show_results',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'total_marks' => 'decimal:2',
            'duration_minutes' => 'integer',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'attempts_allowed' => 'integer',
            'shuffle_questions' => 'boolean',
            'show_results' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Get the class subject this quiz belongs to.
     */
    public function classSubject(): BelongsTo
    {
        return $this->belongsTo(ClassSubject::class);
    }

    /**
     * Get the teacher who created this quiz.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get questions for this quiz.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    /**
     * Get attempts for this quiz.
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Check if the quiz is currently available.
     */
    public function isAvailable(): bool
    {
        $now = now();
        return $this->is_published && 
               $now->isAfter($this->start_time) && 
               $now->isBefore($this->end_time);
    }

    /**
     * Check if the quiz hasn't started yet.
     */
    public function isPending(): bool
    {
        return now()->isBefore($this->start_time);
    }

    /**
     * Check if the quiz has ended.
     */
    public function hasEnded(): bool
    {
        return now()->isAfter($this->end_time);
    }

    /**
     * Get the question count.
     */
    public function getQuestionCountAttribute(): int
    {
        return $this->questions()->count();
    }

    /**
     * Calculate total marks from questions.
     */
    public function calculateTotalMarks(): float
    {
        return $this->questions()->sum('marks');
    }

    /**
     * Get formatted duration.
     */
    public function getDurationFormattedAttribute(): string
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0) {
            return $minutes > 0 
                ? "{$hours}h {$minutes}m" 
                : "{$hours}h";
        }

        return "{$minutes} minutes";
    }

    /**
     * Check if a student can take another attempt.
     */
    public function canAttempt(StudentProfile $student): bool
    {
        if (!$this->isAvailable()) {
            return false;
        }

        $attemptCount = $this->attempts()
            ->where('student_id', $student->id)
            ->count();

        return $attemptCount < $this->attempts_allowed;
    }

    /**
     * Get questions in random order if shuffle is enabled.
     */
    public function getQuestionsForAttempt()
    {
        $questions = $this->questions;
        
        return $this->shuffle_questions ? $questions->shuffle() : $questions;
    }

    /**
     * Scope to get published quizzes.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to get available quizzes.
     */
    public function scopeAvailable($query)
    {
        $now = now();
        return $query->where('is_published', true)
            ->where('start_time', '<=', $now)
            ->where('end_time', '>=', $now);
    }

    /**
     * Scope to get upcoming quizzes.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>', now());
    }
}
