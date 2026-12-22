<?php

namespace App\Services\Media;

use Closure;
use GuzzleHttp\Exception\TransferException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Psr\Http\Message\ResponseInterface;

/**
 * Fetches a remote product image with SSRF protection:
 *
 *  - only allowed schemes (https by default) on default ports, no credentials;
 *  - the host must resolve exclusively to public IP addresses (loopback,
 *    private, link-local, CGNAT, reserved and cloud-metadata ranges are
 *    rejected), and the connection is pinned to the vetted IP so a second
 *    DNS lookup cannot be rebound to an internal address;
 *  - redirects are followed manually (bounded) and every hop is re-vetted;
 *  - responses are size-limited during the transfer and must decode as a real
 *    raster image of an allowed format — HTML or other content is rejected.
 */
class RemoteImageDownloader
{
    /**
     * @var array<string, string>
     */
    public const ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/avif' => 'avif',
    ];

    /**
     * @var Closure(string): array<int, string>
     */
    protected Closure $resolver;

    /**
     * @param  (Closure(string): array<int, string>)|null  $resolver  DNS resolver returning every A/AAAA address for a host.
     */
    public function __construct(?Closure $resolver = null)
    {
        $this->resolver = $resolver ?? fn (string $host): array => self::resolveHost($host);
    }

    /**
     * @throws ImageDownloadException
     */
    public function download(string $url): DownloadedImage
    {
        $maxRedirects = (int) config('media.max_redirects');

        for ($hop = 0; $hop <= $maxRedirects; $hop++) {
            $target = $this->vet($url);
            $response = $this->request($url, $target['host'], $target['port'], $target['ip']);

            if ($response->redirect()) {
                $location = (string) $response->header('Location');

                if ($location === '') {
                    throw ImageDownloadException::permanent('Redirect without a Location header.');
                }

                $url = $this->absoluteUrl($location, $url);

                continue;
            }

            return $this->validate($this->readBody($response));
        }

        throw ImageDownloadException::permanent('Too many redirects.');
    }

    /**
     * Validates a URL and resolves it to a single public IP to connect to.
     *
     * @return array{scheme: string, host: string, port: int, ip: string}
     *
     * @throws ImageDownloadException
     */
    public function vet(string $url): array
    {
        $parts = parse_url(trim($url));

        if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
            throw ImageDownloadException::permanent('Malformed URL.');
        }

        $scheme = strtolower($parts['scheme']);
        $host = strtolower(trim($parts['host'], '[]'));

        if (! in_array($scheme, (array) config('media.allowed_schemes'), true)) {
            throw ImageDownloadException::permanent("Scheme [{$scheme}] is not allowed.");
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            throw ImageDownloadException::permanent('URLs with credentials are not allowed.');
        }

        $defaultPort = $scheme === 'https' ? 443 : 80;
        $port = (int) ($parts['port'] ?? $defaultPort);

        if ($port !== $defaultPort) {
            throw ImageDownloadException::permanent("Port [{$port}] is not allowed.");
        }

        $allowedHosts = (array) config('media.allowed_hosts');

        if ($allowedHosts !== [] && ! $this->hostMatches($host, $allowedHosts)) {
            throw ImageDownloadException::permanent("Host [{$host}] is not on the allowlist.");
        }

        if ($host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.internal') || str_ends_with($host, '.local')) {
            throw ImageDownloadException::permanent("Host [{$host}] is not a public host.");
        }

        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : ($this->resolver)($host);

        if ($ips === []) {
            throw ImageDownloadException::transient("Could not resolve host [{$host}].");
        }

        foreach ($ips as $ip) {
            if (! self::isPublicIp($ip)) {
                throw ImageDownloadException::permanent("Host [{$host}] resolves to a non-public address.");
            }
        }

        return ['scheme' => $scheme, 'host' => $host, 'port' => $port, 'ip' => $ips[0]];
    }

    public static function isPublicIp(string $ip): bool
    {
        // IPv4-mapped / compatible IPv6 (::ffff:127.0.0.1) must be judged by the embedded IPv4.
        if (preg_match('/^::(ffff:)?(\d{1,3}(\.\d{1,3}){3})$/i', $ip, $matches)) {
            $ip = $matches[2];
        }

        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        $flags = FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE | FILTER_FLAG_GLOBAL_RANGE;

        if (filter_var($ip, FILTER_VALIDATE_IP, $flags) === false) {
            return false;
        }

        // Explicitly reject ranges some PHP builds don't flag: CGNAT, metadata, benchmarking, multicast, ULA.
        $blockedCidrs = ['0.0.0.0/8', '100.64.0.0/10', '169.254.0.0/16', '192.0.0.0/24', '198.18.0.0/15', '224.0.0.0/4', '240.0.0.0/4', 'fc00::/7', 'fe80::/10', 'ff00::/8', '::/128', '::1/128', '64:ff9b::/96'];

        foreach ($blockedCidrs as $cidr) {
            if (self::ipInCidr($ip, $cidr)) {
                return false;
            }
        }

        return true;
    }

    protected static function ipInCidr(string $ip, string $cidr): bool
    {
        [$subnet, $bits] = explode('/', $cidr);
        $ipBinary = @inet_pton($ip);
        $subnetBinary = @inet_pton($subnet);

        if ($ipBinary === false || $subnetBinary === false || strlen($ipBinary) !== strlen($subnetBinary)) {
            return false;
        }

        $bits = (int) $bits;
        $bytes = intdiv($bits, 8);
        $remainder = $bits % 8;

        if (strncmp($ipBinary, $subnetBinary, $bytes) !== 0) {
            return false;
        }

        if ($remainder === 0) {
            return true;
        }

        $mask = chr((0xFF << (8 - $remainder)) & 0xFF);

        return (ord($ipBinary[$bytes]) & ord($mask)) === (ord($subnetBinary[$bytes]) & ord($mask));
    }

    /**
     * @return array<int, string>
     */
    protected static function resolveHost(string $host): array
    {
        $records = @dns_get_record($host, DNS_A | DNS_AAAA) ?: [];

        return collect($records)
            ->map(fn (array $record) => $record['ip'] ?? $record['ipv6'] ?? null)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string>  $allowedHosts
     */
    protected function hostMatches(string $host, array $allowedHosts): bool
    {
        foreach ($allowedHosts as $allowed) {
            $allowed = strtolower(trim($allowed));

            if ($host === $allowed || str_ends_with($host, '.'.$allowed)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @throws ImageDownloadException
     */
    protected function request(string $url, string $host, int $port, string $ip): Response
    {
        $pinnedIp = str_contains($ip, ':') ? '['.$ip.']' : $ip;
        $maxBytes = (int) config('media.max_bytes');
        $tooLarge = fn () => ImageDownloadException::permanent("Image is larger than the {$maxBytes} byte limit.");

        try {
            $response = Http::withOptions([
                'allow_redirects' => false,
                'curl' => [CURLOPT_RESOLVE => ["{$host}:{$port}:{$pinnedIp}"]],
                // Abort as soon as the declared or received size passes the limit, before buffering it all.
                'on_headers' => function (ResponseInterface $headers) use ($maxBytes, $tooLarge): void {
                    if ((int) $headers->getHeaderLine('Content-Length') > $maxBytes) {
                        throw $tooLarge();
                    }
                },
                'progress' => function (int $expected, int $downloaded) use ($maxBytes, $tooLarge): void {
                    if ($downloaded > $maxBytes) {
                        throw $tooLarge();
                    }
                },
            ])
                ->withHeaders([
                    'Accept' => 'image/avif,image/webp,image/png,image/jpeg,image/gif;q=0.9',
                    'User-Agent' => config('app.name').' image migration',
                ])
                ->connectTimeout((int) config('media.connect_timeout'))
                ->timeout((int) config('media.timeout'))
                ->get($url);
        } catch (ConnectionException $exception) {
            throw ImageDownloadException::transient('Connection failed: '.$exception->getMessage());
        } catch (TransferException $exception) {
            $cause = $exception->getPrevious();

            if ($cause instanceof ImageDownloadException) {
                throw $cause;
            }

            throw ImageDownloadException::transient('Transfer failed: '.Str::limit($exception->getMessage(), 300));
        }

        if ($response->redirect() || $response->successful()) {
            return $response;
        }

        $status = $response->status();
        $message = "Remote server responded with HTTP {$status}.";

        throw ($status === 429 || $status === 408 || $status >= 500)
            ? ImageDownloadException::transient($message)
            : ImageDownloadException::permanent($message);
    }

    /**
     * @throws ImageDownloadException
     */
    protected function readBody(Response $response): string
    {
        $maxBytes = (int) config('media.max_bytes');
        $declaredLength = $response->header('Content-Length');

        if ($declaredLength !== '' && (int) $declaredLength > $maxBytes) {
            throw ImageDownloadException::permanent("Image is larger than the {$maxBytes} byte limit.");
        }

        $contents = $response->body();

        if (strlen($contents) > $maxBytes) {
            throw ImageDownloadException::permanent("Image is larger than the {$maxBytes} byte limit.");
        }

        if ($contents === '') {
            throw ImageDownloadException::permanent('Empty response body.');
        }

        return $contents;
    }

    /**
     * Checks the real bytes (never the URL extension or Content-Type header):
     * magic-number MIME type, parsed dimensions, a pixel-count ceiling against
     * decompression bombs, and a full decode with GD.
     *
     * @throws ImageDownloadException
     */
    public function validate(string $contents): DownloadedImage
    {
        $detectedMime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($contents) ?: 'application/octet-stream';

        if (! array_key_exists($detectedMime, self::ALLOWED_MIME_TYPES)) {
            throw ImageDownloadException::permanent("Unsupported content type [{$detectedMime}].");
        }

        $info = @getimagesizefromstring($contents);

        if ($info === false || $info[0] < 1 || $info[1] < 1) {
            throw ImageDownloadException::permanent('Content is not a valid image.');
        }

        [$width, $height] = [(int) $info[0], (int) $info[1]];

        if ($width * $height > (int) config('media.max_pixels')) {
            throw ImageDownloadException::permanent("Image dimensions {$width}x{$height} exceed the pixel limit.");
        }

        $image = @imagecreatefromstring($contents);

        if ($image !== false) {
            imagedestroy($image);
        } elseif ($detectedMime !== 'image/avif') {
            throw ImageDownloadException::permanent('Image could not be decoded.');
        }

        // Some GD/libavif builds can parse an AVIF header but not decode its
        // pixels. Its signature and dimensions are already verified above, so
        // it is stored and served as-is, just without resized WebP variants.

        return new DownloadedImage($contents, $detectedMime, self::ALLOWED_MIME_TYPES[$detectedMime], $width, $height);
    }

    protected function absoluteUrl(string $location, string $base): string
    {
        if (preg_match('#^[a-z][a-z0-9+.-]*://#i', $location)) {
            return $location;
        }

        $parts = parse_url($base);

        if ($parts === false || ! isset($parts['scheme'], $parts['host'])) {
            throw ImageDownloadException::permanent('Cannot resolve redirect location.');
        }

        $origin = $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');

        if (str_starts_with($location, '//')) {
            return $parts['scheme'].':'.$location;
        }

        if (str_starts_with($location, '/')) {
            return $origin.$location;
        }

        $directory = rtrim(dirname($parts['path'] ?? '/'), '/');

        return $origin.$directory.'/'.$location;
    }
}
