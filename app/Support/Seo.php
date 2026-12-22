<?php

namespace App\Support;

/**
 * Request-scoped holder for the current page's SEO metadata. Page components
 * fill it (via <x-seo.meta>) while rendering, and the layout's <head> reads it
 * afterwards, so titles, canonicals and robots directives land in the initial
 * server-rendered HTML rather than being patched in with JavaScript.
 */
class Seo
{
    public ?string $title = null;

    public ?string $description = null;

    public ?string $canonical = null;

    public ?string $robots = null;

    public ?string $image = null;

    public string $type = 'website';

    /**
     * Optional social-share overrides (og:/twitter: tags); fall back to the title and description.
     */
    public ?string $ogTitle = null;

    public ?string $ogDescription = null;

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $jsonLd = [];

    /**
     * @param  array{title?: ?string, description?: ?string, canonical?: ?string, robots?: ?string, image?: ?string, type?: ?string, ogTitle?: ?string, ogDescription?: ?string}  $attributes
     */
    public function fill(array $attributes): static
    {
        foreach ($attributes as $key => $value) {
            if ($value !== null && property_exists($this, $key)) {
                $this->{$key} = $value;
            }
        }

        return $this;
    }

    /**
     * @param  array<string, mixed>  $schema
     */
    public function addJsonLd(array $schema): static
    {
        $this->jsonLd[] = $schema;

        return $this;
    }

    public function fullTitle(?string $layoutTitle = null): string
    {
        $title = $this->title ?? $layoutTitle;
        $storeName = (string) config('app.name');

        return filled($title) ? $title.' - '.$storeName : $storeName;
    }

    public function metaDescription(): string
    {
        return self::clean($this->description ?? (string) config('seo.default_description'), 160);
    }

    public function socialTitle(?string $layoutTitle = null): string
    {
        return filled($this->ogTitle) ? trim($this->ogTitle) : $this->fullTitle($layoutTitle);
    }

    public function socialDescription(): string
    {
        return filled($this->ogDescription) ? self::clean($this->ogDescription, 200) : $this->metaDescription();
    }

    public function canonicalUrl(): string
    {
        return $this->canonical ?? url()->current();
    }

    public function robotsDirective(?string $layoutRobots = null): string
    {
        if (! config('seo.indexable')) {
            return 'noindex, nofollow';
        }

        if ($layoutRobots !== null) {
            return $layoutRobots;
        }

        if (request()->routeIs(...config('seo.noindex_routes'))) {
            return 'noindex, nofollow';
        }

        return $this->robots ?? 'index, follow, max-image-preview:large';
    }

    public function isIndexable(?string $layoutRobots = null): bool
    {
        return ! str_contains($this->robotsDirective($layoutRobots), 'noindex');
    }

    /**
     * Turns stored HTML/plain text into a single readable line, cut on a word boundary.
     */
    public static function clean(?string $text, int $limit = 160): string
    {
        $plain = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = trim((string) preg_replace('/\s+/u', ' ', $plain));

        if (mb_strlen($plain) <= $limit) {
            return $plain;
        }

        $cut = mb_substr($plain, 0, $limit - 1);
        $lastSpace = mb_strrpos($cut, ' ');

        return rtrim($lastSpace !== false && $lastSpace > $limit * 0.6 ? mb_substr($cut, 0, $lastSpace) : $cut, ' ,.;:-').'…';
    }

    /**
     * @param  array<string, mixed>  $schema
     */
    public static function encodeJsonLd(array $schema): string
    {
        return (string) json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
