<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Support\InputRules;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Top-bar search across the admin: pages and actions, products, enquiries and orders. */
class SearchController extends Controller
{
    private const LIMIT = 8;

    private const SUGGEST_LIMIT = 5;

    /** Full results page (Enter in the search box). */
    public function __invoke(Request $request): View
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']);
        $results = mb_strlen($q) >= 2 ? $this->search($q, self::LIMIT) : [];

        return view('admin.search', [
            'q' => $q,
            'results' => $results,
            'total' => collect($results)->sum->count(),
        ]);
    }

    /** Live suggestions shown under the search box while typing. */
    public function suggest(Request $request): JsonResponse
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']);
        if (mb_strlen($q) < 2) {
            return response()->json(['groups' => []]);
        }

        $found = $this->search($q, self::SUGGEST_LIMIT);

        $groups = [
            'Pages & actions' => $this->pages($q),
            'Products' => $found['products']->map(fn (Product $p) => [
                'title' => $p->name,
                'subtitle' => $p->category->label().($p->spec ? " · {$p->spec}" : '').($p->isPublished() ? '' : ' · draft'),
                'url' => route('admin.products.index', ['edit' => $p->id]),
            ]),
            'Enquiries' => $found['enquiries']->map(fn (Enquiry $e) => [
                'title' => $e->name.($e->company ? " · {$e->company}" : ''),
                'subtitle' => $e->status->label().' · '.$e->interest,
                'url' => route('admin.enquiries.index').'#enquiry-'.$e->id,
            ]),
            'Orders' => $found['orders']->map(fn (Order $o) => [
                'title' => "{$o->reference} · {$o->customer_name}",
                'subtitle' => $o->status->label().' · KES '.number_format($o->total),
                'url' => route('admin.orders.edit', $o),
            ]),
        ];

        return response()->json([
            'groups' => collect($groups)
                ->map(fn ($items, $label) => ['label' => $label, 'items' => collect($items)->values()])
                ->filter(fn ($group) => $group['items']->isNotEmpty())
                ->values(),
        ]);
    }

    /** @return array{products: Collection, enquiries: Collection, orders: Collection} */
    private function search(string $q, int $limit): array
    {
        return [
            'products' => $this->match(Product::query(), $q, ['name', 'spec', 'description', 'uses'], $limit)->ordered()->get(),
            'enquiries' => $this->match(Enquiry::query(), $q, ['name', 'company', 'phone', 'email', 'interest', 'message'], $limit)->latest()->get(),
            'orders' => $this->match(Order::query(), $q, ['reference', 'customer_name', 'company', 'phone', 'email'], $limit)->latest()->get(),
        ];
    }

    /** Admin pages and quick actions whose name or description matches the query. */
    private function pages(string $q): array
    {
        $pages = [
            ['Overview', 'Dashboard and latest enquiries', route('admin.dashboard')],
            ['Products', 'Catalogue', route('admin.products.index')],
            ['Add product', 'New catalogue item', route('admin.products.index', ['add' => 1])],
            ['Draft products', 'Products hidden from the site', route('admin.products.index', ['status' => 'draft'])],
            ['Services', 'Installation services on the site', route('admin.services.index')],
            ['Add service', 'New installation service', route('admin.services.index', ['add' => 1])],
            ['Projects', 'Projects gallery', route('admin.projects.index')],
            ['Add project', 'New gallery project', route('admin.projects.index', ['add' => 1])],
            ['Enquiries', 'Quote requests from the contact page', route('admin.enquiries.index')],
            ['New enquiries', 'Waiting for a reply', route('admin.enquiries.index', ['status' => 'new'])],
            ['Orders', 'All orders', route('admin.orders.index')],
            ['New order', 'Create an order', route('admin.orders.create')],
            ['Pending orders', 'Including new website orders', route('admin.orders.index', ['status' => 'pending'])],
            ['View live site', 'Open the public website', route('home')],
        ];

        return collect($pages)
            ->filter(fn ($page) => Str::contains($page[0].' '.$page[1], $q, ignoreCase: true))
            ->take(4)
            ->map(fn ($page) => ['title' => $page[0], 'subtitle' => $page[1], 'url' => $page[2]])
            ->values()
            ->all();
    }

    private function match(Builder $query, string $term, array $columns, int $limit): Builder
    {
        return $query
            ->where(function (Builder $w) use ($term, $columns) {
                foreach ($columns as $column) {
                    $w->orWhere($column, 'like', "%{$term}%");
                }
            })
            ->limit($limit);
    }
}
