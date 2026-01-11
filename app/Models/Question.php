<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    /**
     * Question type constants
     */
    public const TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    public const TYPE_TRUE_FALSE = 'true_false';
    public const TYPE_SHORT_ANSWER = 'short_answer';
    public const TYPE_ESSAY = 'essay';

    protected $fillable = [
        'quiz_id',
        'question_text',
        'type',
        'options',
        'correct_answer',
        'marks',
        'explanation',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'marks' => 'decimal:2',
            'order' => 'integer',
        ];
    }

    /**
     * Get the quiz this question belongs to.
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get responses for this question.
     */
    public function responses(): HasMany
    {
        return $this->hasMany(QuestionResponse::class);
    }

    /**
     * Check if this question type can be auto-graded.
     */
    public function isAutoGradable(): bool
    {
        return in_array($this->type, [
            self::TYPE_MULTIPLE_CHOICE,
            self::TYPE_TRUE_FALSE,
        ]);
    }

    /**
     * Check if a response is correct (for auto-gradable questions).
     */
    public function checkAnswer(string $response): bool
    {
        if (!$this->isAutoGradable()) {
            return false;
        }

        // Normalize both strings for comparison
        $normalizedResponse = strtolower(trim($response));
        $normalizedCorrect = strtolower(trim($this->correct_answer));

        return $normalizedResponse === $normalizedCorrect;
    }

    /**
     * Get formatted options for multiple choice questions.
     * Returns array with labels like ['A' => 'Option text', 'B' => 'Option text']
     */
    public function getFormattedOptionsAttribute(): array
    {
        if (!$this->options || $this->type !== self::TYPE_MULTIPLE_CHOICE) {
            return [];
        }

        $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
        $formatted = [];

        foreach ($this->options as $index => $option) {
            if (isset($labels[$index])) {
                $formatted[$labels[$index]] = $option;
            }
        }

        return $formatted;
    }

    /**
     * Get true/false options.
     */
    public static function getTrueFalseOptions(): array
    {
        return [
            'true' => 'True',
            'false' => 'False',
        ];
    }
}
