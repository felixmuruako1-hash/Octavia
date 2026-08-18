<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Enums\UserStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('roles')
            ->when($request->string('search')->value(), fn ($q, $search) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
            ->when($request->string('role')->value(), fn ($q, $role) => $q->role($role))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', ['users' => $users]);
    }

    public function show(User $user): View
    {
        $user->load(['roles', 'courseEnrollments.course', 'certificates']);

        return view('admin.users.show', ['user' => $user]);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $this->authorize('suspend', $user);

        // Belt-and-braces beyond UserPolicy::suspend()'s own self-check:
        // DomainServiceProvider's Gate::before gives administrators a
        // blanket bypass of every ordinary policy, which would otherwise
        // let an admin lock themselves out entirely. This one invariant
        // is enforced here regardless of that bypass.
        abort_if($request->user()->is($user), 403, 'You cannot change your own account status.');

        $validated = $request->validate(['status' => ['required', 'in:active,suspended,deactivated']]);

        $user->update(['status' => UserStatus::from($validated['status'])]);

        return back()->with('status', 'user-updated');
    }
}
