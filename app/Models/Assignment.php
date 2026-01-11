<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    use HasFactory;

    /**
     * Assignment type constants
     */
    public const TYPE_HOMEWORK = 'homework';
    public const TYPE_CLASSWORK = 'classwork';
    public const TYPE_PROJECT = 'project';

    protected $fillable = [
        'class_subject_id',
        'teacher_id',
        'title',
        'description',
        'type',
        'total_marks',
        'due_date',
        'allow_late',
        'attachment_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'total_marks' => 'decimal:2',
            'due_date' => 'datetime',
            'allow_late' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Get the class subject this assignment belongs to.
     */
    public function classSubject(): BelongsTo
    {
        return $this->belongsTo(ClassSubject::class);
    }

    /**
     * Get the teacher who created this assignment.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get submissions for this assignment.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    /**
     * Check if the assignment is past due.
     */
    public function isPastDue(): bool
    {
        return now()->isAfter($this->due_date);
    }

    /**
     * Check if submission is allowed (either not past due, or late allowed).
     */
    public function canSubmit(): bool
    {
        return !$this->isPastDue() || $this->allow_late;
    }

    /**
     * Get the number of submissions.
     */
    public function getSubmissionCountAttribute(): int
    {
        return $this->submissions()->count();
    }

    /**
     * Get the number of graded submissions.
     */
    public function getGradedCountAttribute(): int
    {
        return $this->submissions()->whereNotNull('marks_obtained')->count();
    }

    /**
     * Calculate average score.
     */
    public function getAverageScoreAttribute(): ?float
    {
        $avg = $this->submissions()->whereNotNull('marks_obtained')->avg('marks_obtained');
        return $avg ? round($avg, 2) : null;
    }

    /**
     * Publish the assignment.
     */
    public function publish(): void
    {
        $this->update(['is_published' => true]);
    }

    /**
     * Scope to get published assignments only.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to get upcoming/active assignments.
     */
    public function scopeActive($query)
    {
        return $query->where('due_date', '>=', now());
    }

    /**
     * Scope to get past due assignments.
     */
    public function scopePastDue($query)
    {
        return $query->where('due_date', '<', now());
    }
}
