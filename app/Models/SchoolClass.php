<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * SchoolClass model - named to avoid conflict with PHP reserved word 'Class'
 * Maps to the 'classes' database table
 */
class SchoolClass extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'classes';

    /**
     * Ghana SHS form levels
     */
    public const LEVEL_FORM_1 = 'Form 1';
    public const LEVEL_FORM_2 = 'Form 2';
    public const LEVEL_FORM_3 = 'Form 3';

    /**
     * Common streams in Ghana SHS
     */
    public const STREAMS = [
        'General Science',
        'General Arts',
        'Business',
        'Visual Arts',
        'Home Economics',
        'Agricultural Science',
        'Technical',
    ];

    protected $fillable = [
        'school_id',
        'name',
        'level',
        'stream',
        'capacity',
        'room',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the school this class belongs to.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get class subjects for this class.
     */
    public function classSubjects(): HasMany
    {
        return $this->hasMany(ClassSubject::class, 'class_id');
    }

    /**
     * Get subjects for this class through pivot.
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'class_subject', 'class_id', 'subject_id')
            ->withPivot('teacher_id', 'academic_year_id')
            ->withTimestamps();
    }

    /**
     * Get students enrolled in this class.
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(StudentProfile::class, 'class_student', 'class_id', 'student_id')
            ->withPivot('academic_year_id', 'enrolled_at', 'status')
            ->withTimestamps();
    }

    /**
     * Get class student records.
     */
    public function classStudents(): HasMany
    {
        return $this->hasMany(ClassStudent::class, 'class_id');
    }

    /**
     * Get attendance records for this class.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'class_id');
    }

    /**
     * Get learning materials for this class.
     */
    public function learningMaterials(): HasMany
    {
        return $this->hasMany(LearningMaterial::class, 'class_id');
    }

    /**
     * Get announcements for this class.
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'target_class_id');
    }

    /**
     * Get current student count.
     */
    public function getCurrentStudentCountAttribute(): int
    {
        return $this->classStudents()
            ->whereHas('academicYear', fn($q) => $q->where('is_current', true))
            ->where('status', 'active')
            ->count();
    }

    /**
     * Check if class is at capacity.
     */
    public function isAtCapacity(): bool
    {
        return $this->current_student_count >= $this->capacity;
    }

    /**
     * Scope to get active classes only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by level.
     */
    public function scopeLevel($query, string $level)
    {
        return $query->where('level', $level);
    }
}
