<?php

use App\Domain\Courses\Models\LessonVideo;

test('parses a standard watch url', function () {
    expect(LessonVideo::parseYoutubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'))->toBe('dQw4w9WgXcQ');
});

test('parses a watch url with extra query params', function () {
    expect(LessonVideo::parseYoutubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=42s&list=xyz'))->toBe('dQw4w9WgXcQ');
});

test('parses a youtu.be short link', function () {
    expect(LessonVideo::parseYoutubeId('https://youtu.be/dQw4w9WgXcQ'))->toBe('dQw4w9WgXcQ');
});

test('parses an embed url', function () {
    expect(LessonVideo::parseYoutubeId('https://www.youtube.com/embed/dQw4w9WgXcQ'))->toBe('dQw4w9WgXcQ');
});

test('parses a shorts url', function () {
    expect(LessonVideo::parseYoutubeId('https://www.youtube.com/shorts/dQw4w9WgXcQ'))->toBe('dQw4w9WgXcQ');
});

test('parses a mobile subdomain url', function () {
    expect(LessonVideo::parseYoutubeId('https://m.youtube.com/watch?v=dQw4w9WgXcQ'))->toBe('dQw4w9WgXcQ');
});

test('returns null for a non-youtube url', function () {
    expect(LessonVideo::parseYoutubeId('https://cdn.example.com/lesson.mp4'))->toBeNull();
});

test('returns null for a bare youtube.com homepage link', function () {
    expect(LessonVideo::parseYoutubeId('https://www.youtube.com/'))->toBeNull();
});

test('isYoutube and embed/thumbnail urls reflect the provider', function () {
    $youtube = new LessonVideo(['provider' => 'youtube', 'external_id' => 'dQw4w9WgXcQ']);
    $upload = new LessonVideo(['provider' => 'upload']);

    expect($youtube->isYoutube())->toBeTrue()
        ->and($youtube->youtubeEmbedUrl())->toBe('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0')
        ->and($youtube->youtubeThumbnailUrl())->toBe('https://img.youtube.com/vi/dQw4w9WgXcQ/maxresdefault.jpg')
        ->and($upload->isYoutube())->toBeFalse()
        ->and($upload->youtubeEmbedUrl())->toBeNull();
});
