@extends('user.layouts.app')

@php
    // Placeholder systems removed for Phase 3 trust implementation
@endphp

@section('content')

    <style>
        .u-grid-layout {
            display: grid;
            gap: 1rem;
            padding: 0 1rem 1rem 1rem;
            grid-template-columns: repeat(2, 1fr);
        }

        @media (min-width: 640px) {
            .u-grid-layout {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .u-grid-layout {
                grid-template-columns: repeat(5, 1fr);
            }
        }


        /* Pulse Animation for Chat Button */
        @keyframes circle-pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5);
            }

            70% {
                box-shadow: 0 0 0 12px rgba(16, 185, 129, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .chat-btn {
            animation: circle-pulse 2s infinite;
        }

        /* Tooltip behavior */
        .tooltip-container {
            position: relative;
        }

        .tooltip-container:hover .tooltip-label {
            visibility: visible;
            opacity: 1;
            transform: translateX(0);
        }

        .tooltip-label {
            visibility: hidden;
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.2s ease;
            position: absolute;
            right: 100%;
            top: 50%;
            margin-top: -14px;
            margin-right: 12px;
            background: #1f2937;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            white-space: nowrap;
            font-weight: 500;
        }

        .tooltip-label::after {
            content: '';
            position: absolute;
            left: 100%;
            top: 50%;
            margin-top: -4px;
            border-width: 4px;
            border-style: solid;
            border-color: transparent transparent transparent #1f2937;
        }

        /* Hero Section Styles */
        .hero-container {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
            align-items: stretch;
        }

        .hero-left {
            flex: 3;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            border-radius: 1rem;
            color: white;
            padding: 4rem 3rem;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .hero-right {
            flex: 1;
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            min-width: 300px;
            display: flex;
            flex-direction: column;
        }

        .hero-vendor-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f3f4f6;
            transition: transform 0.2s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .hero-vendor-card:hover {
            transform: translateX(4px);
        }

        .hero-vendor-card:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        @media (max-width: 992px) {
            .hero-container {
                flex-direction: column;
            }

            .hero-left {
                padding: 2.5rem 1.5rem;
            }

            .hero-right {
                min-width: auto;
            }
        }
    </style>

    <!-- MAIN HERO SECTION -->
    <div class="marketplace-wrapper" style="max-width: 1400px; margin: 0 auto; padding: 1rem;">


        <div class="hero-container">
            <!-- LEFT SIDE (Banner) -->
            <div class="hero-left">
                <div style="position: relative; z-index: 10;">
                    <span
                        style="background: rgba(255,255,255,0.2); backdrop-filter: blur(4px); padding: 6px 14px; border-radius: 999px; font-size: 0.875rem; font-weight: 800; border: 1px solid rgba(255,255,255,0.4); text-transform: uppercase;">Big
                        Sale</span>
                    <h1
                        style="font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 900; margin: 1.5rem 0 1rem; line-height: 1.1; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                        Up to 50% OFF<br>Premium Selection</h1>
                    <p
                        style="font-size: 1.125rem; opacity: 0.95; margin-bottom: 2.5rem; max-width: 450px; line-height: 1.5;">
                        Discover thousands of products from the best local and international vendors.</p>
                    <a href="{{ route('products.index') }}"
                        style="display: inline-block; text-decoration: none; background: white; color: #047857; text-transform: uppercase; font-weight: 800; padding: 1rem 2.5rem; border-radius: 9999px; border: none; font-size: 1.125rem; cursor: pointer; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.2); transition: transform 0.2s;">
                        Shop Now
                    </a>
                </div>
                <!-- Decorative Elements -->
                <div
                    style="position: absolute; right: -5rem; top: -5rem; width: 25rem; height: 25rem; background: rgba(255,255,255,0.1); border-radius: 50%;">
                </div>
                <div
                    style="position: absolute; right: 10rem; bottom: -8rem; width: 15rem; height: 15rem; background: rgba(255,255,255,0.15); border-radius: 50%;">
                </div>
            </div>

            <!-- RIGHT SIDE (Featured Stores) -->
            <div class="hero-right">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                    <h3 style="margin: 0; font-size: 1.125rem; font-weight: 800; color: #1f2937;">Featured Stores</h3>
                    <span style="font-size: 0.75rem; color: #10b981; font-weight: 700; cursor: pointer;">View all</span>
                </div>

                <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-around;">
                    @php $heroVendors = is_object($vendors ?? null) ? $vendors->take(4) : array_slice($vendors ?? [], 0, 4); @endphp
                    @if(!empty($heroVendors) && count($heroVendors))
                        @foreach($heroVendors as $vendor)
                            <a href="{{ route('store.show', data_get($vendor, 'slug', 'mock-store')) }}" class="hero-vendor-card">
                                <img src="{{ data_get($vendor, 'logo_url') ?? get_image_url(data_get($vendor, 'logo_path'), 'store') }}"
                                    style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                <div style="flex: 1; overflow: hidden;">
                                    <h4
                                        style="margin: 0; font-size: 0.95rem; font-weight: 700; color: #1f2937; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ data_get($vendor, 'name', 'Store Name') }}</h4>
                                    <div style="font-size: 0.8rem; color: #6b7280; margin-top: 2px;">
                                        {{ data_get($vendor, 'category.name', 'Top Seller') }}</div>
                                    <div style="display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                        <span style="color: #fbbf24; font-size: 0.875rem;">★</span>
                                        <span
                                            style="font-size: 0.8rem; font-weight: 600; color: #374151;">{{ data_get($vendor, 'rating', '4.9') }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <p style="padding:10px;">No items available</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- 🔥 Trending Near You -->
        <div id="trending-section">
            @include('user.partials.section-title', ['title' => 'Trending Near You', 'action' => 'Explore Products', 'action_url' => route('products.index')])
            <div class="u-grid-layout">
                @if(!empty($trendingProducts) && count($trendingProducts))
                    @foreach ($trendingProducts ?? [] as $product)
                        @include('user.partials.product-card', ['product' => $product])
                    @endforeach
                @else
                    <p style="padding:10px;">No items available</p>
                @endif
            </div>
        </div>

        <!-- ⚡ Fast Delivery Section -->
        <div id="fast-delivery-section">
            @include('user.partials.section-title', ['title' => 'Fast Delivery', 'subtitle' => 'Get it today. Delivered under 30 mins.', 'action' => 'Explore'])
            <div class="u-grid-layout">
                @if(!empty($fastDeliveryProducts) && count($fastDeliveryProducts))
                    @foreach ($fastDeliveryProducts ?? [] as $product)
                        @include('user.partials.product-card', ['product' => $product])
                    @endforeach
                @else
                    <p style="padding:10px;">No items available</p>
                @endif
            </div>
        </div>

        <!-- 🛠️ Services Near You -->
        <div id="services-near-you-section">
            @include('user.partials.section-title', [
                'title' => 'Services Near You',
                'subtitle' => 'Trusted local professionals ready to help.',
                'action' => 'Explore Services',
                'action_url' => route('services.index')
            ])
            
            <style>
                .u-service-card {
                    display: flex;
                    align-items: center;
                    background: white;
                    border-radius: 0.75rem;
                    padding: 1rem;
                    margin-bottom: 1rem;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                    border: 1px solid #f3f4f6;
                    transition: transform 0.2s, box-shadow 0.2s;
                    text-decoration: none;
                    color: inherit;
                    width: 100%;
                }
                .u-service-card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
                }
                .u-service-card-left {
                    width: 60px;
                    height: 60px;
                    border-radius: 0.5rem;
                    overflow: hidden;
                    background: #f9fafb;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }
                .u-service-card-left img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }
                .u-service-card-center {
                    flex: 1;
                    padding: 0 1rem;
                    overflow: hidden;
                }
                .u-service-card-title {
                    margin: 0 0 0.25rem 0;
                    font-size: 1rem;
                    font-weight: 700;
                    color: #1f2937;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }
                .u-service-card-desc {
                    margin: 0;
                    font-size: 0.8125rem;
                    color: #6b7280;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }
                .u-service-card-meta {
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                    margin-top: 0.5rem;
                    font-size: 0.75rem;
                    color: #4b5563;
                }
                .u-service-card-meta-badge {
                    background: #e0f2fe;
                    color: #0284c7;
                    padding: 2px 6px;
                    border-radius: 4px;
                    font-weight: 600;
                }
                .u-service-card-right {
                    display: flex;
                    flex-direction: column;
                    align-items: flex-end;
                    justify-content: center;
                    flex-shrink: 0;
                }
                .u-service-card-btn {
                    background: #10b981;
                    color: white;
                    padding: 0.5rem 1rem;
                    border-radius: 9999px;
                    font-size: 0.8125rem;
                    font-weight: 700;
                    border: none;
                    cursor: pointer;
                    text-transform: uppercase;
                }
                .u-service-card-trust {
                    font-size: 0.7rem;
                    color: #10b981;
                    margin-top: 4px;
                    display: flex;
                    align-items: center;
                    gap: 2px;
                }
                .u-service-list-layout {
                    display: flex;
                    flex-direction: column;
                    padding: 0 1rem 1rem 1rem;
                }
            </style>

            <div class="u-service-list-layout">
                @if(!empty($serviceCategories) && count($serviceCategories))
                    @foreach ($serviceCategories as $category)
                        <a href="{{ route('services.index', ['category' => $category->slug]) }}" class="u-service-card">
                            <div class="u-service-card-left">
                                <img src="{{ get_image_url($category->image_path, 'service') }}" alt="{{ $category->name }}">
                            </div>
                            <div class="u-service-card-center">
                                <h4 class="u-service-card-title">{{ $category->name }}</h4>
                                <p class="u-service-card-desc">{{ $category->description ?? 'Trusted ' . strtolower($category->name) . ' professionals ready to help.' }}</p>
                                <div class="u-service-card-meta">
                                    @if($category->providers_count > 0)
                                        <span class="u-service-card-meta-badge">{{ $category->providers_count }} Pros Available</span>
                                    @endif
                                    <span>• Near You</span>
                                </div>
                            </div>
                            <div class="u-service-card-right">
                                <span class="u-service-card-btn">Explore</span>
                            </div>
                        </a>
                    @endforeach
                @else
                    <p style="padding:10px;">No services currently available near you.</p>
                @endif
            </div>
        </div>

        <!-- 🏪 Trusted Vendors -->
        <div id="trusted-vendors-section">
            @include('user.partials.section-title', ['title' => 'Trusted Vendors', 'action' => 'View More'])
            <div class="u-grid-layout">
                @forelse ($vendors ?? [] as $vendor)
                    @include('user.partials.vendor-card', ['vendor' => $vendor])
                @empty
                    @for($i = 0; $i < 2; $i++)
                        @include('user.partials.vendor-skeleton')
                    @endfor
                @endforelse
            </div>
        </div>

        <!-- 💰 Flash Deals (Temporarily hidden until backend support exists) -->
        @if(false)
        <div id="flash-deals-section">
            @include('user.partials.section-title', ['title' => 'Flash Deals ⚡', 'action' => 'See All'])
            <div style="padding: 0 1rem; margin-bottom: 0.5rem;">
                <div
                    style="background: #ef4444; border-radius: 0.5rem; padding: 0.5rem 1rem; color: white; display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <span style="font-weight: 600; font-size: 0.875rem;">Ends in:</span>
                    <div id="flash-deal-timer"
                        style="font-weight: 700; font-family: monospace; font-size: 1rem; background: rgba(0,0,0,0.2); padding: 2px 8px; border-radius: 4px;">
                        --:--:--</div>
                </div>
            </div>
            <div class="u-grid-layout">
                <p style="padding:10px;">Coming Soon!</p>
            </div>
        </div>
        @endif

        <!-- 👀 Recently Viewed -->
        @if(isset($recentlyViewed) && $recentlyViewed->isNotEmpty())
        <div id="recently-viewed-section">
            @include('user.partials.section-title', ['title' => 'Recently Viewed'])
            <div class="u-grid-layout">
                @foreach ($recentlyViewed as $product)
                    @if($product->isProduct())
                        @include('user.partials.product-card', ['product' => $product])
                    @else
                        <x-service-card :listing="$product" />
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        <!-- ♻️ Buy Again Section (Temporarily hidden) -->
        @if(false)
        <div id="buy-again-section">
            @include('user.partials.section-title', ['title' => 'Buy Again', 'subtitle' => 'Based on your recent activity'])
            <div class="u-grid-layout">
                <p style="padding:10px;">Coming Soon!</p>
            </div>
        </div>
        @endif

        <!-- 💡 Recommended -->
        <div id="recommended-section">
            @include('user.partials.section-title', ['title' => 'Recommended For You'])
            <div class="u-grid-layout">
                @if(!empty($recommendedProducts) && count($recommendedProducts))
                    @foreach ($recommendedProducts ?? [] as $product)
                        @include('user.partials.product-card', ['product' => $product])
                    @endforeach
                @else
                    <p style="padding:10px;">No items available</p>
                @endif
            </div>
        </div>

        <!-- Bottom Spacing so UI doesn't clip under Nav bar -->
        <div style="height: 30px;"></div>

        <!-- 💬 Floating Chat Button -->
        <div id="floating-chat-section" class="tooltip-container"
            style="position: fixed; bottom: 85px; right: 16px; z-index: 100;">
            <div class="tooltip-label">Need help?</div>
            <button class="chat-btn"
                style="background: #10b981; color: white; border: none; width: 56px; height: 56px; border-radius: 50%; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.4); display: flex; align-items: center; justify-content: center; cursor: pointer;">
                <svg style="width: 28px; height: 28px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Enhanced Scripts -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Flash Deal Timer Setup (Safe against negatives)
                let time = 2 * 3600 + 15 * 60 + 30; // Starts at 02:15:30
                const timerEl = document.getElementById('flash-deal-timer');
                if (timerEl) {
                    const interval = setInterval(() => {
                        if (time <= 0) {
                            clearInterval(interval);
                            timerEl.textContent = '00:00:00';
                            return;
                        }
                        time--;
                        const h = Math.floor(time / 3600).toString().padStart(2, '0');
                        const m = Math.floor((time % 3600) / 60).toString().padStart(2, '0');
                        const s = (time % 60).toString().padStart(2, '0');
                        timerEl.textContent = `${h}:${m}:${s}`;
                    }, 1000);
                }
            });
        </script>

    </div>
@endsection