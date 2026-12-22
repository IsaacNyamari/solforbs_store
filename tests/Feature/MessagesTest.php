<?php

use App\Models\Message;
use App\Models\User;
use Livewire\Livewire;

test('a visitor can submit the contact form', function () {
    Livewire::test('pages::shop.contact')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('subject', 'Order question')
        ->set('message', 'Where is my order?')
        ->call('send')
        ->assertSet('sent', true);

    $this->assertDatabaseHas('messages', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'subject' => 'Order question',
    ]);
});

test('admin can view and read a message', function () {
    $admin = User::factory()->admin()->create();
    $message = Message::factory()->create(['is_read' => false]);

    Livewire::actingAs($admin)
        ->test('pages::admin.messages')
        ->call('open', $message->id)
        ->assertSet('openMessageId', $message->id);

    expect($message->fresh()->is_read)->toBeTrue();
});

test('admin can mark a message as replied', function () {
    $admin = User::factory()->admin()->create();
    $message = Message::factory()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.messages')
        ->call('markReplied', $message->id);

    expect($message->fresh()->replied_at)->not->toBeNull();
});

test('non admins cannot access the messages inbox', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.messages.index'));

    $response->assertForbidden();
});
