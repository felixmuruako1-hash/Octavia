<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Support\Enums\UserRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            // Nullable here deliberately: plain Fortify registration never
            // sends this field. Flows that need a phone number (cohort
            // signup) enforce their own 'required' rule before this action
            // is ever called, so create() always gets a value in practice
            // for those, without this shared action diverging per-caller.
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => $this->passwordRules(),
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $input['phone'] ?? null,
            'password' => Hash::make($input['password']),
        ]);

        // Self-registration always yields a learner. Mentor/instructor/
        // moderator/administrator accounts are provisioned by an admin
        // (prompt.md §19) — never self-selected at signup.
        $user->assignRole(UserRole::Learner->value);

        return $user;
    }
}
