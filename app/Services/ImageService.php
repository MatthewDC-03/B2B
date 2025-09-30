<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageService
{
    public function __construct(
        protected SupabaseService $supabase
    ) {}

    /**
     * Validate and upload an image to a specific storage path.
     * Returns the storage path (to be saved in DB).
     */
    public function upload(UploadedFile $file, string $path): string
    {
        $this->validate($file);
        return $this->supabase->uploadImage($file, ltrim($path, '/'));
    }

    /**
     * Delete an image by storage path. Non-fatal on missing.
     */
    public function delete(?string $path): bool
    {
        if (empty($path)) return true;
        return $this->supabase->deleteImage($path);
    }

    /**
     * Get a signed URL for private image access.
     */
    public function getSignedUrl(?string $path, int $expiresIn = 3600): ?string
    {
        if (empty($path)) return null;
        return $this->supabase->getSignedUrl($path, $expiresIn);
    }

    /**
     * Routing helper: for stored paths that include a bucket prefix (e.g., "company_logo/5/uuid.png"),
     * generate a signed URL by delegating to the correct bucket.
     */
    public function getSignedUrlByStoredPath(?string $storedPath, int $expiresIn = 21600): ?string
    {
        if (empty($storedPath)) return null;
        $storedPath = ltrim($storedPath, '/');
        // company_logo bucket routing
        if (str_starts_with($storedPath, 'company_logo/')) {
            $objectPath = substr($storedPath, strlen('company_logo/'));
            return $this->supabase->getSignedUrlFromBucket(config('supabase.bucket_company_logo', 'company_logo'), $objectPath, $expiresIn);
        }
        // default bucket
        return $this->supabase->getSignedUrl($storedPath, $expiresIn);
    }

    /**
     * Build deterministic paths for products/variants.
     */
    public function buildProductPath(int $productId, UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $name = (string) Str::uuid();
        return "products/{$productId}/{$name}.{$ext}";
    }

    public function buildVariantPath(int $variantId, UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $name = (string) Str::uuid();
        return "variants/{$variantId}/{$name}.{$ext}";
    }

    /**
     * Build stored path for a company logo, including the bucket prefix as required by specs.
     * Example stored path: "company_logo/{user_id}/{uuid}.{ext}"
     */
    public function buildCompanyLogoStoredPath(int $userId, UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $name = (string) Str::uuid();
        return "company_logo/{$userId}/{$name}.{$ext}";
    }

    /**
     * Upload a company logo to the private company_logo bucket. Returns stored path with bucket prefix.
     */
    public function uploadCompanyLogo(UploadedFile $file, int $userId): string
    {
        $this->validate($file);
        $bucket = config('supabase.bucket_company_logo', 'company_logo');
        $objectPath = $userId . '/' . basename($this->buildCompanyLogoStoredPath($userId, $file));
        $this->supabase->uploadToBucket($file, $bucket, $objectPath);
        return $bucket . '/' . $objectPath;
    }

    /**
     * Delete by stored path; routes to the correct bucket based on prefix.
     */
    public function deleteByStoredPath(?string $storedPath): bool
    {
        if (empty($storedPath)) return true;
        $storedPath = ltrim($storedPath, '/');
        if (str_starts_with($storedPath, 'company_logo/')) {
            $bucket = config('supabase.bucket_company_logo', 'company_logo');
            $objectPath = substr($storedPath, strlen('company_logo/'));
            return $this->supabase->deleteFromBucket($bucket, $objectPath);
        }
        return $this->supabase->deleteImage($storedPath);
    }

    /**
     * Backend validation aligned with best practices.
     * Max 2MB, jpg/jpeg/png, is image.
     */
    public function validate(UploadedFile $file): void
    {
        // size in kilobytes: 2048 = 2MB
        validator(
            ['image' => $file],
            ['image' => 'required|image|mimes:jpg,jpeg,png|max:2048']
        )->validate();
    }
}
