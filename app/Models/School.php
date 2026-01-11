<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    use HasFactory;

    /**
     * Ghana regions for validation
     */
    public const REGIONS = [
        'Greater Accra',
        'Ashanti',
        'Western',
        'Eastern',
        'Central',
        'Northern',
        'Upper East',
        'Upper West',
        'Volta',
        'Bono',
        'Bono East',
        'Ahafo',
        'Western North',
        'Oti',
        'North East',
        'Savannah',
    ];

    protected $fillable = [
        'name',
        'code',
        'address',
        'region',
        'phone',
        'email',
        'logo',
        'motto',
        'is_active',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'settings' => 'array',
        ];
    }

    /**
     * Get academic years for this school.
     */
    public function academicYears(): HasMany
    {
        return $this->hasMany(AcademicYear::class);
    }

    /**
     * Get classes for this school.
     */
    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class);
    }

    /**
     * Get subjects for this school.
     */
    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    /**
     * Get student profiles for this school.
     */
    public function students(): HasMany
    {
        return $this->hasMany(StudentProfile::class);
    }

    /**
     * Get teacher profiles for this school.
     */
    public function teachers(): HasMany
    {
        return $this->hasMany(TeacherProfile::class);
    }

    /**
     * Get announcements for this school.
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    /**
     * Get current academic year.
     */
    public function currentAcademicYear()
    {
        return $this->academicYears()->where('is_current', true)->first();
    }

    /**
     * Scope to get active schools only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
