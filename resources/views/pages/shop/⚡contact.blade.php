<?php

use App\Models\Message;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Contact Us')] class extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $subject = '';

    public string $message = '';

    public bool $sent = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    public function mount(): void
    {
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
        }
    }

    public function send(): void
    {
        $validated = $this->validate();

        Message::create($validated);

        $this->reset('subject', 'message');
        $this->sent = true;
    }
};
?>

<div class="mx-auto max-w-2xl px-4 py-10">
    <h1 class="mb-2 text-2xl font-bold text-zinc-900">Contact Us</h1>
    <p class="mb-4 text-sm text-zinc-500">Have a question about an order or a product? Send us a message and we'll get back to you.</p>
    <p class="mb-6 flex items-start gap-2 rounded-lg bg-zinc-100 px-3 py-2 text-sm text-zinc-600">
        <flux:icon.truck class="size-4 shrink-0 translate-y-0.5" /> {{ \App\Support\Shipping::onlineOnlyNotice() }}
    </p>

    @if ($sent)
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            Thanks for reaching out — we've received your message and will respond soon.
        </div>
    @endif

    <form wire:submit="send" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
        <div class="grid gap-4 sm:grid-cols-2">
            <flux:input wire:model="name" label="Full Name" required />
            <flux:input wire:model="email" type="email" label="Email Address" required />
        </div>

        <flux:input wire:model="phone" label="Phone Number (optional)" />
        <flux:input wire:model="subject" label="Subject (optional)" />
        <flux:textarea wire:model="message" label="Message" rows="5" required />

        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">
                Send Message
            </button>
        </div>
    </form>
</div>
