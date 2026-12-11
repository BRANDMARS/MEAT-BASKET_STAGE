<?php

namespace App\Support;

use App\Models\User;

/** Where each type of account lands after signing in. */
class AuthRedirect
{
    public static function homeFor(?User $user): string
    {
        return match ($user?->type) {
            'admin'   => route('admin.home'),
            'manager' => route('manager.home'),
            default   => route('home'),
        };
    }
}
