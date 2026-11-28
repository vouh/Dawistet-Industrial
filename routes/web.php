<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// ---------- Public site ----------
Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::view('/services', 'pages.services')->name('services');
Route::view('/projects', 'pages.projects')->name('projects');
Route::get('/contact', [EnquiryController::class, 'create'])->name('contact');
Route::post('/contact', [EnquiryController::class, 'store'])->middleware('throttle:5,1')->name('enquiries.store');

// Keep links to the old static pages working.
foreach (['index' => '/', 'about' => '/about', 'products' => '/products', 'services' => '/services', 'projects' => '/projects', 'contact' => '/contact'] as $old => $new) {
    Route::permanentRedirect("/{$old}.html", $new);
}

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'store'])->middleware('throttle:6,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/search', Admin\SearchController::class)->name('search');

        Route::patch('/products/{product}/toggle', [Admin\ProductController::class, 'toggle'])->name('products.toggle');
        Route::resource('products', Admin\ProductController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'update', 'destroy']);

        Route::get('/quotes/{quote}/print', [Admin\QuoteController::class, 'print'])->name('quotes.print');
        Route::post('/quotes/{quote}/convert', [Admin\QuoteController::class, 'convert'])->name('quotes.convert');
        Route::resource('quotes', Admin\QuoteController::class)->except('show');

        Route::get('/orders/{order}/print', [Admin\OrderController::class, 'print'])->name('orders.print');
        Route::resource('orders', Admin\OrderController::class)->except('show');
    });
});
