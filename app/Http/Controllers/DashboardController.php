<?php

namespace App\Http\Controllers;

use App\Support\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Fortify's `home` redirect target. Routes each authenticated user to
     * the dashboard shell built for their primary role — a learner never
     * sees the admin console and vice versa (prompt.md §44/§19).
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return match (true) {
            $user->hasRole(UserRole::Administrator->value) => view('dashboard.admin'),
            $user->hasRole(UserRole::Mentor->value) => view('dashboard.mentor'),
            default => view('dashboard.student'),
        };
    }
}
