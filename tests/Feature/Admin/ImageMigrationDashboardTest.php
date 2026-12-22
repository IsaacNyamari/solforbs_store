<?php

use App\Jobs\DownloadMediaAsset;
use App\Models\MediaAsset;
use App\Models\User;
use App\Services\Media\MediaMigration;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

test('admins can view the image migration dashboard', function () {
    MediaAsset::factory()->completed()->create();
    MediaAsset::factory()->failed()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.images'))
        ->assertOk()
        ->assertSee('Image Migration')
        ->assertSee('503');
});

test('customers cannot access the image migration dashboard', function () {
    $this->actingAs(User::factory()->create(['role' => 'customer']))
        ->get(route('admin.images'))
        ->assertForbidden();
});

test('queueing a batch dispatches background jobs instead of downloading in the request', function () {
    Queue::fake();
    MediaAsset::factory()->count(3)->create();

    Livewire::actingAs(User::factory()->admin()->create())
        ->test('pages::admin.images')
        ->set('batchSize', 2)
        ->call('queueBatch');

    Queue::assertPushed(DownloadMediaAsset::class, 2);
});

test('pausing stops queueing from the dashboard', function () {
    Queue::fake();
    MediaAsset::factory()->create();

    Livewire::actingAs(User::factory()->admin()->create())
        ->test('pages::admin.images')
        ->call('pause')
        ->call('queueBatch');

    expect(app(MediaMigration::class)->isPaused())->toBeTrue();
    Queue::assertNothingPushed();
});
