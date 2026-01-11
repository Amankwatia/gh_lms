<?php

namespace App\Services;

use App\Models\LearningMaterial;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * FileUploadService - Handles secure file uploads with optimization for low bandwidth
 */
class FileUploadService
{
    /**
     * Upload a learning material file.
     */
    public function uploadMaterial(
        UploadedFile $file,
        int $subjectId,
        int $teacherId,
        ?int $classId = null
    ): LearningMaterial {
        // Validate file
        $this->validateFile($file);

        // Generate safe filename
        $filename = $this->generateFilename($file);
        
        // Store file
        $path = $file->storeAs(
            'materials/' . $subjectId,
            $filename,
            'private'
        );

        // Determine file type
        $type = $this->getFileType($file);

        return LearningMaterial::create([
            'subject_id' => $subjectId,
            'class_id' => $classId,
            'teacher_id' => $teacherId,
            'type' => $type,
            'file_path' => $path,
            'file_size' => $file->getSize(),
        ]);
    }

    /**
     * Upload an assignment file.
     */
    public function uploadAssignmentFile(UploadedFile $file, string $folder = 'assignments'): string
    {
        $this->validateFile($file);
        
        $filename = $this->generateFilename($file);
        
        return $file->storeAs(
            $folder . '/' . date('Y/m'),
            $filename,
            'private'
        );
    }

    /**
     * Upload a submission file.
     */
    public function uploadSubmissionFile(UploadedFile $file, int $assignmentId, int $studentId): string
    {
        $this->validateFile($file);
        
        $filename = $this->generateFilename($file);
        
        return $file->storeAs(
            "submissions/{$assignmentId}",
            $studentId . '_' . $filename,
            'private'
        );
    }

    /**
     * Upload a profile avatar.
     */
    public function uploadAvatar(UploadedFile $file): string
    {
        // Validate image
        $this->validateImage($file);
        
        $filename = $this->generateFilename($file);
        
        return $file->storeAs(
            'avatars',
            $filename,
            'public'
        );
    }

    /**
     * Upload school logo.
     */
    public function uploadSchoolLogo(UploadedFile $file): string
    {
        $this->validateImage($file);
        
        $filename = $this->generateFilename($file);
        
        return $file->storeAs(
            'logos',
            $filename,
            'public'
        );
    }

    /**
     * Delete a file.
     */
    public function deleteFile(string $path, string $disk = 'private'): bool
    {
        return Storage::disk($disk)->delete($path);
    }

    /**
     * Get file download response.
     */
    public function download(string $path, ?string $filename = null)
    {
        $filename = $filename ?? basename($path);
        
        return Storage::disk('private')->download($path, $filename);
    }

    /**
     * Validate file upload.
     */
    protected function validateFile(UploadedFile $file): void
    {
        $maxSize = LearningMaterial::MAX_FILE_SIZE;
        $allowedExtensions = LearningMaterial::ALLOWED_EXTENSIONS;

        if ($file->getSize() > $maxSize) {
            throw new \Exception('File size exceeds maximum allowed size of ' . ($maxSize / 1024 / 1024) . 'MB');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowedExtensions)) {
            throw new \Exception('File type not allowed. Allowed types: ' . implode(', ', $allowedExtensions));
        }
    }

    /**
     * Validate image upload.
     */
    protected function validateImage(UploadedFile $file): void
    {
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB for images

        if ($file->getSize() > $maxSize) {
            throw new \Exception('Image size exceeds maximum allowed size of 2MB');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowedTypes)) {
            throw new \Exception('Image type not allowed. Allowed types: ' . implode(', ', $allowedTypes));
        }
    }

    /**
     * Generate a unique filename.
     */
    protected function generateFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = Str::slug($originalName);
        
        return $safeName . '_' . time() . '_' . Str::random(8) . '.' . $extension;
    }

    /**
     * Get file type from extension.
     */
    protected function getFileType(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        return match($extension) {
            'pdf' => LearningMaterial::TYPE_PDF,
            'doc', 'docx' => LearningMaterial::TYPE_DOCX,
            'jpg', 'jpeg', 'png', 'gif' => LearningMaterial::TYPE_IMAGE,
            default => LearningMaterial::TYPE_OTHER,
        };
    }

    /**
     * Get human-readable file size.
     */
    public static function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
}
