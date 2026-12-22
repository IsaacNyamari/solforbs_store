<?php

namespace App\Http\Controllers;

use App\Services\SitemapGenerator;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(private readonly SitemapGenerator $sitemaps) {}

    public function index(): Response
    {
        return $this->xmlResponse($this->sitemaps->index());
    }

    public function static(): Response
    {
        return $this->xmlResponse($this->sitemaps->static());
    }

    public function categories(): Response
    {
        return $this->xmlResponse($this->sitemaps->categories());
    }

    public function brands(): Response
    {
        return $this->xmlResponse($this->sitemaps->brands());
    }

    public function products(int $chunk): Response
    {
        $xml = $this->sitemaps->products($chunk);

        abort_if($xml === null, 404);

        return $this->xmlResponse($xml);
    }

    private function xmlResponse(string $xml): Response
    {
        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
