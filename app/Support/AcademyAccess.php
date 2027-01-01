<?php

namespace App\Support;

/**
 * Academy staff work in the same data: the team filter is dropped within the Academy screens.
 * Customers must never get the Academy permissions.
 */
class AcademyAccess
{
    private const FORCED = 'academy.shared_forced';

    public static function sharesData(): bool
    {
        $request = request();

        if (!$request->attributes->get(self::FORCED) && !$request->routeIs('admin.academy.*')) {
            return false;
        }

        return self::hasPermission();
    }

    /**
     * For Academy figures shown outside the Academy screens (menu badge).
     */
    public static function shared(callable $callback): mixed
    {
        $attributes = request()->attributes;
        $previous = $attributes->get(self::FORCED);
        $attributes->set(self::FORCED, true);

        try {
            return $callback();
        } finally {
            $attributes->set(self::FORCED, $previous);
        }
    }

    // Queried directly: route model binding runs before the gates are defined (AuthGates).
    public static function hasPermission(): bool
    {
        $user = auth()->user();

        if (!$user) {
            return false;
        }

        $key = 'academy.permission.' . $user->id;
        $attributes = request()->attributes;

        if (!$attributes->has($key)) {
            $attributes->set($key, $user->roles()->whereHas('permissions', fn ($query) => $query->where('title', 'academy_access'))->exists());
        }

        return $attributes->get($key);
    }
}
