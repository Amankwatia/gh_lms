<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeacherProfile extends Model
{
    use HasFactory;

    /**
     * Employment types
     */
    public const TYPE_FULL_TIME = 'full_time';
    public const TYPE_PART_TIME = 'part_time';
    public const TYPE_CONTRACT = 'contract';

    protected $fillable = [
        'user_id',
        'school_id',
        'staff_id_number',
        'qualification',
        'specialization',
        'date_joined',
        'employment_type',
    ];

    protected function casts(): array
    {
        return [
            'date_joined' => 'date',
        ];
    }

    /**
     * Get the user account for this teacher.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the school this teacher belongs to.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get class subjects taught by this teacher.
     */
    public function classSubjects(): HasMany
    {
        return $this->hasMany(ClassSubject::class, 'teacher_id', 'user_id');
    }

    /**
     * Get subjects taught by this teacher.
     */
    public function getSubjectsTaughtAttribute()
    {
        return Subject::whereHas('classSubjects', function ($query) {
            $query->where('teacher_id', $this->user_id);
        })->distinct()->get();
    }

    /**
     * Get classes taught by this teacher.
     */
    public function getClassesTaughtAttribute()
    {
        return SchoolClass::whereHas('classSubjects', function ($query) {
            $query->where('teacher_id', $this->user_id);
        })->distinct()->get();
    }

    /**
     * Get years of service.
     */
    public function getYearsOfServiceAttribute(): ?int
    {
        return $this->date_joined ? $this->date_joined->diffInYears(now()) : null;
    }
}
