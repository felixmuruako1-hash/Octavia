<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Enums\UserRole;
use App\Support\Enums\UserStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

    public function create(Request $request): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.create', ['roles' => UserRole::cases()]);
    }

    /**
     * Staff/learner accounts provisioned here skip self-registration
     * entirely (prompt.md §19: mentor/instructor/moderator/administrator
     * accounts are never self-selected at signup — CreateNewUser only
     * ever assigns Learner). The admin vouches for the account, so it's
     * created pre-verified with a random, unknown password; the new user
     * sets their own password via the standard "forgot password" email
     * flow rather than the admin ever handling — let alone choosing —
     * their credentials.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make(Str::password(32)),
            'status' => UserStatus::Active,
        ]);

        // email_verified_at isn't in $fillable (mass assignment there would
        // let any other create() path silently self-verify), so it's set
        // directly here, the one place an account is meant to start
        // pre-verified.
        $user->forceFill(['email_verified_at' => now()])->save();

        $user->assignRole($validated['role']);

        Password::sendResetLink(['email' => $user->email]);

        return redirect()->route('admin.users.show', $user)->with('status', 'user-created');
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
