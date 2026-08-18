<?php

namespace App\Http\Controllers\Community;

use App\Domain\Community\Actions\CreateComment;
use App\Domain\Community\Actions\CreatePost;
use App\Domain\Community\Actions\ToggleBookmark;
use App\Domain\Community\Actions\ToggleReaction;
use App\Domain\Community\Models\CommunityBookmark;
use App\Domain\Community\Models\CommunityCategory;
use App\Domain\Community\Models\CommunityPost;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommunityPostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = CommunityPost::ordered()
            ->with(['author', 'category'])
            ->when($request->string('category')->value(), fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->cursorPaginate(15);

        return view('community.index', [
            'posts' => $posts,
            'categories' => CommunityCategory::orderBy('order')->get(),
        ]);
    }

    public function store(Request $request, CreatePost $createPost): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:20000'],
            'category_id' => ['nullable', 'exists:community_categories,id'],
            'tags' => ['nullable', 'string'],
        ]);

        $tags = $validated['tags'] ? array_map('trim', explode(',', $validated['tags'])) : [];

        $post = $createPost->handle($request->user(), $validated['title'], $validated['body'], $validated['category_id'] ?? null, $tags);

        return redirect()->route('community.show', $post);
    }

    public function show(Request $request, CommunityPost $post): View
    {
        $post->increment('views_count');

        $post->load(['author', 'category', 'tags', 'comments.author', 'comments.replies.author']);

        return view('community.show', [
            'post' => $post,
            'hasReacted' => $post->reactions()->where('user_id', $request->user()->id)->exists(),
            'hasBookmarked' => CommunityBookmark::where(['user_id' => $request->user()->id, 'community_post_id' => $post->id])->exists(),
        ]);
    }

    public function comment(Request $request, CommunityPost $post, CreateComment $createComment): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'parent_id' => ['nullable', 'exists:community_comments,id'],
        ]);

        $createComment->handle($request->user(), $post, $validated['body'], $validated['parent_id'] ?? null);

        return redirect()->route('community.show', $post);
    }

    public function react(Request $request, CommunityPost $post, ToggleReaction $toggleReaction): RedirectResponse
    {
        $toggleReaction->handle($request->user(), $post);

        return back();
    }

    public function bookmark(Request $request, CommunityPost $post, ToggleBookmark $toggleBookmark): RedirectResponse
    {
        $toggleBookmark->handle($request->user(), $post);

        return back();
    }
}
