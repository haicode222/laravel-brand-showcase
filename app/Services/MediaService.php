<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaService
{
    /**
     * Store an uploaded image on the public disk and return its relative path.
     *
     * Opens the uploaded temporary path directly via getPathname() when PHP's
     * realpath() returns false on restricted Windows temporary directories.
     */
    public function uploadImage(UploadedFile $file, string $directory = 'products'): string
    {
        if (! $file->isValid()) {
            throw new RuntimeException('Tệp hình ảnh tải lên không hợp lệ.');
        }

        $normalizedDirectory = trim($directory, '/');
        $filename = $file->hashName();
        $relativePath = $normalizedDirectory !== '' ? "{$normalizedDirectory}/{$filename}" : $filename;

        $realPath = $file->getRealPath();
        $sourcePath = is_string($realPath) && $realPath !== '' ? $realPath : $file->getPathname();

        if ($sourcePath === '' || ! is_readable($sourcePath)) {
            throw new RuntimeException('Không thể đọc tệp ảnh tạm đã tải lên.');
        }

        $stream = fopen($sourcePath, 'rb');

        if ($stream === false) {
            throw new RuntimeException('Không thể mở luồng đọc tệp ảnh vừa tải lên.');
        }

        try {
            $stored = Storage::disk('public')->put($relativePath, $stream);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        if (! $stored) {
            throw new RuntimeException('Không thể lưu tệp ảnh vào hệ thống lưu trữ.');
        }

        return $relativePath;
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
