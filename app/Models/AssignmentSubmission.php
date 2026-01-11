<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'student_id',
        'content',
        'file_path',
        'submitted_at',
        'is_late',
        'marks_obtained',
        'feedback',
        'graded_by',
        'graded_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'graded_at' => 'datetime',
            'is_late' => 'boolean',
            'marks_obtained' => 'decimal:2',
        ];
    }

    /**
     * Get the assignment this submission belongs to.
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * Get the student who submitted.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    /**
     * Get the teacher who graded this submission.
     */
    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    /**
     * Check if this submission has been graded.
     */
    public function isGraded(): bool
    {
        return $this->marks_obtained !== null;
    }

    /**
     * Calculate percentage score.
     */
    public function getPercentageAttribute(): ?float
    {
        if (!$this->isGraded() || $this->assignment->total_marks == 0) {
            return null;
        }

        return round(($this->marks_obtained / $this->assignment->total_marks) * 100, 2);
    }

    /**
     * Grade the submission.
     */
    public function grade(float $marks, ?string $feedback, int $graderId): void
    {
        $this->update([
            'marks_obtained' => $marks,
            'feedback' => $feedback,
            'graded_by' => $graderId,
            'graded_at' => now(),
        ]);
    }

    /**
     * Submit the assignment.
     */
    public function submit(?string $content = null, ?string $filePath = null): void
    {
        $assignment = $this->assignment;
        
        $this->update([
            'content' => $content,
            'file_path' => $filePath,
            'submitted_at' => now(),
            'is_late' => $assignment->isPastDue(),
        ]);
    }

    /**
     * Scope to get graded submissions.
     */
    public function scopeGraded($query)
    {
        return $query->whereNotNull('marks_obtained');
    }

    /**
     * Scope to get ungraded submissions.
     */
    public function scopeUngraded($query)
    {
        return $query->whereNull('marks_obtained');
    }

    /**
     * Scope to get submitted only.
     */
    public function scopeSubmitted($query)
    {
        return $query->whereNotNull('submitted_at');
    }
}
