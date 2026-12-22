<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\Admin\DashboardMetrics;
use App\Services\Assistant\ShoppingAssistant;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

beforeEach(function () {
    config([
        'services.gemini.key' => 'test-gemini-key',
        'services.gemini.models' => ['gemini-flash-lite-latest', 'gemini-flash-latest'],
    ]);
});

/**
 * @param  array<string, mixed>  $intent
 */
function geminiReply(array $intent): array
{
    return ['candidates' => [['content' => ['parts' => [['text' => json_encode($intent)]]], 'finishReason' => 'STOP']]];
}

test('gemini interprets the request and the cards come from the catalogue', function () {
    $brand = Brand::factory()->create(['name' => 'TP-Link']);
    $router = Product::factory()->for($brand)->create(['name' => 'Archer C6 Dual Band Router', 'price' => 4500]);
    Product::factory()->create(['name' => 'Archer Expensive Router', 'price' => 9000]);
    Product::factory()->create(['name' => 'HDMI Cable', 'price' => 300]);

    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(geminiReply([
        'intent' => 'search',
        'reply' => 'Here are some routers within your budget.',
        'keywords' => ['router'],
        'max_price' => 5000,
        'sort' => 'relevance',
    ]))]);

    $result = app(ShoppingAssistant::class)->respond('wifi router under 5k');

    expect($result['reply'])->toBe('Here are some routers within your budget.')
        ->and($result['products'])->toHaveCount(1)
        ->and($result['products'][0])->toMatchArray([
            'id' => $router->id,
            'name' => 'Archer C6 Dual Band Router',
            'price' => 'KES 4,500',
            'url' => route('shop.product', $router->slug),
            'in_stock' => true,
        ]);

    Http::assertSent(fn (Request $request) => str_contains($request->url(), '/models/gemini-flash-lite-latest:generateContent')
        && $request->hasHeader('x-goog-api-key', 'test-gemini-key')
        && ! str_contains($request->url(), 'test-gemini-key')
        && $request['generationConfig']['responseMimeType'] === 'application/json'
        && $request['contents'][0]['parts'][0]['text'] === 'wifi router under 5k');
});

test('the next model is used when the first is rate limited', function () {
    Product::factory()->create(['name' => 'Wireless Mouse']);

    Http::fake([
        'generativelanguage.googleapis.com/v1beta/models/gemini-flash-lite-latest:*' => Http::response(['error' => ['message' => 'quota']], 429),
        'generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:*' => Http::response(geminiReply(['intent' => 'search', 'reply' => 'Mice coming up.', 'keywords' => ['mouse']])),
    ]);

    $result = app(ShoppingAssistant::class)->respond('mouse');

    expect($result['reply'])->toBe('Mice coming up.')->and($result['products'])->toHaveCount(1);
    Http::assertSentCount(2);
});

test('when gemini is unavailable the assistant falls back to keyword search', function (bool $configured) {
    config(['services.gemini.key' => $configured ? 'test-gemini-key' : null]);
    $mouse = Product::factory()->create(['name' => 'Logitech Wireless Mouse', 'price' => 1500]);
    Product::factory()->create(['name' => 'Logitech Gaming Mouse', 'price' => 6000]);

    Http::fake(['*' => Http::response('', 500)]);

    $result = app(ShoppingAssistant::class)->respond('I need a wireless mouse under 2000');

    expect(collect($result['products'])->pluck('id')->all())->toBe([$mouse->id]);

    if (! $configured) {
        Http::assertNothingSent();
    }
})->with(['gemini erroring' => true, 'no api key' => false]);

test('chat messages get a reply without product cards', function () {
    Http::fake(['*' => Http::response(geminiReply(['intent' => 'chat', 'reply' => 'Hello! What can I help you find today?', 'keywords' => []]))]);

    $result = app(ShoppingAssistant::class)->respond('hello');

    expect($result)->toBe(['reply' => 'Hello! What can I help you find today?', 'products' => []]);
});

test('no matches gives an honest message instead of the model reply', function () {
    Product::factory()->create(['name' => 'HDMI Cable']);
    Http::fake(['*' => Http::response(geminiReply(['intent' => 'search', 'reply' => 'Here are great drones!', 'keywords' => ['drone']]))]);

    $result = app(ShoppingAssistant::class)->respond('drone');

    expect($result['products'])->toBe([])
        ->and($result['reply'])->toContain("couldn't find");
});

