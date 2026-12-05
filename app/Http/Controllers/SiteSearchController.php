<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Support\InputRules;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Suggestions for the search bar in the public site header: products, services, projects and pages. */
class SiteSearchController extends Controller
{
    public function suggest(Request $request): JsonResponse
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']);

        if (mb_strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $like = '%'.$q.'%';
        $matches = fn (string ...$texts) => Str::contains(implode(' ', $texts), $q, ignoreCase: true);

        $products = Product::published()
            ->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('spec', 'like', $like)
                ->orWhere('uses', 'like', $like)->orWhere('description', 'like', $like))
            ->orderByRaw('CASE WHEN name LIKE ? THEN 0 ELSE 1 END', [$like])
            ->ordered()
            ->limit(6)
            ->get()
            ->map(fn (Product $p) => [
                'type' => 'Product',
                'label' => $p->name,
                'sub' => collect([$p->category?->name, $p->spec])->filter()->implode(' · '),
                'url' => $p->url(),
                'image' => $p->image_url,
            ]);

        $services = Service::published()
            ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('text', 'like', $like)->orWhere('points', 'like', $like))
            ->ordered()
            ->limit(4)
            ->get()
            ->map(fn (Service $s) => ['type' => 'Service', 'label' => $s->title, 'sub' => Str::limit($s->text, 70), 'url' => $s->url(), 'image' => null]);

        $projects = Project::published()
            ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('tag', 'like', $like)->orWhere('text', 'like', $like))
            ->ordered()
            ->limit(3)
            ->get()
            ->map(fn (Project $p) => ['type' => 'Project', 'label' => $p->title, 'sub' => $p->tag, 'url' => $p->url(), 'image' => null]);

        $pages = collect(config('site.nav'))
            ->filter(fn ($label, $route) => $matches($label, self::PAGE_KEYWORDS[$route] ?? ''))
            ->map(fn ($label, $route) => ['type' => 'Page', 'label' => $label, 'sub' => null, 'url' => route($route), 'image' => null]);

        return response()->json(['results' => $products->concat($services)->concat($projects)->concat($pages)->values()->take(10)]);
    }

    /** Extra words that should find each page. */
    private const PAGE_KEYWORDS = [
        'home' => 'start main',
        'about' => 'company who we are team history',
        'products' => 'catalogue catalog shop materials buy price',
        'services' => 'installation engineering work',
        'projects' => 'portfolio gallery past work',
        'contact' => 'quote enquiry phone email whatsapp call location address',
    ];
}
