<?php

use App\Models\Deployment;
use Flux\Flux;
use Illuminate\Foundation\Http\MaintenanceModeBypassCookie;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Deployments')] class extends Component {
    public string $password = '';

    /**
     * Queue a deployment for the scheduler to run. Nothing typed here ever
     * reaches the shell.
     */
    public function deploy(): void
    {
        $this->authorizeAdmin();
        abort_unless((bool) config('deploy.enabled'), 403);
        $this->confirmPassword();

        if (Deployment::query()->whereIn('status', [Deployment::QUEUED, Deployment::RUNNING])->exists()) {
            Flux::toast(variant: 'warning', text: 'A deployment is already waiting or running.');
            Flux::modal('deploy')->close();

            return;
        }

        // While already in maintenance mode the original secret stays in force.
        $secret = app()->isDownForMaintenance()
            ? (app()->maintenanceMode()->data()['secret'] ?? Str::random(40))
            : Str::random(40);

        Deployment::create(['user_id' => auth()->id(), 'status' => Deployment::QUEUED, 'secret' => $secret]);

        // Lets this browser keep watching while the store is in maintenance mode.
        cookie()->queue(MaintenanceModeBypassCookie::create($secret));

        Flux::modal('deploy')->close();
        Flux::toast(variant: 'success', text: 'Deployment queued. It starts within a minute.');
    }

    public function cancelQueued(): void
    {
        $this->authorizeAdmin();
        Deployment::query()->where('status', Deployment::QUEUED)->delete();
        Flux::modal('cancel-deploy')->close();
    }

    public function bringOnline(): void
    {
        $this->authorizeAdmin();
        abort_if(Deployment::query()->where('status', Deployment::RUNNING)->exists(), 409);
        Artisan::call('up');
        Flux::toast(variant: 'success', text: 'The store is back online.');
    }

    public function with(): array
    {
        $deployments = Deployment::query()->with('user')->latest('id')->limit(10)->get();

        return [
            'deployments' => $deployments,
            'latest' => $deployments->first(),
            'enabled' => (bool) config('deploy.enabled'),
            'inMaintenance' => app()->isDownForMaintenance(),
        ];
    }

    private function confirmPassword(): void
    {
        $this->validate(['password' => ['required', 'string']]);
        $key = 'deploy-password:'.auth()->id();
        $password = $this->password;
        $this->reset('password');

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['password' => 'Too many attempts. Wait a minute.']);
        }

        if (! Hash::check($password, auth()->user()->password)) {
            RateLimiter::hit($key);
            throw \Illuminate\Validation\ValidationException::withMessages(['password' => 'That password is not correct.']);
        }

        // The seeded default password must never be able to run server commands.
        if ($password === 'password') {
            throw \Illuminate\Validation\ValidationException::withMessages(['password' => 'Change your default password before deploying.']);
        }

        RateLimiter::clear($key);
    }

    private function authorizeAdmin(): void
    {
        abort_unless((bool) auth()->user()?->isAdmin(), 403);
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8" @if ($latest?->isActive()) wire:poll.4s @endif>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Deployments</h1>
            <p class="text-sm text-zinc-500">
                Pulls the latest <strong>{{ config('deploy.branch') }}</strong> branch, runs migrations and seeders,
                builds the frontend and brings the store back online.
            </p>
        </div>

        @if ($enabled && ! $latest?->isActive())
            <flux:modal.trigger name="deploy">
                <flux:button variant="primary" icon="rocket-launch">Deploy latest</flux:button>
            </flux:modal.trigger>
        @elseif ($latest?->status === Deployment::QUEUED)
            <x-confirm-modal name="cancel-deploy" action="cancelQueued" title="Cancel the queued deployment?" confirm="Cancel it">
                <flux:button>Cancel queued deployment</flux:button>
            </x-confirm-modal>
        @endif
    </div>

    @unless ($enabled)
        <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            Deployments are switched off here. On your live server set <code>DEPLOY_ENABLED=true</code> in
            <code>.env</code> and make sure the Laravel scheduler runs every minute.
        </div>
    @endunless

    @if ($inMaintenance)
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <span>The store is in maintenance mode: customers cannot use it.</span>
            @if ($latest?->status !== Deployment::RUNNING)
                <x-confirm-modal name="bring-online" action="bringOnline" title="Bring the store online?"
                    text="If the last deployment failed, check its output first." confirm="Bring online">
                    <flux:button size="sm">Bring back online</flux:button>
                </x-confirm-modal>
            @endif
        </div>
    @endif

    @if ($latest)
        <div class="mb-6 overflow-hidden rounded-xl border border-zinc-200 bg-white">
            <div class="flex items-center justify-between gap-3 p-4">
                <p class="font-semibold text-zinc-800">Latest deployment #{{ $latest->id }}</p>
                <x-shop.status-badge :status="$latest->status" />
            </div>
            <pre class="max-h-96 overflow-auto bg-zinc-900 p-4 text-xs whitespace-pre-wrap text-zinc-100">{{ $latest->logTail() ?: ($latest->status === Deployment::QUEUED ? 'Waiting for the scheduler...' : 'No output.') }}</pre>
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Requested</th>
                    <th class="px-4 py-3">By</th>
                    <th class="px-4 py-3">Version</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($deployments as $deployment)
                    <tr wire:key="deployment-{{ $deployment->id }}">
                        <td class="px-4 py-3">{{ $deployment->id }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $deployment->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $deployment->user?->name ?? '-' }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $deployment->from_commit ?? '-' }} &rarr; {{ $deployment->to_commit ?? '-' }}</td>
                        <td class="px-4 py-3"><x-shop.status-badge :status="$deployment->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-zinc-400">No deployments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <flux:modal name="deploy" class="w-full max-w-md">
        <form wire:submit="deploy" class="space-y-5">
            <div>
                <flux:heading size="lg">Deploy the latest version?</flux:heading>
                <flux:text class="mt-2">The store is unavailable to customers while this runs. Enter your password to confirm.</flux:text>
            </div>
            <flux:input wire:model="password" type="password" label="Your password" />
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">Cancel</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">Deploy</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
