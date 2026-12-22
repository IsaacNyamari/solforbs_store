<?php

use App\Models\Brand;
use Flux\Flux;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Brand')] class extends Component {
    public ?Brand $brand = null;

    public string $name = '';

    public string $slug = '';

    public bool $slugManuallyEdited = false;

    public function mount(?Brand $brand = null): void
    {
        $this->brand = $brand;

        if ($brand) {
            $this->name = $brand->name;
            $this->slug = $brand->slug;
            $this->slugManuallyEdited = true;
        }
    }

    public function updatedName(string $value): void
    {
        if (!$this->slugManuallyEdited) {
            $this->slug = Str::slug($value);
        }
    }

    public function updatedSlug(): void
    {
        $this->slugManuallyEdited = true;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:250'],
            'slug' => ['required', 'string', 'max:250', 'alpha_dash', 'unique:brands,slug,' . ($this->brand?->id ?? 'NULL')],
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        $brand = Brand::updateOrCreate(['id' => $this->brand?->id], ['name' => $validated['name'], 'slug' => $validated['slug']]);

        Flux::toast(variant: 'success', text: $this->brand ? 'Brand updated.' : 'Brand created.');

        $this->redirect(route('admin.brands.edit', $brand), navigate: true);
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <a href="{{ route('admin.brands.index') }}" wire:navigate
        class="mb-4 inline-flex items-center gap-1.5 text-sm text-teal-700 hover:underline">
        <flux:icon.chevron-left class="size-4" />
        Back to Brands
    </a>

    <h1 class="mb-6 text-xl font-bold text-zinc-900">{{ $brand ? 'Edit Brand' : 'New Brand' }}</h1>

    <form wire:submit="save" class="space-y-6">
        <div class="grid gap-4 rounded-xl border border-zinc-200 bg-white p-5 sm:grid-cols-2">
            <flux:input wire:model.live.debounce.300ms="name" label="Brand Name" required />
            <flux:input wire:model="slug" label="Slug" description="Used in the brand URL." required />
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">
                {{ $brand ? 'Save Changes' : 'Create Brand' }}
            </button>
        </div>
    </form>
</div>
