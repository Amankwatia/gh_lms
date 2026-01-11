<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    /**
     * Common Ghana SHS subjects
     */
    public const CORE_SUBJECTS = [
        'English Language',
        'Mathematics (Core)',
        'Integrated Science',
        'Social Studies',
    ];

    protected $fillable = [
        'school_id',
        'name',
        'code',
        'description',
        'credit_hours',
        'is_elective',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'credit_hours' => 'integer',
            'is_elective' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the school this subject belongs to.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get class subjects for this subject.
     */
    public function classSubjects(): HasMany
    {
        return $this->hasMany(ClassSubject::class);
    }

    /**
     * Get classes that have this subject.
     */
    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'class_subject', 'subject_id', 'class_id')
            ->withPivot('teacher_id', 'academic_year_id')
            ->withTimestamps();
    }

    /**
     * Get learning materials for this subject.
     */
    public function learningMaterials(): HasMany
    {
        return $this->hasMany(LearningMaterial::class);
    }

    /**
     * Scope to get active subjects only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get core subjects only.
     */
    public function scopeCore($query)
    {
        return $query->where('is_elective', false);
    }

    /**
     * Scope to get elective subjects only.
     */
    public function scopeElective($query)
    {
        return $query->where('is_elective', true);
    }
}
