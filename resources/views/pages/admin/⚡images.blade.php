<?php

use App\Models\MediaAsset;
use App\Models\Setting;
use App\Services\Media\MediaMigration;
use Flux\Flux;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Number;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Image Migration')] class extends Component {
    public int $batchSize = 200;

    /**
     * Bulk actions only queue background jobs (never download inside the web
     * request) and are rate limited per admin.
     */
    public function queueBatch(MediaMigration $migration): void
    {
        $this->authorizeBulkAction();

        $this->validate(['batchSize' => ['required', 'integer', 'min:1', 'max:2000']]);

        if ($migration->isPaused()) {
            Flux::toast(variant: 'warning', text: 'Migration is paused. Resume it first.');

            return;
        }

        $count = $migration->run(limit: $this->batchSize, batchSize: 100);

        Flux::toast(variant: 'success', text: "Queued {$count} images for download.");
    }

    public function retryFailed(MediaMigration $migration): void
    {
        $this->authorizeBulkAction();

        if ($migration->isPaused()) {
            Flux::toast(variant: 'warning', text: 'Migration is paused. Resume it first.');

            return;
        }

        $this->validate(['batchSize' => ['required', 'integer', 'min:1', 'max:2000']]);

        $count = $migration->retryFailed(limit: $this->batchSize);

        Flux::toast(variant: 'success', text: "Queued {$count} images, including retryable failures.");
    }

    public function pause(MediaMigration $migration): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $migration->pause();
        Flux::toast(text: 'Image migration paused. Queued jobs will wait until resumed.');
    }

    public function resume(MediaMigration $migration): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $migration->resume();
        Flux::toast(variant: 'success', text: 'Image migration resumed.');
    }

    protected function authorizeBulkAction(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $key = 'media-migration:' . auth()->id();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            abort(429, 'Too many migration requests. Try again in a minute.');
        }

        RateLimiter::hit($key, 60);
    }

    public function with(MediaMigration $migration): array
    {
        return [
            'stats' => $migration->stats(),
            'paused' => $migration->isPaused(),
            'lastRun' => Setting::get(MediaMigration::LAST_RUN_SETTING),
            'hosts' => array_slice($migration->sourceHosts(), 0, 10),
            'failures' => MediaAsset::query()->where('status', MediaAsset::STATUS_FAILED)->latest('last_attempted_at')->limit(10)->get(),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8" wire:poll.15s>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Image Migration</h1>
            <p class="text-sm text-zinc-500">
                Downloads external product images to this server in background jobs.
                Last run: {{ $lastRun ? \Illuminate\Support\Carbon::parse($lastRun)->diffForHumans() : 'never' }}
            </p>
        </div>

        @if ($paused)
            <flux:button wire:click="resume" variant="primary" icon="play">Resume</flux:button>
        @else
            <flux:button wire:click="pause" icon="pause">Pause</flux:button>
        @endif
    </div>

    @if ($paused)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            Migration is paused. Queued downloads are held back until you resume.
        </div>
    @endif

    <div class="mb-6 rounded-xl border border-zinc-200 bg-white p-5">
        <div class="mb-2 flex justify-between text-sm">
            <span class="font-medium text-zinc-700">Progress</span>
            <span class="text-zinc-500">{{ number_format($stats['completed']) }} / {{ number_format($stats['total']) }} ({{ $stats['progress'] }}%)</span>
        </div>
        <div class="h-3 overflow-hidden rounded-full bg-zinc-100" role="progressbar" aria-valuenow="{{ $stats['progress'] }}" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full bg-teal-600" style="width: {{ $stats['progress'] }}%"></div>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach ([
            'Images discovered' => number_format($stats['total']),
            'Pending' => number_format($stats['pending'] + $stats['processing']),
            'Downloaded' => number_format($stats['completed']),
            'Failed' => number_format($stats['failed']),
            'Permanent failures' => number_format($stats['permanent_failures']),
            'Missing local files' => number_format($stats['missing']),
            'Storage used' => Number::fileSize($stats['storage_bytes'], 1),
            'Rows awaiting discovery' => number_format($stats['unlinked_products'] + $stats['unlinked_images']),
        ] as $label => $value)
            <div class="rounded-xl border border-zinc-200 bg-white p-4">
                <p class="text-xs font-medium text-zinc-500 uppercase">{{ $label }}</p>
                <p class="mt-1 text-xl font-bold text-zinc-900">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mb-6 rounded-xl border border-zinc-200 bg-white p-5">
        <h2 class="mb-3 font-bold text-zinc-900">Run</h2>
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label for="batch-size" class="mb-1 block text-xs font-medium text-zinc-500">Images to queue</label>
                <input id="batch-size" type="number" min="1" max="2000" wire:model="batchSize"
                    class="w-32 rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
            </div>
            <x-confirm-modal name="queue-batch" action="queueBatch" title="Queue this batch of image downloads?" confirm="Queue batch" variant="primary">
                <flux:button variant="primary" icon="arrow-down-tray">
                    Queue batch
                </flux:button>
            </x-confirm-modal>
            <x-confirm-modal name="retry-failed" action="retryFailed" title="Retry failed downloads?" confirm="Retry" text="Retryable failures are reset and queued again." variant="primary">
                <flux:button icon="arrow-path">
                    Retry failed
                </flux:button>
            </x-confirm-modal>
        </div>
        @error('batchSize')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
        <p class="mt-3 text-xs text-zinc-500">
            Jobs run on the queue worker (<code>php artisan queue:work</code>). For the full catalogue use
            <code>php artisan products:images-migrate --batch=100</code> on the server.
        </p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-3 font-bold text-zinc-900">Recent failures</h2>
            @forelse ($failures as $failure)
                <div class="border-b border-zinc-100 py-2 text-sm last:border-0">
                    <p class="truncate text-zinc-700" title="{{ $failure->source_url }}">{{ $failure->source_url }}</p>
                    <p class="text-xs text-red-600">{{ $failure->error }} &middot; {{ $failure->attempts }} {{ Str::plural('attempt', $failure->attempts) }}{{ $failure->permanent_failure ? ' · permanent' : '' }}</p>
                </div>
            @empty
                <p class="text-sm text-zinc-400">No failures.</p>
            @endforelse
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-3 font-bold text-zinc-900">Image sources</h2>
            @forelse ($hosts as $host)
                <div class="flex items-center justify-between border-b border-zinc-100 py-2 text-sm last:border-0">
                    <span class="text-zinc-700">{{ $host['host'] }}</span>
                    <span class="flex items-center gap-2">
                        <span class="text-zinc-500">{{ number_format($host['images']) }}</span>
                        @if (! $host['trusted'])
                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">Rights review</span>
                        @endif
                    </span>
                </div>
            @empty
                <p class="text-sm text-zinc-400">No images discovered yet.</p>
            @endforelse
        </div>
    </div>
</div>
