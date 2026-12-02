<?php

namespace App\Filament\Support;

/**
 * Gate a Filament resource by role. Override allowedRoles() in the resource.
 * Default = content staff. admin always passes.
 */
trait RoleAccess
{
    /** @return array<string> */
    public static function allowedRoles(): array
    {
        return ['admin', 'manager', 'editor'];
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user && $user->hasAnyRole(array_merge(['admin'], static::allowedRoles()));
    }
}
