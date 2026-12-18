<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function upload(UploadedFile $file, string $folder = 'uploads', ?string $oldPath = null): string
    {
        if ($oldPath) {
            $this->delete($oldPath);
        }

        $extension = $file->guessExtension() ?: 'jpg';
        $filename = Str::uuid()->toString() . '.' . $extension;
        $path = $file->storeAs($folder, $filename, 'public');

        Media::create([
            'disk' => 'public',
            'folder' => $folder,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize() ?? 0,
        ]);

        return $path;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        Media::where('path', $path)->delete();
    }
}