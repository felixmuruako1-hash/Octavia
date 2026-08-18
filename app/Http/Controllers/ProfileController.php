<?php

namespace App\Http\Controllers;

use App\Domain\Media\Services\MediaUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function updateAvatar(Request $request, MediaUploadService $mediaUploadService): RedirectResponse
    {
        $request->validate(['avatar' => ['required', 'image', 'max:5120']]);

        $media = $mediaUploadService->store($request->user(), $request->file('avatar'), 'image', 'public');

        $request->user()->update(['avatar_path' => $media->path]);

        return back()->with('status', 'avatar-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
