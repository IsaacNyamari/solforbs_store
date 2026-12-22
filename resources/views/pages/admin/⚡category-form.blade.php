<?php

use App\Models\Category;
use Flux\Flux;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Category')] class extends Component {
    public ?Category $category = null;

    public string $name = '';

    public string $slug = '';

    public ?string $imageUrl = null;

    public bool $slugManuallyEdited = false;

    public function mount(?Category $category = null): void
    {
        $this->category = $category;

        if ($category) {
            $this->name = $category->name;
            $this->slug = $category->slug;
            $this->imageUrl = $category->image_url;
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
            'slug' => ['required', 'string', 'max:250', 'alpha_dash', 'unique:categories,slug,' . ($this->category?->id ?? 'NULL')],
            'imageUrl' => ['nullable', 'url', 'max:2048'],
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        $category = Category::updateOrCreate(
            ['id' => $this->category?->id],
            [
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'image_url' => $validated['imageUrl'],
            ],
        );

        Flux::toast(variant: 'success', text: $this->category ? 'Category updated.' : 'Category created.');

        $this->redirect(route('admin.categories.edit', $category), navigate: true);
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <a href="{{ route('admin.categories.index') }}" wire:navigate
        class="mb-4 inline-flex items-center gap-1.5 text-sm text-teal-700 hover:underline">
        <flux:icon.chevron-left class="size-4" />
        Back to Categories
    </a>

    <h1 class="mb-6 text-xl font-bold text-zinc-900">{{ $category ? 'Edit Category' : 'New Category' }}</h1>

    <form wire:submit="save" class="space-y-6">
        <div class="grid gap-4 rounded-xl border border-zinc-200 bg-white p-5 sm:grid-cols-2">
            <flux:input wire:model.live.debounce.300ms="name" label="Category Name" required />
            <flux:input wire:model="slug" label="Slug" description="Used in the category URL." required />

            <div class="sm:col-span-2">
                <flux:input wire:model="imageUrl" label="Image URL (optional)" placeholder="https://..." />
            </div>

            @if ($imageUrl)
                <img src="{{ $category && $imageUrl === $category->image_url ? $category->displayImageUrl(320) : $imageUrl }}" alt="" class="h-20 w-20 rounded-lg border border-zinc-200 object-cover" />
            @endif
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">
                {{ $category ? 'Save Changes' : 'Create Category' }}
            </button>
        </div>
    </form>
</div>
