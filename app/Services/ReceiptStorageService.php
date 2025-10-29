<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Service for managing receipt uploads to Supabase payment_receipts bucket.
 * Handles wallet top-up and transaction receipts with atomic operations.
 */
class ReceiptStorageService
{
    protected SupabaseService $supabase;
    protected string $bucket;
    protected int $maxSizeBytes;
    protected array $allowedMimes;

    public function __construct(SupabaseService $supabase)
    {
        $this->supabase = $supabase;
        $this->bucket = config('supabase.bucket_payment_receipts', 'payment_receipts');
        $this->maxSizeBytes = 2 * 1024 * 1024; // 2MB
        $this->allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
    }

    /**
     * Upload a receipt file to Supabase.
     * 
     * @param UploadedFile $file
     * @param string $entityType 'topup' or 'transaction'
     * @param int $entityId
     * @param int|null $uploaderId
     * @return array ['path' => string, 'name' => string, 'mime' => string, 'size' => int]
     * @throws \RuntimeException
     */
    public function uploadReceipt(
        UploadedFile $file,
        string $entityType,
        int $entityId,
        ?int $uploaderId = null
    ): array {
        // Validate file size
        if ($file->getSize() > $this->maxSizeBytes) {
            throw new \RuntimeException('File size exceeds 2MB limit.');
        }

        // Validate MIME type
        $mime = $file->getMimeType();
        if (!in_array($mime, $this->allowedMimes)) {
            throw new \RuntimeException('Invalid file type. Only JPG, PNG, and PDF are allowed.');
        }

        // Build Supabase path
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $uuid = (string) Str::uuid();
        $fileName = $uuid . '.' . $extension;
        
        // Path format: {entityType}s/{entityId}/{uuid}.{ext}
        // e.g., topups/123/abc-def.jpg or transactions/456/xyz-123.pdf
        $path = "{$entityType}s/{$entityId}/{$fileName}";

        try {
            // Upload to Supabase
            $storedPath = $this->supabase->uploadToBucket($file, $this->bucket, $path);

            Log::info('Receipt uploaded to Supabase', [
                'bucket' => $this->bucket,
                'path' => $storedPath,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'uploader_id' => $uploaderId,
                'size' => $file->getSize(),
                'mime' => $mime,
            ]);

            return [
                'path' => $storedPath,
                'name' => $file->getClientOriginalName(),
                'mime' => $mime,
                'size' => $file->getSize(),
            ];
        } catch (\Exception $e) {
            Log::error('Receipt upload failed', [
                'error' => $e->getMessage(),
                'entity_type' => $entityType,
                'entity_id' => $entityId,
            ]);
            throw new \RuntimeException('Failed to upload receipt: ' . $e->getMessage());
        }
    }

    /**
     * Delete a receipt from Supabase.
     * 
     * @param string $path
     * @return bool
     */
    public function deleteReceipt(string $path): bool
    {
        try {
            $deleted = $this->supabase->deleteFromBucket($this->bucket, $path);
            
            Log::info('Receipt deleted from Supabase', [
                'bucket' => $this->bucket,
                'path' => $path,
                'success' => $deleted,
            ]);

            return $deleted;
        } catch (\Exception $e) {
            Log::error('Receipt deletion failed', [
                'error' => $e->getMessage(),
                'path' => $path,
            ]);
            return false;
        }
    }

    /**
     * Generate a signed URL for viewing a receipt.
     * 
     * @param string $path
     * @param int $expiresIn Seconds until expiration (default 1 hour)
     * @return string|null
     */
    public function getSignedUrl(string $path, int $expiresIn = 3600): ?string
    {
        try {
            $signedUrl = $this->supabase->getSignedUrlFromBucket($this->bucket, $path, $expiresIn);
            
            if (!$signedUrl) {
                Log::warning('Failed to generate signed URL', ['path' => $path]);
            }

            return $signedUrl;
        } catch (\Exception $e) {
            Log::error('Signed URL generation failed', [
                'error' => $e->getMessage(),
                'path' => $path,
            ]);
            return null;
        }
    }

    /**
     * Replace an existing receipt (delete old, upload new).
     * 
     * @param string $oldPath
     * @param UploadedFile $newFile
     * @param string $entityType
     * @param int $entityId
     * @param int|null $uploaderId
     * @return array
     * @throws \RuntimeException
     */
    public function replaceReceipt(
        string $oldPath,
        UploadedFile $newFile,
        string $entityType,
        int $entityId,
        ?int $uploaderId = null
    ): array {
        DB::beginTransaction();
        try {
            // Upload new file first
            $newReceipt = $this->uploadReceipt($newFile, $entityType, $entityId, $uploaderId);
            
            // Delete old file (best effort, don't fail if it doesn't exist)
            $this->deleteReceipt($oldPath);
            
            DB::commit();
            
            Log::info('Receipt replaced', [
                'old_path' => $oldPath,
                'new_path' => $newReceipt['path'],
                'entity_type' => $entityType,
                'entity_id' => $entityId,
            ]);

            return $newReceipt;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Validate file before upload.
     * 
     * @param UploadedFile $file
     * @return array ['valid' => bool, 'error' => string|null]
     */
    public function validateFile(UploadedFile $file): array
    {
        // Check size
        if ($file->getSize() > $this->maxSizeBytes) {
            return [
                'valid' => false,
                'error' => 'File size exceeds 2MB limit.',
            ];
        }

        // Check MIME type
        $mime = $file->getMimeType();
        if (!in_array($mime, $this->allowedMimes)) {
            return [
                'valid' => false,
                'error' => 'Invalid file type. Only JPG, PNG, and PDF are allowed.',
            ];
        }

        return ['valid' => true, 'error' => null];
    }

    /**
     * Get file extension from MIME type.
     * 
     * @param string $mime
     * @return string
     */
    protected function getExtensionFromMime(string $mime): string
    {
        return match($mime) {
            'image/jpeg', 'image/jpg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
            default => 'bin',
        };
    }
}
