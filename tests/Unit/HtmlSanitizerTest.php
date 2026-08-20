<?php

use App\Support\Html\HtmlSanitizer;

test('keeps allowed formatting tags', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<h2>Title</h2><p>Some <strong>bold</strong> and <em>italic</em> text.</p><ul><li>One</li><li>Two</li></ul>');

    expect($result)
        ->toContain('<h2>Title</h2>')
        ->toContain('<strong>bold</strong>')
        ->toContain('<em>italic</em>')
        ->toContain('<li>One</li>');
});

test('strips script tags entirely, including their contents', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<p>Before</p><script>alert(document.cookie)</script><p>After</p>');

    expect($result)
        ->not->toContain('script')
        ->not->toContain('alert')
        ->toContain('Before')
        ->toContain('After');
});

test('strips event handler attributes from allowed tags', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<p onclick="alert(1)">Click me</p>');

    expect($result)
        ->not->toContain('onclick')
        ->not->toContain('alert')
        ->toContain('Click me');
});

test('drops a javascript: link href but keeps the link text', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<a href="javascript:alert(1)">Danger</a>');

    expect($result)
        ->not->toContain('javascript:')
        ->toContain('Danger');
});

test('forces safe rel/target on a legitimate link', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<a href="https://example.com">Example</a>');

    expect($result)
        ->toContain('href="https://example.com"')
        ->toContain('target="_blank"')
        ->toContain('rel="noopener noreferrer nofollow"');
});

test('drops an img with a javascript: or data: src', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<p>Before</p><img src="javascript:alert(1)"><p>After</p>');

    expect($result)
        ->not->toContain('<img')
        ->toContain('Before')
        ->toContain('After');
});

test('keeps an img with an https src', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<img src="https://cdn.example.com/lesson.png" alt="Diagram">');

    expect($result)->toContain('src="https://cdn.example.com/lesson.png"')
        ->and($result)->toContain('alt="Diagram"');
});

test('unwraps an unsupported tag but keeps its text', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<div class="ql-align-center">Centered text</div>');

    expect($result)
        ->not->toContain('<div')
        ->toContain('Centered text');
});

test('removes html comments', function () {
    $sanitizer = new HtmlSanitizer;

    $result = $sanitizer->sanitize('<p>Visible</p><!-- <script>alert(1)</script> -->');

    expect($result)
        ->not->toContain('<!--')
        ->not->toContain('script');
});

test('blank or null input sanitizes to null', function () {
    $sanitizer = new HtmlSanitizer;

    expect($sanitizer->sanitize(null))->toBeNull()
        ->and($sanitizer->sanitize(''))->toBeNull()
        ->and($sanitizer->sanitize('   '))->toBeNull();
});
