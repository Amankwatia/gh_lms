<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LearningMaterial extends Model
{
    use HasFactory;

    /**
     * Material type constants
     */
    public const TYPE_PDF = 'pdf';
    public const TYPE_DOCX = 'docx';
    public const TYPE_VIDEO_LINK = 'video_link';
    public const TYPE_IMAGE = 'image';
    public const TYPE_OTHER = 'other';

    /**
     * Allowed file extensions for upload
     */
    public const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png'];

    /**
     * Max file size in bytes (10MB - optimized for low bandwidth)
     */
    public const MAX_FILE_SIZE = 10485760;

    protected $fillable = [
        'subject_id',
        'class_id',
        'teacher_id',
        'title',
        'description',
        'type',
        'file_path',
        'file_size',
        'external_url',
        'download_count',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'download_count' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Get the subject this material belongs to.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the target class (nullable - null means all classes).
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the teacher who uploaded this material.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get human-readable file size.
     */
    public function getFileSizeFormattedAttribute(): string
    {
        if (!$this->file_size) {
            return 'N/A';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = $this->file_size;
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get the download URL for the file.
     */
    public function getDownloadUrlAttribute(): ?string
    {
        if ($this->type === self::TYPE_VIDEO_LINK) {
            return $this->external_url;
        }

        return $this->file_path ? Storage::url($this->file_path) : null;
    }

    /**
     * Increment download count.
     */
    public function incrementDownloads(): void
    {
        $this->increment('download_count');
    }

    /**
     * Publish the material.
     */
    public function publish(): void
    {
        $this->update([
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    /**
     * Unpublish the material.
     */
    public function unpublish(): void
    {
        $this->update([
            'is_published' => false,
        ]);
    }

    /**
     * Scope to get published materials only.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to filter by type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
