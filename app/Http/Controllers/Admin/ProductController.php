<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    use StoresImages;

    public function index(Request $request): View
    {
        $filters = [
            'q' => mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']),
            'category' => Category::lookup()->has((string) $request->query('category')) ? (string) $request->query('category') : null,
            'status' => in_array($request->query('status'), ['published', 'draft'], true) ? $request->query('status') : null,
        ];

        $products = Product::ordered()
            ->when($filters['category'], fn ($q, $c) => $q->where('category', $c))
            ->when($filters['status'], fn ($q, $s) => $q->where('status', $s))
            ->when($filters['q'], fn ($q, $term) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$term}%")
                ->orWhere('spec', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhere('uses', 'like', "%{$term}%")))
            ->get();

        $all = Product::all(['spec', 'status']);

        return view('admin.products', [
            'products' => $products,
            'filters' => $filters,
            'categories' => Category::lookup()->values(),
            'stats' => [
                'total' => $all->count(),
                'published' => $all->where('status', 'published')->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$product] = Product::createAtTop($this->validated($request));

        return back()->with('status', "“{$product->name}” added".($product->isPublished() ? ' and live' : ' as draft'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));

        return back()->with('status', "“{$product->name}” updated");
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['status' => $product->isPublished() ? 'draft' : 'published']);

        return back()->with('status', $product->isPublished()
            ? "“{$product->name}” is live on the site"
            : "“{$product->name}” moved to drafts");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteStoredImage($product);
        $product->delete();

        return back()->with('status', "“{$product->name}” deleted");
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        $deleted = 0;

        foreach (Product::whereKey($ids)->get() as $product) {
            $this->deleteStoredImage($product);
            $product->delete();
            $deleted++;
        }

        return redirect()->route('admin.products.index')
            ->with('status', $deleted === 1 ? '1 product deleted' : "{$deleted} products deleted");
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validateWithBag('product', [
            'name' => InputRules::text('160', required: true),
            'category' => ['required', Rule::exists('categories', 'slug')],
            'spec' => InputRules::text('60'),
            'description' => InputRules::text('2000', required: true),
            'uses' => InputRules::text('255'),
            'price' => InputRules::amount(required: false),
            'status' => ['required', Rule::in(['published', 'draft'])],
            ...$this->imageRules(),
        ]);

        $data['is_hot'] = $request->boolean('is_hot');

        return $this->withImage($request, $data, $product, 'products');
    }
}
