<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\OrderRequestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SiteSearchController;
use Illuminate\Support\Facades\Route;

// ---------- Public site ----------
Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{product}/{slug?}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');
Route::post('/orders', [OrderRequestController::class, 'store'])->middleware('throttle:5,1')->name('orders.store');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::get('/contact', [EnquiryController::class, 'create'])->name('contact');
Route::get('/search/suggest', [SiteSearchController::class, 'suggest'])->middleware('throttle:60,1')->name('search.suggest');
Route::post('/contact', [EnquiryController::class, 'store'])->middleware('throttle:5,1')->name('enquiries.store');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Shared documentation (access code; Claude-style docs shell)
Route::post('/docs/share/{token}/unlock', [\App\Http\Controllers\DocShareController::class, 'unlock'])
    ->middleware('throttle:10,1')
    ->name('docs.share.unlock');
Route::get('/docs/share/{token}/{topic}', [\App\Http\Controllers\DocShareController::class, 'topic'])
    ->name('docs.share.topic');
Route::get('/docs/share/{token}', [\App\Http\Controllers\DocShareController::class, 'show'])
    ->name('docs.share');

// Standalone docs — random session ticket in the URL (minted when admin clicks Open)
Route::middleware(['auth', 'not_suspended', 'admin.fresh', 'password.changed'])->group(function () {
    Route::get('/documentation/s/{ticket}/{topic}', [DocumentationController::class, 'show'])
        ->where('ticket', '[a-z0-9]{20,64}')
        ->name('documentation.show');
});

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

        Route::get('/password/forgot', [Admin\PasswordController::class, 'forgotForm'])->name('password.forgot');
        Route::post('/password/forgot', [Admin\PasswordController::class, 'sendResetLink'])->middleware('throttle:3,1');
        Route::get('/password/reset/{token}', [Admin\PasswordController::class, 'resetForm'])->name('password.reset');
        Route::post('/password/reset', [Admin\PasswordController::class, 'reset'])->middleware('throttle:10,1')->name('password.store');
    });

    Route::middleware(['auth', 'not_suspended', 'admin.fresh'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/ping', fn () => response()->noContent())->name('ping');
        Route::get('/password/change', [Admin\PasswordController::class, 'changeForm'])->name('password.change');
        Route::put('/password/change', [Admin\PasswordController::class, 'change'])->name('password.update');
    });

    Route::middleware(['auth', 'not_suspended', 'admin.fresh', 'password.changed'])->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/search', Admin\SearchController::class)->name('search');
        Route::get('/search/suggest', [Admin\SearchController::class, 'suggest'])->name('search.suggest');

        Route::get('/products/import/template', [Admin\ProductImportController::class, 'template'])->name('products.import.template');
        Route::get('/products/import/guide', [Admin\ProductImportController::class, 'guide'])->name('products.import.guide');
        Route::post('/products/import', [Admin\ProductImportController::class, 'store'])->middleware('throttle:10,1')->name('products.import');
        Route::patch('/products/{product}/toggle', [Admin\ProductController::class, 'toggle'])->name('products.toggle');
        Route::delete('/products', [Admin\ProductController::class, 'bulkDestroy'])->name('products.bulk-destroy');
        Route::resource('products', Admin\ProductController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::patch('/services/{service}/toggle', [Admin\ServiceController::class, 'toggle'])->name('services.toggle');
        Route::patch('/services/{service}/move', [Admin\ServiceController::class, 'move'])->name('services.move');
        Route::delete('/services', [Admin\ServiceController::class, 'bulkDestroy'])->name('services.bulk-destroy');
        Route::resource('services', Admin\ServiceController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::patch('/projects/{project}/toggle', [Admin\ProjectController::class, 'toggle'])->name('projects.toggle');
        Route::patch('/projects/{project}/move', [Admin\ProjectController::class, 'move'])->name('projects.move');
        Route::delete('/projects', [Admin\ProjectController::class, 'bulkDestroy'])->name('projects.bulk-destroy');
        Route::resource('projects', Admin\ProjectController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::post('/enquiries/{enquiry}/reply', [Admin\EnquiryController::class, 'reply'])->middleware('throttle:20,1')->name('enquiries.reply');
        Route::delete('/enquiries', [Admin\EnquiryController::class, 'bulkDestroy'])->name('enquiries.bulk-destroy');
        Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'update', 'destroy']);

        Route::get('/orders/{order}/print', [Admin\OrderController::class, 'print'])->name('orders.print');
        Route::get('/orders/{order}/pdf', [Admin\OrderController::class, 'pdf'])->name('orders.pdf');
        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::delete('/orders', [Admin\OrderController::class, 'bulkDestroy'])->name('orders.bulk-destroy');
        Route::resource('orders', Admin\OrderController::class)->except('show');

        Route::get('/settings', [Admin\SettingsController::class, 'index'])->name('settings');
        Route::post('/settings/emails', [Admin\SettingsController::class, 'addEmail'])->name('settings.emails.store');
        Route::delete('/settings/emails', [Admin\SettingsController::class, 'removeEmail'])->name('settings.emails.destroy');

        Route::get('/docs', [Admin\DocsController::class, 'show'])->name('docs');
        Route::post('/docs/open', [Admin\DocsController::class, 'open'])->name('docs.open');
        Route::post('/settings/docs', [Admin\DocShareLinkController::class, 'store'])->name('settings.docs.store');
        Route::delete('/settings/docs/{docShareLink}', [Admin\DocShareLinkController::class, 'destroy'])->name('settings.docs.destroy');

        // A category removed in another tab returns to Settings instead of a 404.
        $noCategory = fn () => redirect()->route('admin.settings')->with('status', 'That category no longer exists.');
        Route::post('/settings/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/settings/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update')->missing($noCategory);
        Route::delete('/settings/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy')->missing($noCategory);

        $noWhyCard = fn () => redirect()->route('admin.settings')->with('status', 'That card no longer exists.');
        Route::post('/settings/why-cards', [Admin\WhyChooseCardController::class, 'store'])->name('why-cards.store');
        Route::put('/settings/why-cards/{whyChooseCard}', [Admin\WhyChooseCardController::class, 'update'])->name('why-cards.update')->missing($noWhyCard);
        Route::delete('/settings/why-cards/{whyChooseCard}', [Admin\WhyChooseCardController::class, 'destroy'])->name('why-cards.destroy')->missing($noWhyCard);

        Route::middleware('super_admin')->group(function () {
            // An account removed in another tab (or by a double-submitted form) returns to Settings instead of a 404.
            $gone = fn () => redirect()->route('admin.settings')->with('status', 'That admin account no longer exists.');

            Route::post('/settings/admins', [Admin\AdminUserController::class, 'store'])->name('admins.store');
            Route::put('/settings/admins/{user}/password', [Admin\AdminUserController::class, 'resetPassword'])->name('admins.password')->missing($gone);
            Route::patch('/settings/admins/{user}/role', [Admin\AdminUserController::class, 'updateRole'])->name('admins.role')->missing($gone);
            Route::patch('/settings/admins/{user}/suspend', [Admin\AdminUserController::class, 'suspend'])->name('admins.suspend')->missing($gone);
            Route::patch('/settings/admins/{user}/unsuspend', [Admin\AdminUserController::class, 'unsuspend'])->name('admins.unsuspend')->missing($gone);
            Route::delete('/settings/admins/{user}', [Admin\AdminUserController::class, 'destroy'])->name('admins.destroy')->missing($gone);
        });
    });
});
