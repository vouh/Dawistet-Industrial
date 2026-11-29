<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductCategory;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']),
            'category' => ProductCategory::tryFrom((string) $request->query('category'))?->value,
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
            'categories' => ProductCategory::cases(),
            'stats' => [
                'total' => $all->count(),
                'published' => $all->where('status', 'published')->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) Product::max('sort_order') + 1;

        $product = Product::create($data);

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

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validateWithBag('product', [
            'name' => InputRules::text('160', required: true),
            'category' => ['required', Rule::enum(ProductCategory::class)],
            'spec' => InputRules::text('60'),
            'description' => InputRules::text('2000', required: true),
            'uses' => InputRules::text('255'),
            'price' => InputRules::amount(required: false),
            'status' => ['required', Rule::in(['published', 'draft'])],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'image_url' => ['nullable', 'url:http,https', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $data['is_hot'] = $request->boolean('is_hot');

        // Image precedence: new upload → pasted URL → remove → keep existing.
        $image = $product?->image;
        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file')->store('products', 'public');
        } elseif (! empty($data['image_url'])) {
            $image = $data['image_url'];
        } elseif ($request->boolean('remove_image')) {
            $image = null;
        }

        if ($product && $image !== $product->image) {
            $this->deleteStoredImage($product);
        }

        $data['image'] = $image;
        unset($data['image_file'], $data['image_url'], $data['remove_image']);

        return $data;
    }

    private function deleteStoredImage(Product $product): void
    {
        if ($product->hasStoredImage()) {
            Storage::disk('public')->delete($product->image);
        }
    }
}
