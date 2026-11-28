<?php

namespace App\Http\Controllers;

use App\Enums\ProductCategory;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('pages.products', [
            'products' => Product::published()->ordered()->get(),
            'categories' => ProductCategory::cases(),
        ]);
    }
}
