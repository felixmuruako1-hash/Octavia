<?php

namespace App\Support\Html;

use DOMComment;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

/**
 * Allowlist HTML sanitizer for lesson content authored via the admin rich
 * text editor. No purifier package is installed, and pulling one in for a
 * single call site is more than this needs — DOMDocument (bundled with the
 * `dom`/`libxml` extensions already required elsewhere) is enough to walk
 * the tree and drop anything not explicitly allowed.
 *
 * Content authors are admins/instructors, not arbitrary users, but the
 * sanitized output is rendered unescaped to every learner who opens the
 * lesson — a compromised or careless author account should not be able to
 * plant stored XSS that runs in every viewer's session.
 */
class HtmlSanitizer
{
    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_TAGS = [
        'p' => [],
        'br' => [],
        'hr' => [],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'u' => [],
        's' => [],
        'h2' => [],
        'h3' => [],
        'h4' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'blockquote' => [],
        'pre' => [],
        'code' => [],
        'a' => ['href', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height'],
    ];

    /**
     * Tags removed along with their entire contents (never merely unwrapped)
     * — unlike an unsupported formatting tag, unwrapping these would leave
     * their (potentially dangerous) text/script content behind.
     *
     * @var list<string>
     */
    private const STRIP_ENTIRELY = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'svg', 'math', 'link', 'meta'];

    public function sanitize(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $document = new DOMDocument;

        $previous = libxml_use_internal_errors(true);
        // The mb_convert_encoding wrapper is the standard workaround for
        // DOMDocument::loadHTML mangling multibyte UTF-8 without an
        // explicit meta charset in the fragment.
        $document->loadHTML(
            '<?xml encoding="utf-8"?><!DOCTYPE html><html><body>'.$html.'</body></html>',
            LIBXML_NOERROR | LIBXML_NOWARNING
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $body = $document->getElementsByTagName('body')->item(0);

        if (! $body) {
            return null;
        }

        $this->cleanChildren($body);

        $output = '';
        foreach (iterator_to_array($body->childNodes) as $child) {
            $output .= $document->saveHTML($child);
        }

        $output = trim($output);

        return $output === '' ? null : $output;
    }

    private function cleanChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            $this->cleanNode($node);
        }
    }

    private function cleanNode(DOMNode $node): void
    {
        if ($node instanceof DOMComment) {
            $node->parentNode?->removeChild($node);

            return;
        }

        if ($node instanceof DOMText) {
            return;
        }

        if (! $node instanceof DOMElement) {
            $node->parentNode?->removeChild($node);

            return;
        }

        $tag = strtolower($node->tagName);

        if (in_array($tag, self::STRIP_ENTIRELY, true)) {
            $node->parentNode?->removeChild($node);

            return;
        }

        if (! array_key_exists($tag, self::ALLOWED_TAGS)) {
            // Unsupported formatting tag (e.g. a bare <div>/<span> from a
            // paste) — drop the tag but keep its children/text in place.
            $this->cleanChildren($node);
            $this->unwrap($node);

            return;
        }

        $this->stripDisallowedAttributes($node, self::ALLOWED_TAGS[$tag]);

        if ($tag === 'a') {
            $this->sanitizeAnchor($node);
        }

        if ($tag === 'img') {
            $this->sanitizeImage($node);
        }

        $this->cleanChildren($node);
    }

    /**
     * @param  list<string>  $allowed
     */
    private function stripDisallowedAttributes(DOMElement $node, array $allowed): void
    {
        foreach (iterator_to_array($node->attributes ?? []) as $attribute) {
            if (! in_array(strtolower($attribute->name), $allowed, true)) {
                $node->removeAttribute($attribute->name);
            }
        }
    }

    private function sanitizeAnchor(DOMElement $node): void
    {
        $href = $node->getAttribute('href');

        if ($href === '' || ! $this->hasSafeScheme($href)) {
            $node->removeAttribute('href');
        }

        $node->setAttribute('target', '_blank');
        $node->setAttribute('rel', 'noopener noreferrer nofollow');
    }

    private function sanitizeImage(DOMElement $node): void
    {
        $src = $node->getAttribute('src');

        if ($src === '' || ! $this->hasSafeScheme($src)) {
            $node->parentNode?->removeChild($node);
        }
    }

    /**
     * http(s) only — no `javascript:`, `data:`, or `vbscript:` URIs. A
     * scheme-relative or root-relative URL (no `:` before the first `/`)
     * is treated as safe too.
     */
    private function hasSafeScheme(string $url): bool
    {
        $url = trim($url);

        if (! str_contains($url, ':')) {
            return true;
        }

        return (bool) preg_match('/^(https?):/i', $url);
    }

    private function unwrap(DOMElement $node): void
    {
        $parent = $node->parentNode;

        if (! $parent) {
            return;
        }

        foreach (iterator_to_array($node->childNodes) as $child) {
            $parent->insertBefore($child, $node);
        }

        $parent->removeChild($node);
    }
}
