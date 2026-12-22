<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Reads customizable storefront text, transparently preferring an admin's
 * unsaved Customizer draft (session-scoped) over the persisted Setting when
 * the current request is an admin previewing that draft.
 */
class SiteContent
{
    public static function get(string $key, ?string $default = null): ?string
    {
        $draft = self::activeDraft();

        if ($draft !== null && array_key_exists($key, $draft)) {
            return $draft[$key];
        }

        return Setting::get($key, $default);
    }

    /**
     * @return array<string, string>|null
     */
    protected static function activeDraft(): ?array
    {
        if (! request()->boolean('customize_preview')) {
            return null;
        }

        if (! (auth()->user()?->isAdmin() ?? false)) {
            return null;
        }

        return session('customizer_draft');
    }
}
