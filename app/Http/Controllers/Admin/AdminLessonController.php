<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Courses\Models\LessonAttachment;
use App\Domain\Courses\Models\LessonContentBlock;
use App\Domain\Courses\Models\LessonResource as LessonResourceModel;
use App\Domain\Courses\Models\LessonVideo;
use App\Domain\Media\Services\MediaUploadService;
use App\Http\Controllers\Controller;
use App\Support\Html\HtmlSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminLessonController extends Controller
{
    public function edit(Course $course, Lesson $lesson): View
    {
        $this->authorize('update', $course);

        $lesson->load(['video', 'contentBlocks.media', 'resources', 'attachments.media']);

        return view('admin.lessons.edit', ['course' => $course, 'lesson' => $lesson]);
    }

    /**
     * Renders through the exact same partial the learner-facing lesson
     * page uses (courses.partials.lesson-content), so what an admin sees
     * here is guaranteed to match what a student sees — not just a
     * template that happens to look similar. Gated on the `update`
     * course policy rather than enrollment, since an admin previewing a
     * course they created isn't necessarily enrolled in it.
     */
    public function preview(Course $course, Lesson $lesson): View
    {
        $this->authorize('update', $course);

        $lesson->load(['video', 'contentBlocks.media']);

        return view('admin.lessons.preview', ['course' => $course, 'lesson' => $lesson]);
    }

    public function update(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'estimated_minutes' => ['nullable', 'integer', 'min:0'],
            'is_preview' => ['sometimes', 'boolean'],
        ]);

        $lesson->update([
            ...$validated,
            'is_preview' => $request->boolean('is_preview'),
        ]);

        return back()->with('status', 'lesson-updated');
    }

    /**
     * A lesson's body is an ordered sequence of the video (if any) plus
     * these blocks — see Lesson::orderedContent(). 'html_file' exists
     * alongside the Quill-editor 'html' source so a whole snippet authored
     * elsewhere can be dropped in at once; either way the result is
     * sanitized and stored as plain HTML in `body` — the authoring method
     * doesn't change how it's rendered.
     */
    public function addContentBlock(Request $request, Course $course, Lesson $lesson, MediaUploadService $mediaUploadService, HtmlSanitizer $sanitizer): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'block_type' => ['required', 'in:html,html_file,image'],
            'body' => ['required_if:block_type,html', 'nullable', 'string'],
            'html_file' => ['required_if:block_type,html_file', 'nullable', 'file', 'mimes:html,htm,txt', 'max:2048'],
            'image' => ['required_if:block_type,image', 'nullable', 'image', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['block_type'] === 'image') {
            $media = $mediaUploadService->store($request->user(), $request->file('image'), 'image', 'public');

            $lesson->contentBlocks()->create([
                'type' => 'image',
                'media_id' => $media->id,
                'caption' => $validated['caption'] ?? null,
                'order' => $this->nextContentOrder($lesson),
            ]);

            return back()->with('status', 'content-block-added');
        }

        $rawHtml = $validated['block_type'] === 'html_file'
            ? file_get_contents($request->file('html_file')->getRealPath())
            : (string) ($validated['body'] ?? '');

        $body = $sanitizer->sanitize($rawHtml);

        if (! $body) {
            $field = $validated['block_type'] === 'html_file' ? 'html_file' : 'body';

            return back()->withErrors([$field => 'That content was empty once unsafe markup was stripped out.'])->withInput();
        }

        $lesson->contentBlocks()->create([
            'type' => 'html',
            'body' => $body,
            'order' => $this->nextContentOrder($lesson),
        ]);

        return back()->with('status', 'content-block-added');
    }

    public function updateContentBlock(Request $request, Course $course, Lesson $lesson, LessonContentBlock $block, HtmlSanitizer $sanitizer): RedirectResponse
    {
        $this->authorize('update', $course);

        abort_unless($block->lesson_id === $lesson->id && $block->isHtml(), 404);

        $validated = $request->validate(['body' => ['nullable', 'string']]);

        $body = $sanitizer->sanitize($validated['body'] ?? null);

        if (! $body) {
            return back()->withErrors(['body' => 'Content cannot be empty.'])->withInput();
        }

        $block->update(['body' => $body]);

        return back()->with('status', 'content-block-updated');
    }

    public function removeContentBlock(Course $course, Lesson $lesson, LessonContentBlock $block): RedirectResponse
    {
        $this->authorize('update', $course);

        abort_unless($block->lesson_id === $lesson->id, 404);

        $block->delete();

        return back()->with('status', 'content-block-removed');
    }

    /**
     * Moves one item — the video or a block, identified by
     * Lesson::orderedContent()'s "video"/"block:{id}" key — one slot up or
     * down among ALL content items, then renumbers the whole sequence to
     * 0..n-1 so there's never an order collision to reason about.
     */
    public function moveContentItem(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'key' => ['required', 'string'],
            'direction' => ['required', 'in:up,down'],
        ]);

        $lesson->load(['video', 'contentBlocks']);
        $items = $lesson->orderedContent()->all();

        $index = collect($items)->search(fn ($entry) => $entry['key'] === $validated['key']);

        abort_if($index === false, 404);

        $swapWith = $validated['direction'] === 'up' ? $index - 1 : $index + 1;

        if ($swapWith >= 0 && $swapWith < count($items)) {
            [$items[$index], $items[$swapWith]] = [$items[$swapWith], $items[$index]];

            foreach ($items as $position => $entry) {
                $entry['item']->update(['order' => $position]);
            }
        }

        return back()->with('status', 'content-reordered');
    }

    private function nextContentOrder(Lesson $lesson): int
    {
        $maxBlockOrder = $lesson->contentBlocks()->max('order');
        $videoOrder = $lesson->video?->order;

        return max($maxBlockOrder ?? -1, $videoOrder ?? -1) + 1;
    }

    /**
     * Three ways to attach a video: an uploaded file (played back via a
     * signed URL, same as every other private Media asset — prompt.md
     * §10), a YouTube link (embedded via iframe), or a direct external
     * video file URL (played back with a plain <video> element). A
     * YouTube link pasted into the "direct URL" field by mistake is still
     * recognized and stored correctly — those links are never playable
     * video files themselves, so silently accepting one there would just
     * produce a dead player.
     */
    public function attachVideo(Request $request, Course $course, Lesson $lesson, MediaUploadService $mediaUploadService): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'source' => ['required', 'in:upload,youtube,url'],
            'video' => ['required_if:source,upload', 'nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:512000'],
            'youtube_url' => ['required_if:source,youtube', 'nullable', 'url', 'max:2048'],
            'external_url' => ['required_if:source,url', 'nullable', 'url', 'max:2048'],
        ]);

        // Only a brand-new video needs a position picked for it — an
        // admin who has already dragged an existing video somewhere in
        // the sequence shouldn't have it jump back to the end just for
        // replacing the file/link.
        $isNewVideo = ! $lesson->video()->exists();
        $orderValue = $isNewVideo ? ['order' => $this->nextContentOrder($lesson)] : [];

        if ($validated['source'] === 'upload') {
            $media = $mediaUploadService->store($request->user(), $request->file('video'), 'video', 'private');

            LessonVideo::updateOrCreate(['lesson_id' => $lesson->id], [
                'media_id' => $media->id,
                'provider' => 'upload',
                'external_url' => null,
                'external_id' => null,
                ...$orderValue,
            ]);

            return back()->with('status', 'video-attached');
        }

        $url = $validated['source'] === 'youtube' ? $validated['youtube_url'] : $validated['external_url'];
        $videoId = LessonVideo::parseYoutubeId($url);

        if ($validated['source'] === 'youtube' && ! $videoId) {
            return back()->withErrors(['youtube_url' => "That doesn't look like a YouTube link."])->withInput();
        }

        LessonVideo::updateOrCreate(['lesson_id' => $lesson->id], ($videoId ? [
            'media_id' => null,
            'provider' => 'youtube',
            'external_url' => $url,
            'external_id' => $videoId,
        ] : [
            'media_id' => null,
            'provider' => 'external',
            'external_url' => $url,
            'external_id' => null,
        ]) + $orderValue);

        return back()->with('status', 'video-attached');
    }

    public function removeVideo(Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $course);

        $lesson->video?->delete();

        return back()->with('status', 'video-removed');
    }

    public function addResource(Request $request, Course $course, Lesson $lesson, MediaUploadService $mediaUploadService): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'kind' => ['required', 'in:link,file'],
            'url' => ['required_if:kind,link', 'nullable', 'url', 'max:2048'],
            'file' => ['required_if:kind,file', 'nullable', 'file', 'max:20480'],
        ]);

        $mediaId = null;

        if ($validated['kind'] === 'file') {
            $mediaId = $mediaUploadService->store($request->user(), $request->file('file'), $this->uploadCategory($request->file('file')->getMimeType()), 'private')->id;
        }

        $lesson->resources()->create([
            'title' => $validated['title'],
            'type' => $validated['kind'],
            'url' => $validated['url'] ?? null,
            'media_id' => $mediaId,
            'order' => ($lesson->resources()->max('order') ?? 0) + 1,
        ]);

        return back()->with('status', 'resource-added');
    }

    public function removeResource(Course $course, Lesson $lesson, LessonResourceModel $resource): RedirectResponse
    {
        $this->authorize('update', $course);

        abort_unless($resource->lesson_id === $lesson->id, 404);

        $resource->delete();

        return back()->with('status', 'resource-removed');
    }

    public function addAttachment(Request $request, Course $course, Lesson $lesson, MediaUploadService $mediaUploadService): RedirectResponse
    {
        $this->authorize('update', $course);

        $request->validate(['file' => ['required', 'file', 'max:20480']]);

        $media = $mediaUploadService->store($request->user(), $request->file('file'), $this->uploadCategory($request->file('file')->getMimeType()), 'private');

        $lesson->attachments()->create([
            'media_id' => $media->id,
            'order' => ($lesson->attachments()->max('order') ?? 0) + 1,
        ]);

        return back()->with('status', 'attachment-added');
    }

    public function removeAttachment(Course $course, Lesson $lesson, LessonAttachment $attachment): RedirectResponse
    {
        $this->authorize('update', $course);

        abort_unless($attachment->lesson_id === $lesson->id, 404);

        $attachment->delete();

        return back()->with('status', 'attachment-removed');
    }

    /**
     * Called from the lesson content editor's image toolbar button — the
     * image is inserted inline into the rich text itself (not listed as a
     * separate resource/attachment), so it's stored public: the URL this
     * returns gets embedded directly into stored HTML and re-rendered
     * as-is on every future page load, where a signed/expiring URL would
     * go dead.
     */
    public function uploadContentImage(Request $request, Course $course, Lesson $lesson, MediaUploadService $mediaUploadService): JsonResponse
    {
        $this->authorize('update', $course);

        $request->validate(['image' => ['required', 'image', 'max:5120']]);

        $media = $mediaUploadService->store($request->user(), $request->file('image'), 'image', 'public');

        return response()->json(['url' => $media->temporaryUrl()]);
    }

    private function uploadCategory(?string $mimeType): string
    {
        return in_array($mimeType, ['application/zip', 'application/x-zip-compressed'], true) ? 'archive' : 'document';
    }
}
