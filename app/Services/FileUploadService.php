<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Upload a file to the given directory in public storage.
     *
     * @return array{original_name: string, path: string, size: int, mime_type: string}
     */
    public function upload(UploadedFile $file, string $directory): array
    {
        $originalName = $file->getClientOriginalName();
        $extension    = $file->getClientOriginalExtension();
        $filename     = Str::uuid() . '.' . $extension;
        $path         = $file->storeAs($directory, $filename, 'public');

        return [
            'original_name' => $originalName,
            'path'          => $path,
            'size'          => $file->getSize(),
            'mime_type'     => $file->getMimeType(),
        ];
    }

    /**
     * Delete a file from public storage.
     */
    public function delete(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }

    /**
     * Check if a file exists in public storage.
     */
    public function exists(string $path): bool
    {
        return Storage::disk('public')->exists($path);
    }
}
