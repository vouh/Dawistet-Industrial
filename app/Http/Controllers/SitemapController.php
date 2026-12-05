<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;

/** /sitemap.xml: every public page and published product, for search engines. */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $updated = fn (string $model) => $model::published()->max('updated_at');
        $products = Product::published()->ordered()->get();

        $urls = [
            ['loc' => route('home'), 'lastmod' => $products->max('updated_at'), 'priority' => '1.0'],
            ['loc' => route('products'), 'lastmod' => $products->max('updated_at'), 'priority' => '0.9'],
            ...$products->map(fn (Product $p) => [
                'loc' => $p->url(), 'lastmod' => $p->updated_at, 'priority' => '0.8', 'image' => $p->image_url,
            ]),
            ['loc' => route('services'), 'lastmod' => $updated(Service::class), 'priority' => '0.8'],
            ...Service::published()->ordered()->get()->map(fn (Service $s) => [
                'loc' => $s->url(), 'lastmod' => $s->updated_at, 'priority' => '0.7', 'image' => $s->image_url,
            ]),
            ['loc' => route('projects'), 'lastmod' => $updated(Project::class), 'priority' => '0.7'],
            ...Project::published()->ordered()->get()->map(fn (Project $p) => [
                'loc' => $p->url(), 'lastmod' => $p->updated_at, 'priority' => '0.6', 'image' => $p->image_url,
            ]),
            ['loc' => route('about'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'priority' => '0.7'],
            ['loc' => route('terms'), 'priority' => '0.2'],
            ['loc' => route('privacy'), 'priority' => '0.2'],
        ];

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
