<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    /**
     * Target audience constants
     */
    public const AUDIENCE_ALL = 'all';
    public const AUDIENCE_TEACHERS = 'teachers';
    public const AUDIENCE_STUDENTS = 'students';
    public const AUDIENCE_PARENTS = 'parents';

    /**
     * Priority constants
     */
    public const PRIORITY_NORMAL = 'normal';
    public const PRIORITY_IMPORTANT = 'important';
    public const PRIORITY_URGENT = 'urgent';

    protected $fillable = [
        'school_id',
        'author_id',
        'title',
        'content',
        'target_audience',
        'target_class_id',
        'priority',
        'is_published',
        'published_at',
        'expires_at',
        'attachment_path',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Get the school.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the author.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get the target class (if specific).
     */
    public function targetClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'target_class_id');
    }

    /**
     * Check if announcement is expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at && now()->isAfter($this->expires_at);
    }

    /**
     * Check if announcement is active (published and not expired).
     */
    public function isActive(): bool
    {
        return $this->is_published && !$this->isExpired();
    }

    /**
     * Get priority badge color.
     */
    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            self::PRIORITY_URGENT => 'red',
            self::PRIORITY_IMPORTANT => 'yellow',
            default => 'blue',
        };
    }

    /**
     * Publish the announcement.
     */
    public function publish(): void
    {
        $this->update([
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    /**
     * Unpublish the announcement.
     */
    public function unpublish(): void
    {
        $this->update(['is_published' => false]);
    }

    /**
     * Scope to get published and active announcements.
     */
    public function scopeActive($query)
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Scope to filter by audience.
     */
    public function scopeForAudience($query, string $audience)
    {
        return $query->where(function ($q) use ($audience) {
            $q->where('target_audience', self::AUDIENCE_ALL)
                ->orWhere('target_audience', $audience);
        });
    }

    /**
     * Scope to filter by priority.
     */
    public function scopePriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope to order by priority and date.
     */
    public function scopeOrdered($query)
    {
        return $query->orderByRaw("FIELD(priority, 'urgent', 'important', 'normal')")
            ->orderBy('published_at', 'desc');
    }
}