test('brand and category hints narrow results and fall back when the category guess is wrong', function () {
    $huawei = Brand::factory()->create(['name' => 'Huawei']);
    $mifi = Category::factory()->create(['name' => 'MiFi Devices']);
    $match = Product::factory()->for($huawei)->create(['name' => 'Huawei E5576 4G MiFi']);
    $match->categories()->attach($mifi);
    Product::factory()->create(['name' => 'Other 4G MiFi']);

    Http::fake(['*' => Http::sequence()
        ->push(geminiReply(['intent' => 'search', 'reply' => 'Huawei MiFis.', 'keywords' => ['mifi'], 'brand' => 'Huawei', 'category' => 'MiFi']))
        ->push(geminiReply(['intent' => 'search', 'reply' => 'Huawei MiFis.', 'keywords' => ['mifi'], 'brand' => 'Huawei', 'category' => 'Not A Real Category'])),
    ]);

    expect(collect(app(ShoppingAssistant::class)->respond('huawei mifi')['products'])->pluck('id')->all())->toBe([$match->id])
        ->and(collect(app(ShoppingAssistant::class)->respond('huawei mifi')['products'])->pluck('id')->all())->toBe([$match->id]);
});

test('wildcards in model keywords never match the whole catalogue', function () {
    Product::factory()->count(3)->create();
    Http::fake(['*' => Http::response(geminiReply(['intent' => 'search', 'reply' => 'All!', 'keywords' => ['%', '_%_']]))]);

    expect(app(ShoppingAssistant::class)->respond('anything')['products'])->toBe([]);
});

test('markup in the model reply is never rendered', function () {
    Product::factory()->create(['name' => 'Power Bank 20000mAh']);
    Http::fake(['*' => Http::response(geminiReply(['intent' => 'search', 'reply' => '<img src=x onerror=alert(1)>Power banks <b>here</b>', 'keywords' => ['power bank']]))]);

    Livewire::test('shop-assistant')
        ->call('send', 'power bank')
        ->assertDontSee('<img src=x', false)
        ->assertDontSee('<b>here</b>', false)
        ->assertSee('Power banks here');
});

test('the widget shows product cards that link to the product page', function () {
    $product = Product::factory()->create(['name' => 'Tenda Nova MW6 Mesh', 'price' => 12999]);
    Http::fake(['*' => Http::response(geminiReply(['intent' => 'search', 'reply' => 'Mesh systems for you.', 'keywords' => ['mesh']]))]);

    Livewire::test('shop-assistant')
        ->call('send', 'mesh wifi')
        ->assertSee('mesh wifi')
        ->assertSee('Mesh systems for you.')
        ->assertSee('Tenda Nova MW6 Mesh')
        ->assertSee('KES 12,999')
        ->assertSee('href="'.route('shop.product', $product->slug).'"', false)
        ->call('clear')
        ->assertSet('messages', []);
});

test('the assistant is on every storefront page but not in admin', function () {
    $this->get(route('home'))->assertOk()->assertSee('Open shopping assistant');

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertDontSee('Open shopping assistant');
});

test('messages are rate limited and capped in length', function () {
    Http::fake(['*' => Http::response(geminiReply(['intent' => 'chat', 'reply' => 'Hi!', 'keywords' => []]))]);
    $component = Livewire::test('shop-assistant');

    foreach (range(1, 8) as $attempt) {
        $component->call('send', 'hello');
    }

    $component->call('send', str_repeat('a', 500))->assertSee('sending messages very quickly');
    Http::assertSentCount(8);

    expect(mb_strlen(collect($component->get('messages'))->where('role', 'user')->last()['text']))->toBe(300)
        ->and(count($component->get('messages')))->toBeLessThanOrEqual(20);
});

test('a model that rejects minimal thinking is retried with a supported level', function () {
    Product::factory()->create(['name' => 'USB-C Charger']);

    Http::fake(['*' => Http::sequence()
        ->push(['error' => ['message' => 'Thinking level MINIMAL is not supported for this model.']], 400)
        ->push(geminiReply(['intent' => 'search', 'reply' => 'Chargers here.', 'keywords' => ['charger']]))]);

    $result = app(ShoppingAssistant::class)->respond('charger');

    expect($result['reply'])->toBe('Chargers here.');
    Http::assertSentCount(2);
    Http::assertSent(fn (Request $request) => ($request['generationConfig']['thinkingConfig']['thinkingLevel'] ?? null) === 'low'
        && str_contains($request->url(), 'gemini-flash-lite-latest'));
});

