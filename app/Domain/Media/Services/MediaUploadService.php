<?php

namespace App\Domain\Media\Services;

use App\Domain\Media\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Every upload in the app goes through here rather than touching
 * Storage::disk() directly, so MIME/size validation and the disk
 * abstraction (prompt.md §11) live in exactly one place.
 */
class MediaUploadService
{
    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_MIME_TYPES = [
        'image' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
        'document' => ['application/pdf', 'text/plain', 'text/markdown'],
        'archive' => ['application/zip', 'application/x-zip-compressed'],
        'video' => ['video/mp4', 'video/webm', 'video/quicktime'],
    ];

    private const MAX_SIZE_BYTES = [
        'image' => 5 * 1024 * 1024,
        'document' => 20 * 1024 * 1024,
        'archive' => 50 * 1024 * 1024,
        'video' => 500 * 1024 * 1024,
    ];

    public function store(User $owner, UploadedFile $file, string $category = 'document', string $visibility = 'private'): Media
    {
        $this->validate($file, $category);

        $disk = Storage::disk('media');
        $path = sprintf('uploads/%s/%s/%s', $category, $owner->ulid, Str::random(20).'.'.$file->getClientOriginalExtension());

        $disk->put($path, file_get_contents($file->getRealPath()), $visibility === 'public' ? 'public' : 'private');

        return Media::create([
            'owner_id' => $owner->id,
            'disk' => 'media',
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'original_name' => $file->getClientOriginalName(),
            'visibility' => $visibility,
        ]);
    }

    public function delete(Media $media): void
    {
        Storage::disk($media->disk)->delete($media->path);
        $media->delete();
    }

    private function validate(UploadedFile $file, string $category): void
    {
        $allowedMimes = self::ALLOWED_MIME_TYPES[$category] ?? [];
        $maxSize = self::MAX_SIZE_BYTES[$category] ?? 5 * 1024 * 1024;

        abort_unless(in_array($file->getMimeType(), $allowedMimes, true), 422, "File type not allowed for category [{$category}].");
        abort_if($file->getSize() > $maxSize, 422, 'File exceeds the maximum allowed size.');
    }
}
