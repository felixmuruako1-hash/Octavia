<?php

namespace App\Http\Controllers;

use App\Domain\Media\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Local-disk fallback for signed media delivery (see Media::temporaryUrl).
     * The signature itself is the authorization check — a valid, unexpired
     * signed URL was only ever handed to a caller already authorized to see
     * this file. S3-backed environments never hit this route at all.
     */
    public function show(Request $request, string $media): StreamedResponse
    {
        abort_unless($request->hasValidSignature(), 403);

        $record = Media::where('ulid', $media)->firstOrFail();

        return Storage::disk($record->disk)->response($record->path, $record->original_name);
    }
}
