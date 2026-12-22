<?php

use App\Services\Media\ImageDownloadException;
use App\Services\Media\RemoteImageDownloader;
use Illuminate\Support\Facades\Http;

function downloaderResolvingTo(array $addressesByHost): RemoteImageDownloader
{
    return new RemoteImageDownloader(fn (string $host) => $addressesByHost[$host] ?? ['93.184.216.34']);
}

test('a valid remote image downloads', function () {
    Http::fake(['https://cdn.example.com/*' => Http::response(fakePngBytes(), 200, ['Content-Type' => 'image/png'])]);

    $image = downloaderResolvingTo([])->download('https://cdn.example.com/router.png');

    expect($image->mimeType)->toBe('image/png')
        ->and($image->extension)->toBe('png')
        ->and($image->width)->toBe(200)
        ->and($image->height)->toBe(150);
});

test('unsafe urls are rejected before any request is made', function (string $url) {
    Http::fake();

    expect(fn () => downloaderResolvingTo([])->download($url))
        ->toThrow(fn (ImageDownloadException $exception) => expect($exception->permanent)->toBeTrue());

    Http::assertNothingSent();
})->with([
    'plain http' => 'http://cdn.example.com/a.png',
    'file scheme' => 'file:///etc/passwd',
    'credentials' => 'https://user:secret@cdn.example.com/a.png',
    'custom port' => 'https://cdn.example.com:8443/a.png',
    'localhost' => 'https://localhost/a.png',
    'loopback ip' => 'https://127.0.0.1/a.png',
    'cloud metadata ip' => 'https://169.254.169.254/latest/meta-data',
    'private ip' => 'https://10.0.0.5/a.png',
    'ipv4 mapped ipv6' => 'https://[::ffff:127.0.0.1]/a.png',
    'malformed' => 'not a url',
]);

test('hosts resolving to private addresses are blocked', function (string $address) {
    Http::fake();

    expect(fn () => downloaderResolvingTo(['images.evil.test' => ['93.184.216.34', $address]])->download('https://images.evil.test/a.png'))
        ->toThrow(ImageDownloadException::class, 'non-public address');

    Http::assertNothingSent();
})->with(['192.168.1.10', '172.16.0.1', '100.64.0.1', '169.254.169.254', '::1', 'fd00::1']);

test('redirects to internal destinations are rejected', function () {
    Http::fake([
        'https://cdn.example.com/*' => Http::response('', 302, ['Location' => 'https://internal.example.com/secret.png']),
        '*' => Http::response(fakePngBytes()),
    ]);

    expect(fn () => downloaderResolvingTo(['internal.example.com' => ['10.1.2.3']])->download('https://cdn.example.com/a.png'))
        ->toThrow(ImageDownloadException::class, 'non-public address');

    Http::assertSentCount(1);
});

test('safe redirects are followed', function () {
    Http::fake([
        'https://cdn.example.com/a.png' => Http::response('', 301, ['Location' => '/images/a.png']),
        'https://cdn.example.com/images/a.png' => Http::response(fakePngBytes()),
    ]);

    expect(downloaderResolvingTo([])->download('https://cdn.example.com/a.png')->width)->toBe(200);
});

test('redirect loops are bounded', function () {
    Http::fake(['*' => Http::response('', 302, ['Location' => 'https://cdn.example.com/loop.png'])]);

    expect(fn () => downloaderResolvingTo([])->download('https://cdn.example.com/loop.png'))
        ->toThrow(ImageDownloadException::class, 'Too many redirects');

    Http::assertSentCount(config('media.max_redirects') + 1);
});

test('oversized responses are rejected', function () {
    config(['media.max_bytes' => 100]);
    Http::fake(['*' => Http::response(fakePngBytes())]);

    expect(fn () => downloaderResolvingTo([])->download('https://cdn.example.com/huge.png'))
        ->toThrow(ImageDownloadException::class, 'larger than');
});

test('html served as an image is rejected', function () {
    Http::fake(['*' => Http::response('<html><body>Not found</body></html>', 200, ['Content-Type' => 'image/jpeg'])]);

    expect(fn () => downloaderResolvingTo([])->download('https://cdn.example.com/fake.jpg'))
        ->toThrow(ImageDownloadException::class, 'Unsupported content type');
});

test('a valid avif that gd cannot decode is accepted from its verified header', function () {
    $image = imagecreatetruecolor(64, 48);
    ob_start();
    imageavif($image);
    $avif = (string) ob_get_clean();
    $undecodable = substr($avif, 0, strlen($avif) - 40);

    expect(@imagecreatefromstring($undecodable))->toBeFalse();
    Http::fake(['*' => Http::response($undecodable)]);

    $downloaded = downloaderResolvingTo([])->download('https://cdn.example.com/scanner.avif');

    expect($downloaded->mimeType)->toBe('image/avif')
        ->and($downloaded->width)->toBe(64)
        ->and($downloaded->height)->toBe(48);
})->skip(! function_exists('imageavif'), 'GD was built without AVIF support.');

test('undecodable data in other formats is still rejected', function () {
    $png = fakePngBytes();
    Http::fake(['*' => Http::response(substr($png, 0, 60))]);

    expect(fn () => downloaderResolvingTo([])->download('https://cdn.example.com/broken.png'))
        ->toThrow(ImageDownloadException::class);
});

test('images over the pixel limit are rejected', function () {
    config(['media.max_pixels' => 1000]);
    Http::fake(['*' => Http::response(fakePngBytes(200, 150))]);

    expect(fn () => downloaderResolvingTo([])->download('https://cdn.example.com/bomb.png'))
        ->toThrow(ImageDownloadException::class, 'pixel limit');
});

test('http errors are classified as permanent or transient', function (int $status, bool $permanent) {
    Http::fake(['*' => Http::response('', $status)]);

    expect(fn () => downloaderResolvingTo([])->download('https://cdn.example.com/a.png'))
        ->toThrow(fn (ImageDownloadException $exception) => expect($exception->permanent)->toBe($permanent));
})->with([
    'not found' => [404, true],
    'gone' => [410, true],
    'server error' => [503, false],
    'rate limited' => [429, false],
]);
