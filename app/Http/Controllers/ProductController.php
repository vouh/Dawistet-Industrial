<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('pages.products', [
            'products' => Product::published()->ordered()->get(),
            // Every category from Settings / the database — keep the filter in sync with admin.
            'categories' => Category::ordered()->get(),
        ]);
    }

    public function show(Product $product, ?string $slug = null): View|RedirectResponse
    {
        abort_unless($product->isPublished(), 404);

        // Keep one canonical URL per product (fixes old or mistyped slugs).
        if ($slug !== Str::slug($product->name)) {
            return redirect()->to($product->url(), 301);
        }

        return view('pages.product', [
            'product' => $product,
            'related' => Product::published()->ordered()
                ->where('category', $product->category?->slug)
                ->whereKeyNot($product->id)
                ->limit(3)
                ->get(),
        ]);
    }
}
