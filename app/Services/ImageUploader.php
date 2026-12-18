<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploader
{
    public function upload(UploadedFile $file, string $folder, ?string $oldPath = null): string
    {
        if ($oldPath && str_starts_with($oldPath, 'uploads/') && $oldPath !== $file->hashName()) {
            Storage::disk('public')->delete($oldPath);
        }

        return $file->store('uploads/'.$folder, 'public');
    }
}
