<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Store an uploaded image on the public disk and return its relative path.
     */
    public function uploadImage(UploadedFile $file, string $directory = 'products'): string
    {
        return (string) $file->store($directory, 'public');
    }

    /**
     * Delete a stored image from the public disk if it belongs to managed uploads.
     */
    public function deleteImage(?string $path): bool
    {
        if ($path === null || trim($path) === '') {
            return false;
        }

        // Preserve external URLs and static public/image/brand or seed assets.
        if (Str::startsWith($path, ['http://', 'https://', '/', 'image/'])) {
            return false;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return false;
        }

        return $disk->delete($path);
    }
}
