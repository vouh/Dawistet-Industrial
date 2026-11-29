<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\OrderRequestController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// ---------- Public site ----------
Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{product}/{slug?}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');
Route::post('/orders', [OrderRequestController::class, 'store'])->middleware('throttle:5,1')->name('orders.store');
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
        Route::get('/login/verify', [Admin\AuthController::class, 'verifyForm'])->name('login.verify');
        Route::post('/login/verify', [Admin\AuthController::class, 'verify'])->middleware('throttle:10,1');
        Route::post('/login/resend', [Admin\AuthController::class, 'resend'])->middleware('throttle:3,1')->name('login.resend');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/search', Admin\SearchController::class)->name('search');
        Route::get('/search/suggest', [Admin\SearchController::class, 'suggest'])->name('search.suggest');

        Route::patch('/products/{product}/toggle', [Admin\ProductController::class, 'toggle'])->name('products.toggle');
        Route::resource('products', Admin\ProductController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::post('/enquiries/{enquiry}/reply', [Admin\EnquiryController::class, 'reply'])->middleware('throttle:20,1')->name('enquiries.reply');
        Route::delete('/enquiries', [Admin\EnquiryController::class, 'bulkDestroy'])->name('enquiries.bulk-destroy');
        Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'update', 'destroy']);

        Route::get('/orders/{order}/print', [Admin\OrderController::class, 'print'])->name('orders.print');
        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::delete('/orders', [Admin\OrderController::class, 'bulkDestroy'])->name('orders.bulk-destroy');
        Route::resource('orders', Admin\OrderController::class)->except('show');

        Route::get('/settings', [Admin\SettingsController::class, 'index'])->name('settings');
        Route::post('/settings/emails', [Admin\SettingsController::class, 'addEmail'])->name('settings.emails.store');
        Route::delete('/settings/emails', [Admin\SettingsController::class, 'removeEmail'])->name('settings.emails.destroy');
    });
});
