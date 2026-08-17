<?php

namespace App\Domain\Media\Models;

use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class Media extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $table = 'media';

    protected $fillable = [
        'owner_id', 'disk', 'path', 'mime_type', 'size', 'original_name', 'visibility', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'size' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Never expose the raw disk path. Private media gets a short-lived
     * signed URL; public media gets the disk's normal URL. Both flow
     * through Laravel's filesystem abstraction so swapping `local` for
     * `s3` (config('filesystems.disks.media')) never touches callers.
     */
    public function temporaryUrl(int $minutes = 15): string
    {
        $disk = Storage::disk($this->disk);

        if ($this->visibility === 'public') {
            return $disk->url($this->path);
        }

        // Only S3-compatible drivers implement temporaryUrl() natively.
        // Local dev (disk driver 'local') falls back to a signed app route
        // that streams the file after an authorization check — same
        // contract (short-lived, authenticated), different transport.
        try {
            return $disk->temporaryUrl($this->path, now()->addMinutes($minutes));
        } catch (\RuntimeException) {
            return URL::temporarySignedRoute('media.show', now()->addMinutes($minutes), ['media' => $this->ulid]);
        }
    }
}
