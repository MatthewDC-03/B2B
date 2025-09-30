<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SupabaseService
{
    protected string $baseUrl;
    protected string $serviceKey;
    protected string $bucket;
    protected string $companyLogoBucket;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('supabase.url'), '/');
        $this->serviceKey = (string) config('supabase.service_key');
        $this->bucket = (string) config('supabase.bucket');
        $this->companyLogoBucket = (string) config('supabase.bucket_company_logo', 'company_logo');
    }

    protected function authHeaders(array $extra = []): array
    {
        return array_merge([
            'Authorization' => 'Bearer ' . $this->serviceKey,
            'apikey' => $this->serviceKey,
        ], $extra);
    }

    /**
     * Upload an image file to Supabase Storage.
     * @param UploadedFile|string $file  Laravel UploadedFile instance or absolute path to file
     * @param string $path  Path within the bucket (e.g., "products/123/filename.jpg")
     * @return string  The stored object path (same as $path)
     */
    public function uploadImage($file, string $path): string
    {
        $url = $this->baseUrl . '/storage/v1/object/' . $this->bucket . '/' . ltrim($path, '/');

        if ($file instanceof UploadedFile) {
            $mime = $file->getMimeType() ?: 'application/octet-stream';
            $stream = fopen($file->getRealPath(), 'r');
            $response = Http::withHeaders($this->authHeaders([
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000',
                'x-upsert' => 'true',
            ]))->withBody(stream_get_contents($stream), $mime)->post($url);
        } else {
            $mime = 'application/octet-stream';
            $contents = is_string($file) && is_file($file) ? file_get_contents($file) : (string) $file;
            $response = Http::withHeaders($this->authHeaders([
                'Content-Type' => $mime,
                'x-upsert' => 'true',
            ]))->withBody($contents, $mime)->post($url);
        }

        if (!$response->successful()) {
            throw new \RuntimeException('Supabase upload failed: ' . $response->body());
        }

        return ltrim($path, '/');
    }

    /**
     * Upload to a specific bucket, returning the stored object path (without bucket prefix).
     */
    public function uploadToBucket($file, string $bucket, string $path): string
    {
        $bucket = ltrim($bucket, '/');
        $url = $this->baseUrl . '/storage/v1/object/' . $bucket . '/' . ltrim($path, '/');

        if ($file instanceof UploadedFile) {
            $mime = $file->getMimeType() ?: 'application/octet-stream';
            $stream = fopen($file->getRealPath(), 'r');
            $response = Http::withHeaders($this->authHeaders([
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000',
                'x-upsert' => 'true',
            ]))->withBody(stream_get_contents($stream), $mime)->post($url);
        } else {
            $mime = 'application/octet-stream';
            $contents = is_string($file) && is_file($file) ? file_get_contents($file) : (string) $file;
            $response = Http::withHeaders($this->authHeaders([
                'Content-Type' => $mime,
                'x-upsert' => 'true',
            ]))->withBody($contents, $mime)->post($url);
        }

        if (!$response->successful()) {
            throw new \RuntimeException('Supabase upload failed: ' . $response->body());
        }

        return ltrim($path, '/');
    }

    /**
     * Generate a temporary signed URL for a private object.
     */
    public function getSignedUrl(string $path, int $expiresIn = 3600): ?string
    {
        $path = ltrim($path, '/');
        $url = $this->baseUrl . '/storage/v1/object/sign/' . $this->bucket . '/' . $path;

        $response = Http::withHeaders($this->authHeaders(['Content-Type' => 'application/json']))
            ->post($url, ['expiresIn' => $expiresIn]);

        if ($response->successful()) {
            $data = $response->json();
            // API may return { signedURL: "/object/sign/..." } or full URL in some versions
            $signed = $data['signedURL'] ?? null;
            if (is_string($signed)) {
                // If full http URL, return as-is
                if (str_starts_with($signed, 'http')) {
                    return $signed;
                }
                // If relative path starting with /object/sign, prefix /storage/v1
                if (str_starts_with($signed, '/object/sign')) {
                    return rtrim($this->baseUrl, '/') . '/storage/v1' . $signed;
                }
                // If relative and already includes /storage/v1, just prefix base
                if (str_starts_with($signed, '/storage/v1')) {
                    return rtrim($this->baseUrl, '/') . $signed;
                }
                // Fallback: prefix base + path
                return rtrim($this->baseUrl, '/') . '/storage/v1/' . ltrim($signed, '/');
            }
        }

        return null;
    }

    /**
     * Generate a signed URL from a specific bucket and object path.
     */
    public function getSignedUrlFromBucket(string $bucket, string $path, int $expiresIn = 3600): ?string
    {
        $bucket = ltrim($bucket, '/');
        $path = ltrim($path, '/');
        $url = $this->baseUrl . '/storage/v1/object/sign/' . $bucket . '/' . $path;

        $response = Http::withHeaders($this->authHeaders(['Content-Type' => 'application/json']))
            ->post($url, ['expiresIn' => $expiresIn]);

        if ($response->successful()) {
            $data = $response->json();
            $signed = $data['signedURL'] ?? null;
            if (is_string($signed)) {
                if (str_starts_with($signed, 'http')) {
                    return $signed;
                }
                if (str_starts_with($signed, '/object/sign')) {
                    return rtrim($this->baseUrl, '/') . '/storage/v1' . $signed;
                }
                if (str_starts_with($signed, '/storage/v1')) {
                    return rtrim($this->baseUrl, '/') . $signed;
                }
                return rtrim($this->baseUrl, '/') . '/storage/v1/' . ltrim($signed, '/');
            }
        }
        return null;
    }

    /**
     * Delete an object from storage.
     */
    public function deleteImage(string $path): bool
    {
        $path = ltrim($path, '/');
        $url = $this->baseUrl . '/storage/v1/object/' . $this->bucket . '/' . $path;
        $response = Http::withHeaders($this->authHeaders())->delete($url);
        // Supabase returns 200/204; consider 404 as success for idempotency
        return $response->successful() || $response->status() === 404;
    }

    /**
     * Delete an object from a specific bucket.
     */
    public function deleteFromBucket(string $bucket, string $path): bool
    {
        $bucket = ltrim($bucket, '/');
        $path = ltrim($path, '/');
        $url = $this->baseUrl . '/storage/v1/object/' . $bucket . '/' . $path;
        $response = Http::withHeaders($this->authHeaders())->delete($url);
        return $response->successful() || $response->status() === 404;
    }

    /**
     * Helper to build a unique filename with original extension
     */
    public function buildProductImagePath(int $productId, UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $name = (string) Str::uuid();
        return 'products/' . $productId . '/' . $name . '.' . $ext;
    }

    /**
     * Helper to build a company logo object path (relative to company_logo bucket)
     */
    public function buildCompanyLogoObjectPath(int $userId, UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $name = (string) Str::uuid();
        return $userId . '/' . $name . '.' . $ext;
    }
}
