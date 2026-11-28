<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Top-bar search across products, enquiries, quotes and orders. */
class SearchController extends Controller
{
    private const LIMIT = 8;

    public function __invoke(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $results = [];

        if (mb_strlen($q) >= 2) {
            $results = [
                'products' => $this->match(Product::query(), $q, ['name', 'spec', 'description', 'uses'])->ordered()->get(),
                'enquiries' => $this->match(Enquiry::query(), $q, ['name', 'company', 'phone', 'email', 'interest', 'message'])->latest()->get(),
                'quotes' => $this->match(Quote::query(), $q, ['reference', 'customer_name', 'company', 'phone', 'email'])->latest()->get(),
                'orders' => $this->match(Order::query(), $q, ['reference', 'customer_name', 'company', 'phone', 'email'])->latest()->get(),
            ];
        }

        return view('admin.search', [
            'q' => $q,
            'results' => $results,
            'total' => collect($results)->sum->count(),
        ]);
    }

    private function match(Builder $query, string $term, array $columns): Builder
    {
        return $query
            ->where(function (Builder $w) use ($term, $columns) {
                foreach ($columns as $column) {
                    $w->orWhere($column, 'like', '%'.addcslashes($term, '%_\\').'%');
                }
            })
            ->limit(self::LIMIT);
    }
}
