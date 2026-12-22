<?php

namespace Database\Factories;

use App\Models\MediaAsset;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MediaAsset>
 */
class MediaAssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $url = 'https://images.example.com/'.fake()->unique()->uuid().'.jpg';

        return [
            'source_url' => $url,
            'source_url_hash' => MediaAsset::hashUrl($url),
            'source_host' => 'images.example.com',
            'status' => MediaAsset::STATUS_PENDING,
            'attempts' => 0,
        ];
    }

    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            $directory = 'products/'.substr($attributes['source_url_hash'], 0, 2).'/'.substr($attributes['source_url_hash'], 2, 2).'/'.$attributes['source_url_hash'];

            return [
                'status' => MediaAsset::STATUS_COMPLETED,
                'path' => $directory.'/original.jpg',
                'variants' => [
                    ['width' => 320, 'height' => 320, 'webp' => $directory.'/w320.webp', 'avif' => null],
                    ['width' => 640, 'height' => 640, 'webp' => $directory.'/w640.webp', 'avif' => null],
                ],
                'mime_type' => 'image/jpeg',
                'width' => 800,
                'height' => 800,
                'size_bytes' => 1000,
                'variants_size_bytes' => 500,
                'downloaded_at' => now(),
            ];
        });
    }

    public function failed(bool $permanent = false): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MediaAsset::STATUS_FAILED,
            'permanent_failure' => $permanent,
            'attempts' => 1,
            'error' => 'Remote server responded with HTTP 503.',
        ]);
    }
}
