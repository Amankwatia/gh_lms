<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Grade model - Implements Ghana SHS grading system
 * Class Score (30%) + Exam Score (70%) = Total (100%)
 */
class Grade extends Model
{
    use HasFactory;

    /**
     * Ghana SHS Grading Scale
     */
    public const GRADING_SCALE = [
        ['min' => 80, 'max' => 100, 'grade' => 'A1', 'interpretation' => 'Excellent'],
        ['min' => 75, 'max' => 79, 'grade' => 'B2', 'interpretation' => 'Very Good'],
        ['min' => 70, 'max' => 74, 'grade' => 'B3', 'interpretation' => 'Good'],
        ['min' => 65, 'max' => 69, 'grade' => 'C4', 'interpretation' => 'Credit'],
        ['min' => 60, 'max' => 64, 'grade' => 'C5', 'interpretation' => 'Credit'],
        ['min' => 55, 'max' => 59, 'grade' => 'C6', 'interpretation' => 'Credit'],
        ['min' => 50, 'max' => 54, 'grade' => 'D7', 'interpretation' => 'Pass'],
        ['min' => 45, 'max' => 49, 'grade' => 'E8', 'interpretation' => 'Pass'],
        ['min' => 0, 'max' => 44, 'grade' => 'F9', 'interpretation' => 'Fail'],
    ];

    /**
     * Class score weight (30%)
     */
    public const CLASS_SCORE_WEIGHT = 0.30;

    /**
     * Exam score weight (70%)
     */
    public const EXAM_SCORE_WEIGHT = 0.70;

    protected $fillable = [
        'student_id',
        'class_subject_id',
        'term_id',
        'class_score',
        'exam_score',
        'total_score',
        'grade_letter',
        'remarks',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'class_score' => 'decimal:2',
            'exam_score' => 'decimal:2',
            'total_score' => 'decimal:2',
        ];
    }

    /**
     * Get the student.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    /**
     * Get the class subject.
     */
    public function classSubject(): BelongsTo
    {
        return $this->belongsTo(ClassSubject::class);
    }

    /**
     * Get the term.
     */
    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    /**
     * Get the recorder.
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Calculate and set total score and grade letter.
     */
    public function calculateTotal(): void
    {
        // Calculate weighted total
        $classContribution = ($this->class_score ?? 0) * self::CLASS_SCORE_WEIGHT;
        $examContribution = ($this->exam_score ?? 0) * self::EXAM_SCORE_WEIGHT;
        
        $this->total_score = round($classContribution + $examContribution, 2);
        $this->grade_letter = self::getGradeLetter($this->total_score);
    }

    /**
     * Get grade letter from score.
     */
    public static function getGradeLetter(float $score): string
    {
        foreach (self::GRADING_SCALE as $scale) {
            if ($score >= $scale['min'] && $score <= $scale['max']) {
                return $scale['grade'];
            }
        }

        return 'F9';
    }

    /**
     * Get grade interpretation.
     */
    public static function getInterpretation(string $grade): string
    {
        foreach (self::GRADING_SCALE as $scale) {
            if ($scale['grade'] === $grade) {
                return $scale['interpretation'];
            }
        }

        return 'Fail';
    }

    /**
     * Get grade interpretation for this grade.
     */
    public function getInterpretationAttribute(): string
    {
        return self::getInterpretation($this->grade_letter ?? 'F9');
    }

    /**
     * Check if this is a passing grade.
     */
    public function isPassing(): bool
    {
        return !in_array($this->grade_letter, ['F9']);
    }

    /**
     * Get grade color for UI.
     */
    public function getGradeColorAttribute(): string
    {
        return match($this->grade_letter) {
            'A1' => 'green',
            'B2', 'B3' => 'blue',
            'C4', 'C5', 'C6' => 'yellow',
            'D7', 'E8' => 'orange',
            'F9' => 'red',
            default => 'gray',
        };
    }

    /**
     * Auto-save hook to calculate totals.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($grade) {
            $grade->calculateTotal();
        });
    }
}
