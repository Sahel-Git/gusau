<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\WelcomeController;

Route::get('/welcome', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/', [HomeController::class, 'index'])->name('home');

Volt::route('store/{store:slug}', 'storefront')->name('store.show');
Volt::route('listing/{listing:slug}', 'listing-details')->name('listing.show');
Volt::route('/products', 'user.category-discovery')->name('products.index');
Volt::route('/services', 'user.service-discovery')->name('services.index');

// Public CMS Pages
Volt::route('/about-us', 'cms.page')->name('cms.about-us');
Volt::route('/our-story', 'cms.page')->name('cms.our-story');
Volt::route('/mission-vision', 'cms.page')->name('cms.mission-vision');
Route::redirect('/mission-and-vision', '/mission-vision');
Volt::route('/careers', 'cms.page')->name('cms.careers');
Volt::route('/press-media', 'cms.page')->name('cms.press-media');
Volt::route('/terms-and-conditions', 'cms.page')->name('cms.terms-and-conditions');
Volt::route('/privacy-policy', 'cms.page')->name('cms.privacy-policy');
Volt::route('/how-buying-works', 'cms.page')->name('cms.how-buying-works');
Volt::route('/how-selling-works', 'cms.page')->name('cms.how-selling-works');
Volt::route('/how-services-work', 'cms.page')->name('cms.how-services-work');
Volt::route('/delivery-information', 'cms.page')->name('cms.delivery-information');
Volt::route('/payment-information', 'cms.page')->name('cms.payment-information');

Volt::route('/faq', 'faq.index')->name('faq');
Volt::route('/contact', 'contact.index')->name('contact');

use App\Http\Controllers\SearchController;

Route::get('/search', [SearchController::class, 'index'])->name('search.index');

Route::redirect('/categories', '/products');

Volt::route('category/{category:slug}', 'user.category-page')->name('category.show');

// Central Dashboard Route Resolver
Route::get('/dashboard', function () {
    $user = auth()->user();

    // Onboarding & Activation intercepts apply to members only.
    // Vendors and Admins bypass this flow entirely.
    if ($user->role === 'user') {
        if (is_null($user->onboarding_completed_at)) {
            return redirect()->route('user.welcome');
        }

        // MVP TRANSITIONAL: redirect to Activation Experience until
        // activity-based routing replaces this field (see migration 2026_07_20_105403).
        if (is_null($user->activation_seen_at)) {
            return redirect()->route('user.activate');
        }
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Resolve active workspace via resolver and perform single redirect to its dashboard
    $workspaceId = app(\App\Contracts\WorkspaceResolverInterface::class)->resolveActiveWorkspace()->id;

    if ($workspaceId === \App\Constants\CapabilityName::BUSINESS) {
        return redirect()->route('business.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Business Gateway (Replaces old Vendor Centre)
Route::prefix('user')
    ->middleware(['auth', 'verified'])
    ->group(function () {
        Volt::route('business-centre', 'user.vendor-placeholder')->name('business.onboarding');
    });

// User Routes
Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'verified'])
    ->group(function () {
        Volt::route('welcome', 'user.welcome-onboarding')->name('welcome');
        Volt::route('activate', 'user.activation-hub')->name('activate');

        Volt::route('dashboard', 'user.dashboard')->name('dashboard');

        Route::get('quotes', [\App\Http\Controllers\User\MyQuoteRequestController::class, 'index'])->name('quotes.index');
        Route::get('quotes/{quoteRequest}', [\App\Http\Controllers\User\MyQuoteRequestController::class, 'show'])->name('quotes.show');

        Volt::route('orders', 'user.orders.index')->name('orders');
        Volt::route('saved-items', 'user.saved-items.index')->name('saved-items');

        Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
        Volt::route('settings/password', 'settings.password')->name('settings.password');
        Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
    });

// Legacy Vendor Compatibility Routes (302 redirects to Business Workspace)
Route::prefix('vendor')
    ->name('vendor.')
    ->middleware(['auth', 'verified', 'role:vendor'])
    ->group(function () {
        Route::get('dashboard', function () {
            return redirect()->route('business.dashboard');
        })->name('dashboard');

        Route::get('quotes', function () {
            return redirect()->route('business.quotes.index');
        })->name('quotes.index');

        Route::get('quotes/{id}/respond', function ($id) {
            return redirect()->route('business.quotes.respond', ['id' => $id]);
        })->name('quotes.respond');

        Route::get('listings', function () {
            return redirect()->route('business.products');
        })->name('listings');

        Route::get('orders', function () {
            return redirect()->route('business.orders.index');
        })->name('orders');

        Route::get('orders/{id}', function ($id) {
            return redirect()->route('business.orders.show', ['id' => $id]);
        })->name('orders.show');

        Route::get('wallet', function () {
            return redirect()->route('business.wallet');
        })->name('wallet');

        Route::get('analytics', function () {
            return redirect()->route('business.analytics');
        })->name('analytics');

        Route::get('payout-settings', function () {
            return redirect()->route('business.wallet');
        })->name('payout.settings');

        Route::get('store-profile', function () {
            return redirect()->route('business.store');
        })->name('store.profile');

        Route::get('settings', function () {
            return redirect()->route('business.settings');
        })->name('settings');

        Route::get('settings/profile', function () {
            return redirect()->route('business.settings');
        })->name('settings.profile');

        Route::get('settings/password', function () {
            return redirect()->route('business.settings');
        })->name('settings.password');

        Route::get('settings/appearance', function () {
            return redirect()->route('business.settings');
        })->name('settings.appearance');

        Route::get('bookings', function () {
            return redirect()->route('business.bookings');
        })->name('bookings');

        Route::get('payments', function () {
            return redirect()->route('business.wallet');
        })->name('payments.index');
    });

// Business Workspace Routes (SETP Phase 5)
Route::prefix('business')
    ->name('business.')
    ->middleware(['auth', 'verified', 'capability:' . \App\Constants\CapabilityName::BUSINESS])
    ->group(function () {
        Volt::route('/', 'business.dashboard')->name('dashboard');
        Volt::route('/products', 'business.products')->name('products');
        Volt::route('/services', 'business.products')->name('services');
        Volt::route('/orders', 'business.orders.index')->name('orders.index');
        Volt::route('/orders/{id}', 'business.orders.show')->name('orders.show');
        Volt::route('/bookings', 'vendor.booking-manager')->name('bookings');
        Volt::route('/quotes', 'business.quotes.index')->name('quotes.index');
        Volt::route('/quotes/{id}/respond', 'business.quotes.respond')->name('quotes.respond');
        Volt::route('/wallet', 'business.wallet')->name('wallet');
        Volt::route('/analytics', 'business.analytics')->name('analytics');
        Volt::route('/store', 'business.store')->name('store');
        Volt::route('/settings', 'business.settings')->name('settings');
        Volt::route('/verification', 'business.verification')->name('verification');
    });

Route::middleware(['auth'])->group(function () {
    Route::get('/request-quote', [\App\Http\Controllers\QuoteRequestController::class, 'create'])->name('quote.request');
    Route::post('/request-quote', [\App\Http\Controllers\QuoteRequestController::class, 'store'])->name('quote.store');

    Volt::route('notifications', 'notifications-page')->name('notifications.index');

    Route::get('settings', function() {
        $role = auth()->user()->role ?? 'user';
        return redirect()->route("{$role}.settings.profile");
    });
    
    Route::get('settings/profile', function() {
        $role = auth()->user()->role ?? 'user';
        return redirect()->route("{$role}.settings.profile");
    });
});

// Admin Routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'role:admin'])
    ->group(function () {
        Volt::route('dashboard', 'admin.dashboard')->name('dashboard');
        Volt::route('operational-monitor', 'admin.operational-monitor')->name('operational-monitor');
        Volt::route('analytics', 'admin.analytics.index')->name('analytics.index');
        Volt::route('categories', 'admin.category-manager')->name('categories');
        Volt::route('approvals', 'admin.approval-queue')->name('approvals');
        Volt::route('listings', 'admin.listings.index')->name('listings.index');
        Volt::route('listings/{listing}/review', 'admin.listings.review')->name('listings.review');
        Volt::route('listings/{listing}', 'admin.listings.show')->name('listings.show');
        Volt::route('users', 'admin.users.index')->name('users.index');
        Volt::route('users/{user}', 'admin.users.show')->name('users.show');
        Volt::route('payments', 'admin.payments.index')->name('payments.index');
        
        Volt::route('orders', 'admin.orders.index')->name('orders.index');
        Volt::route('orders/{order}', 'admin.orders.show')->name('orders.show');

        Route::get('vendors', function () {
            return redirect()->route('admin.stores.index');
        })->name('vendors.index');
        Route::get('vendors/{user}', function (\App\Models\User $user) {
            $store = $user->store;
            if ($store) {
                return redirect()->route('admin.stores.show', $store->id);
            }
            return redirect()->route('admin.stores.index');
        })->name('vendors.show');
        
        Volt::route('stores', 'admin.stores.index')->name('stores.index');
        Volt::route('stores/{store}', 'admin.stores.show')->name('stores.show');

        Volt::route('verifications', 'admin.verifications.index')->name('verifications.index');
        Route::get('verifications/{store}/review', function (\App\Models\Store $store) {
            return redirect()->route('admin.stores.show', $store->id);
        })->name('verifications.review');

        Route::get('lead-engine', [\App\Http\Controllers\Admin\LeadEngineController::class, 'index'])->name('lead-engine.index');

        Volt::route('cms/pages', 'admin.cms.pages')->name('cms.pages');
        Volt::route('cms/faq', 'admin.cms.faq')->name('cms.faq');
        Volt::route('cms/contact-messages', 'admin.cms.contact-messages')->name('cms.contact-messages');

        Volt::route('workspace-health', 'admin.workspace-health')->name('workspace-health');

        Volt::route('settings', 'admin.settings.index')->name('settings.index');
        Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
        Volt::route('settings/password', 'settings.password')->name('settings.password');
        Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
        Volt::route('logs', 'admin.logs.index')->name('logs.index');
    });


use App\Http\Controllers\User\DealController;


Route::get('/deals', [DealController::class, 'index'])->name('deals.index');





Route::get('/test-home', function () {
    return 'TEST ROUTE WORKING';
});

Route::get('/test-view', function () {
    return view('user.home');
});

use App\Http\Controllers\CartController;

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/increase', [CartController::class, 'increase'])->name('cart.increase');
Route::post('/cart/decrease', [CartController::class, 'decrease'])->name('cart.decrease');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// throttle:checkout-initiation — prevents database flooding via repeated pending-order
// creation (8.5-C pre-inserts orders before Paystack redirect). Limits are:
//   10/minute + 50/hour per authenticated user  (accommodates card-decline retries)
//   30/minute per IP                            (secondary NAT/shared-IP guard)
Route::post('/cart/pay', [\App\Http\Controllers\CheckoutController::class, 'pay'])
    ->middleware(['auth', 'throttle:checkout-initiation'])
    ->name('cart.pay');

Route::get('/checkout/verify', [\App\Http\Controllers\CheckoutController::class, 'verify'])
    ->middleware('auth')
    ->name('checkout.verify');

require __DIR__.'/auth.php';
