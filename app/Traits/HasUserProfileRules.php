<?php

namespace App\Traits;

/**
 * Validation rules for creating a user account. Shared by the requests that create users
 * (StoreUserRequest for admins, RegisterRequest for self-registration), so they can't drift apart.
 */
trait HasUserProfileRules
{
    /**
     * @return array<string, array<int, string>>
     */
    protected function newUserRules(): array
    {
        return [
            'first_name' => ['required', 'string', 'between:2,50'], // Example: Tamer
            'last_name' => ['required', 'string', 'between:2,50'],
            'email' => ['required', 'string', 'email', 'max:75', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'date_of_birth' => ['required', 'date_format:Y-m-d', 'before:' . now()->format('Y-m-d')],
            'gender' => ['required', 'boolean'],
            'username' => ['required', 'string', 'max:20', 'unique:users,username'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
