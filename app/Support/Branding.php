<?php

namespace App\Support;

class Branding
{
    /**
     * Imported product/category descriptions reference the original store's
     * name. Replace it with this store's own name wherever that content is
     * displayed, so it stays correct even if the store is renamed later.
     */
    public static function apply(?string $text): ?string
    {
        if ($text === null || $text === '') {
            return $text;
        }

        return str_ireplace(
            ['Rapidtech Networks Limited', 'Rapidtech'],
            [config('app.name'), config('app.name')],
            $text
        );
    }
}
