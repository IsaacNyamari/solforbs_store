<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;

class EnvironmentSettingsService
{
    /**
     * Environment keys that must never be edited through the admin UI,
     * because changing them would break encryption or the running app.
     */
    private const PROTECTED_KEYS = ['APP_KEY', 'APP_ENV'];

    public function __construct(private readonly ?string $envPath = null) {}

    public function get(string $key, ?string $default = null): ?string
    {
        return $this->all()[$key] ?? $default;
    }

    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        $values = [];

        foreach ($this->lines() as $line) {
            $parsed = $this->parseLine($line);

            if ($parsed) {
                $values[$parsed[0]] = $parsed[1];
            }
        }

        return $values;
    }

    /**
     * @param  array<string, string|null>  $updates
     */
    public function set(array $updates): void
    {
        $updates = collect($updates)
            ->except(self::PROTECTED_KEYS)
            ->all();

        if ($updates === []) {
            return;
        }

        $lines = $this->lines();
        $handled = [];

        foreach ($lines as $i => $line) {
            $parsed = $this->parseLine($line);

            if ($parsed && array_key_exists($parsed[0], $updates)) {
                $lines[$i] = $parsed[0].'='.$this->quote($updates[$parsed[0]]);
                $handled[$parsed[0]] = true;
            }
        }

        foreach ($updates as $key => $value) {
            if (! isset($handled[$key])) {
                $lines[] = $key.'='.$this->quote($value);
            }
        }

        file_put_contents($this->path(), implode(PHP_EOL, $lines).PHP_EOL);

        foreach ($updates as $key => $value) {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        Artisan::call('config:clear');
    }

    public function isProtected(string $key): bool
    {
        return in_array($key, self::PROTECTED_KEYS, true);
    }

    /**
     * @return array<int, string>
     */
    private function lines(): array
    {
        return file_exists($this->path())
            ? (file($this->path(), FILE_IGNORE_NEW_LINES) ?: [])
            : [];
    }

    private function path(): string
    {
        return $this->envPath ?? base_path('.env');
    }

    /**
     * @return array{0: string, 1: string}|null
     */
    private function parseLine(string $line): ?array
    {
        $trimmed = trim($line);

        if ($trimmed === '' || str_starts_with($trimmed, '#') || ! str_contains($line, '=')) {
            return null;
        }

        [$key, $value] = explode('=', $line, 2);

        return [trim($key), $this->unquote(trim($value))];
    }

    private function quote(?string $value): string
    {
        $value ??= '';

        if ($value === '' || preg_match('/\s|#|"/', $value)) {
            return '"'.str_replace('"', '\\"', $value).'"';
        }

        return $value;
    }

    private function unquote(string $value): string
    {
        if (strlen($value) >= 2 && $value[0] === '"' && str_ends_with($value, '"')) {
            return str_replace('\\"', '"', substr($value, 1, -1));
        }

        return $value;
    }
}
