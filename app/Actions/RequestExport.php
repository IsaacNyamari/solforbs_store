<?php

namespace App\Actions;

use App\Jobs\GenerateExport;
use App\Models\Export;
use App\Models\User;
use App\Services\Exports\ExportCatalog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class RequestExport
{
    /**
     * Records the request and queues the file. An identical export still
     * being generated is reused instead of queued twice.
     *
     * @param  array{from?: string, to?: string}  $options
     *
     * @throws ValidationException
     */
    public function __invoke(User $user, string $dataset, string $format, array $options = []): Export
    {
        abort_unless($user->isAdmin(), 403);

        if (! array_key_exists($dataset, ExportCatalog::DATASETS) || ! in_array($format, [Export::FORMAT_PDF, Export::FORMAT_EXCEL], true)) {
            throw ValidationException::withMessages(['export' => 'Unknown export.']);
        }

        $options = ExportCatalog::DATASETS[$dataset]['dated'] ? $this->dateOptions($options) : [];

        $existing = Export::query()
            ->where('dataset', $dataset)
            ->where('format', $format)
            ->whereIn('status', [Export::STATUS_PENDING, Export::STATUS_PROCESSING])
            ->get()
            ->first(fn (Export $export) => ($export->options ?? []) === $options);

        if ($existing) {
            return $existing;
        }

        $key = 'exports:'.$user->id;

        if (RateLimiter::tooManyAttempts($key, 10)) {
            throw ValidationException::withMessages(['export' => 'Too many exports requested. Try again in a minute.']);
        }

        RateLimiter::hit($key, 60);

        $export = Export::query()->create([
            'user_id' => $user->id,
            'dataset' => $dataset,
            'format' => $format,
            'options' => $options,
            'status' => Export::STATUS_PENDING,
        ]);

        GenerateExport::dispatch($export->id);

        return $export;
    }

    /**
     * @param  array{from?: string, to?: string}  $options
     * @return array{from: string, to: string}
     *
     * @throws ValidationException
     */
    protected function dateOptions(array $options): array
    {
        try {
            $from = Carbon::parse($options['from'] ?? now()->subDays(29)->toDateString());
            $to = Carbon::parse($options['to'] ?? now()->toDateString());
        } catch (\Throwable) {
            throw ValidationException::withMessages(['export' => 'Choose a valid date range.']);
        }

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to, $from];
        }

        if ($from->diffInDays($to) > 366) {
            throw ValidationException::withMessages(['export' => 'Choose a date range of a year or less.']);
        }

        return ['from' => $from->toDateString(), 'to' => $to->toDateString()];
    }
}
