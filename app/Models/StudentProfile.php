<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_id',
        'student_id_number',
        'admission_date',
        'date_of_birth',
        'gender',
        'guardian_name',
        'guardian_phone',
        'address',
        'medical_info',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
            'date_of_birth' => 'date',
            'medical_info' => 'encrypted', // Encrypt sensitive medical data
        ];
    }

    /**
     * Get the user account for this student.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the school this student belongs to.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get classes this student is enrolled in.
     */
    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'class_student', 'student_id', 'class_id')
            ->withPivot('academic_year_id', 'enrolled_at', 'status')
            ->withTimestamps();
    }

    /**
     * Get class enrollments.
     */
    public function classEnrollments(): HasMany
    {
        return $this->hasMany(ClassStudent::class, 'student_id');
    }

    /**
     * Get parents of this student.
     */
    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'parent_student', 'student_id', 'parent_id')
            ->withPivot('relationship', 'is_primary')
            ->withTimestamps();
    }

    /**
     * Get assignment submissions.
     */
    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'student_id');
    }

    /**
     * Get quiz attempts.
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class, 'student_id');
    }

    /**
     * Get attendance records.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    /**
     * Get grades.
     */
    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'student_id');
    }

    /**
     * Get current class enrollment.
     */
    public function getCurrentClassAttribute()
    {
        return $this->classes()
            ->whereHas('classStudents', function ($query) {
                $query->whereHas('academicYear', fn($q) => $q->where('is_current', true))
                    ->where('status', 'active');
            })
            ->first();
    }

    /**
     * Get the student's age.
     */
    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    /**
     * Get primary parent/guardian.
     */
    public function getPrimaryParentAttribute()
    {
        return $this->parents()->wherePivot('is_primary', true)->first();
    }
}
