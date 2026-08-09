<style>
    /* === SAHELENERGY HEADER — Sprint 8.1-R1 === */

    /* Keyframe for floating cart pulse */
    @keyframes se-cart-pulse {
        0%   { box-shadow: 0 0 0 0 rgba(2, 132, 199, 0.45); }
        70%  { box-shadow: 0 0 0 12px rgba(2, 132, 199, 0); }
        100% { box-shadow: 0 0 0 0 rgba(2, 132, 199, 0); }
    }

    /* Header shell */
    .se-header {
        background: #ffffff;
        border-bottom: 1px solid #e4e4e7;
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 50;
        box-shadow: 0 2px 12px -2px rgba(0, 0, 0, 0.07), 0 1px 3px -1px rgba(0, 0, 0, 0.04);
    }
    /* Restrained Solar Amber energy accent line — signals renewable energy identity */
    .se-header::before {
        content: '';
        display: block;
        height: 3px;
        background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 50%, #f59e0b 100%);
        width: 100%;
    }

    /* Top row — max-w-7xl equivalent, premium centered content */
    .se-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.8rem 1rem;
        max-width: 80rem;
        margin: 0 auto;
        gap: 1.25rem;
        width: 100%;
        box-sizing: border-box;
    }
    @media (min-width: 640px)  { .se-top { padding: 0.875rem 1.5rem; } }
    @media (min-width: 1024px) { .se-top { padding: 0.875rem 2rem; } }

    /* Logo */
    .se-logo {
        font-weight: 800;
        font-size: 1.35rem;
        color: #27272a;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
        letter-spacing: -0.02em;
        transition: opacity 0.15s ease;
    }
    .se-logo:hover { opacity: 0.85; color: #27272a; text-decoration: none; }
    /* Lightning bolt = Solar Energy → Solar Amber. Brand name = Trust → Trust Blue */
    .se-logo-icon { color: #f59e0b; flex-shrink: 0; }
    .se-logo-accent { color: #0284c7; }

    /* Search bar */
    .se-search {
        flex: 1;
        max-width: 560px;
        margin: 0 1rem;
    }
    .se-search form {
        display: flex;
        width: 100%;
        border: 2px solid #e4e4e7;
        border-radius: 9999px;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .se-search form:focus-within {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
    }
    .se-search input {
        width: 100%;
        padding: 0.65rem 1.25rem;
        border: none;
        outline: none;
        font-size: 0.9rem;
        color: #27272a;
        background: transparent;
    }
    .se-search input::placeholder { color: #a1a1aa; }
    .se-search button {
        background: #0284c7;
        color: white;
        border: none;
        padding: 0 1.25rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease;
        flex-shrink: 0;
    }
    .se-search button:hover { background: #0369a1; }

    /* Icon row */
    .se-icons {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        flex-shrink: 0;
    }
    .se-icon-link {
        color: #71717a;
        display: flex;
        align-items: center;
        position: relative;
        text-decoration: none;
        transition: color 0.15s ease;
        padding: 4px;
    }
    .se-icon-link:hover { color: #0284c7; text-decoration: none; }

    /* Auth text */
    .se-auth {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .se-auth a {
        color: #52525b;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .se-auth a:hover { color: #0284c7; }
    .se-auth .se-auth-sep { color: #d4d4d8; }
    .se-auth .se-auth-account { color: #0284c7; }
    .se-auth .se-auth-account:hover { color: #0369a1; }

    /* Badge (notifications / cart) */
    .se-badge {
        position: absolute;
        top: -5px;
        right: -7px;
        background: #ef4444;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 0.65rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
    }

    /* Navigation bar */
    .se-nav {
        background: #f9fafb;
        border-top: 1px solid #f0f0f0;
    }
    .se-nav-inner {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.125rem;
        padding: 0.25rem 1rem;
        max-width: 80rem;
        margin: 0 auto;
        overflow-x: auto;
        scrollbar-width: none;
        white-space: nowrap;
        box-sizing: border-box;
    }
    .se-nav-inner::-webkit-scrollbar { display: none; }
    @media (min-width: 640px)  { .se-nav-inner { padding: 0.25rem 1.5rem; } }
    @media (min-width: 1024px) { .se-nav-inner { padding: 0.25rem 2rem; } }

    .se-nav-item {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        color: #52525b;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.6rem 0.8rem;
        border-radius: 6px;
        transition: color 0.15s ease, background 0.15s ease;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        line-height: 1.5rem;
    }
    .se-nav-item:hover { color: #0284c7; background: #f0f9ff; text-decoration: none; }
    .se-nav-item.active { color: #0284c7; border-bottom-color: #0284c7; background: transparent; }

    /* Request Quote — Primary CTA in nav */
    .se-nav-cta {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        background: #f59e0b;
        color: #ffffff !important;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 0.45rem 1rem;
        border-radius: 9999px;
        margin-left: 0.5rem;
        transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        box-shadow: 0 1px 4px rgba(245, 158, 11, 0.35);
        white-space: nowrap;
    }
    .se-nav-cta:hover {
        background: #d97706;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(245, 158, 11, 0.45);
        text-decoration: none;
        color: #ffffff;
    }

    /* Floating cart */
    .se-float-cart {
        position: fixed;
        bottom: 88px;
        right: 16px;
        z-index: 100;
    }
    .se-float-cart-btn {
        background: #0284c7;
        color: white;
        text-decoration: none;
        border: none;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(2, 132, 199, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
        animation: se-cart-pulse 2.5s infinite;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .se-float-cart-btn:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 16px rgba(2, 132, 199, 0.55);
    }
    .se-float-cart-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #ef4444;
        color: white;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        font-size: 0.8rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }

    /* Mobile */
    @media (max-width: 639px) {
        .se-top {
            flex-wrap: wrap;
            gap: 0.625rem;
        }
        .se-logo { font-size: 1.1rem; }
        .se-search {
            order: 3;
            width: 100%;
            max-width: none;
            margin: 0;
            flex: none;
        }
        .se-icons { gap: 0.75rem; }
        .se-auth { display: none; }
        .se-nav-item { padding: 0.55rem 0.55rem; font-size: 0.8rem; }
        .se-nav-cta { padding: 0.4rem 0.75rem; font-size: 0.75rem; margin-left: 0.25rem; }
    }
</style>

<!-- Sprint8-Phase8.1-R1 -->
<header class="se-header">
    <div class="se-top">
        <!-- Logo -->
        <a href="{{ route('welcome') }}" class="se-logo focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            <svg class="se-logo-icon" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
            </svg>
            Sahel<span class="se-logo-accent">Energy</span>
        </a>

        <!-- Search Bar -->
        <div class="se-search">
            <form action="{{ route('search.index') }}" method="GET">
                <input type="text" name="q" placeholder="Search solar panels, inverters, installers..." value="{{ request('q') }}" autocomplete="off">
                <button type="submit" aria-label="Search" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </form>
        </div>

        <!-- Icons & Auth -->
        <div class="se-icons">
            <!-- Auth links -->
            <div class="se-auth">
                @guest
                    <a href="{{ route('login') }}" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Login</a>
                    <span class="se-auth-sep">/</span>
                    <a href="{{ route('register') }}" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Register</a>
                @endguest
                @auth
                    <a href="{{ route('user.dashboard') }}" class="se-auth-account focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">My Account</a>
                @endauth
            </div>

            @auth
                @php
                    $unreadCount = auth()->user()->unreadNotifications()->count();
                @endphp
                <a href="{{ route('notifications.index') }}" class="se-icon-link focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" aria-label="Notifications">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if($unreadCount > 0)
                        <span class="se-badge">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                    @endif
                </a>
            @endauth

            @php
                $cart = session()->get('cart', []);
                $cartCount = 0;
                foreach($cart as $store) {
                    foreach($store['items'] ?? [] as $item) {
                        $cartCount += $item['quantity'] ?? 1;
                    }
                }
            @endphp
        </div>
    </div>

    <!-- Navigation Bar -->
    <div class="se-nav">
        <div class="se-nav-inner">
            <a href="{{ route('home') }}" class="se-nav-item {{ request()->routeIs('home') ? 'active' : '' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Home</a>
            <a href="{{ route('products.index') }}" class="se-nav-item {{ request()->routeIs('products.index') ? 'active' : '' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Products</a>
            <a href="{{ route('services.index') }}" class="se-nav-item {{ request()->routeIs('services.index') ? 'active' : '' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Services</a>
            @if(\Illuminate\Support\Facades\Route::has('installers.index'))
                <a href="{{ route('installers.index') }}" class="se-nav-item {{ request()->routeIs('installers.index') ? 'active' : '' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Installers</a>
            @endif
            <a href="{{ route('contact') }}" class="se-nav-item {{ request()->routeIs('contact') ? 'active' : '' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Contact Us</a>

            <!-- Primary CTA: Request Quote -->
            @if(\Illuminate\Support\Facades\Route::has('quote.request'))
                <a href="{{ route('quote.request') }}" class="se-nav-cta focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Request Quote
                </a>
            @else
                <a href="{{ route('deals.index') }}" class="se-nav-cta focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Request Quote
                </a>
            @endif
        </div>
    </div>
</header>

<!-- Floating Cart Button -->
<div class="se-float-cart">
    <a href="{{ route('cart.index') }}" class="se-float-cart-btn focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" aria-label="View Cart">
        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        @if($cartCount > 0)
            <span class="se-float-cart-badge">{{ $cartCount }}</span>
        @endif
    </a>
</div>