test('gemini is given up on once the time budget is spent', function () {
    config(['services.gemini.timeout' => 0]);
    $cable = Product::factory()->create(['name' => 'HDMI Cable 2m']);
    Http::fake();

    $result = app(ShoppingAssistant::class)->respond('hdmi cable');

    expect(collect($result['products'])->pluck('id')->all())->toBe([$cable->id]);
    Http::assertNothingSent();
});

test('without gemini, price words sort results and are not treated as product names', function () {
    config(['services.gemini.key' => null]);
    $cheap = Product::factory()->create(['name' => 'Oraimo Power Bank 10000mAh', 'price' => 1800]);
    $pricey = Product::factory()->create(['name' => 'Anker Power Bank 20000mAh', 'price' => 6500]);
    Product::factory()->create(['name' => 'Power Supply Unit', 'price' => 900]);

    $result = app(ShoppingAssistant::class)->respond('cheapest power bank');

    expect(collect($result['products'])->pluck('id')->all())->toBe([$cheap->id, $pricey->id]);
});

test('without gemini, delivery, payment and greeting messages get answers instead of product searches', function (string $message, string $expected) {
    config(['services.gemini.key' => null]);
    Product::factory()->create(['name' => 'Delivery Hose Cabinet']);

    $result = app(ShoppingAssistant::class)->respond($message);

    expect($result['products'])->toBe([])
        ->and($result['reply'])->toContain($expected);
})->with([
    'delivery' => ['hello, do you deliver to Mombasa?', 'Delivery across Kenya is KES 300.'],
    'payment' => ['can I pay with mpesa', 'M-Pesa'],
    'greeting' => ['hello there', 'Tell me what you are looking for'],
]);

test('a brand plus a product type the store does not carry finds nothing rather than unrelated brand items', function () {
    $samsung = Brand::factory()->create(['name' => 'Samsung']);
    Product::factory()->for($samsung)->create(['name' => 'Samsung Black Toner Cartridge']);
    $watchCharger = Product::factory()->for($samsung)->create(['name' => 'Samsung Watch Wireless Charger']);
    Http::fake(['*' => Http::sequence()
        ->push(geminiReply(['intent' => 'search', 'reply' => 'Samsung phones!', 'keywords' => ['samsung', 'phone'], 'brand' => 'Samsung']))
        ->push(geminiReply(['intent' => 'search', 'reply' => 'Samsung watch gear.', 'keywords' => ['samsung', 'watch']]))]);

    $phones = app(ShoppingAssistant::class)->respond('samsung phone');
    $watch = app(ShoppingAssistant::class)->respond('samsung watch');

    expect($phones['products'])->toBe([])
        ->and($phones['reply'])->toContain("couldn't find")
        ->and(collect($watch['products'])->pluck('id')->all())->toBe([$watchCharger->id]);
});

test('admins can turn the assistant off and on from the dashboard, and the store follows', function () {
    $admin = User::factory()->admin()->create();

    expect(ShoppingAssistant::isEnabled())->toBeTrue();
    $this->get(route('home'))->assertSee('Open shopping assistant');

    Livewire::actingAs($admin)
        ->test('pages::admin.dashboard')
        ->assertSet('assistantEnabled', true)
        ->set('assistantEnabled', false)
        ->assertSee('Off: the chat is hidden from the store.');

    expect(Setting::get(ShoppingAssistant::ENABLED_SETTING))->toBe('0');
    $this->get(route('home'))->assertDontSee('Open shopping assistant');
    $this->get(route('shop.index'))->assertDontSee('Open shopping assistant');
    expect(collect(app(DashboardMetrics::class)->health())->firstWhere('label', 'Shopping assistant')['status'])->toBe('warn');

    Livewire::actingAs($admin)
        ->test('pages::admin.dashboard')
        ->assertSet('assistantEnabled', false)
        ->set('assistantEnabled', true);

    $this->get(route('home'))->assertSee('Open shopping assistant');
});

test('a chat left open after the assistant is turned off stops calling gemini', function () {
    Http::fake();
    $component = Livewire::test('shop-assistant');

    ShoppingAssistant::setEnabled(false);

    $component->call('send', 'router')->assertSee('currently unavailable');
    Http::assertNothingSent();
});

test('customers cannot switch the assistant', function () {
    Livewire::actingAs(User::factory()->create())
        ->test('pages::admin.dashboard')
        ->set('assistantEnabled', false)
        ->assertForbidden();

    expect(ShoppingAssistant::isEnabled())->toBeTrue();
});
