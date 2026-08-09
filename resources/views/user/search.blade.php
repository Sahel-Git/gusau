@extends('user.layouts.app')

@section('title', 'Search Results')

@section('content')
<style>
    .u-grid-layout {
        display: grid;
        gap: 1rem;
        padding: 0 1rem 1rem 1rem;
        grid-template-columns: repeat(2, 1fr);
    }
    @media (min-width: 640px) {
        .u-grid-layout { grid-template-columns: repeat(3, 1fr); }
    }
    @media (min-width: 1024px) {
        .u-grid-layout { grid-template-columns: repeat(5, 1fr); }
    }
    .search-header {
        padding: 2rem 1rem;
        text-align: center;
        background: white;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 2rem;
    }
    .search-title {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }
    .search-meta {
        color: #6b7280;
        font-size: 0.95rem;
    }
    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
        color: #6b7280;
    }
    /* Category Card Styles */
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
    .u-service-card-left img { width: 100%; height: 100%; object-fit: cover; }
    .u-service-card-center { flex: 1; padding: 0 1rem; overflow: hidden; }
    .u-service-card-title { margin: 0 0 0.25rem 0; font-size: 1rem; font-weight: 700; color: #1f2937; }
    .u-service-card-desc { margin: 0; font-size: 0.8125rem; color: #6b7280; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .u-service-list-layout { display: flex; flex-direction: column; padding: 0 1rem 1rem 1rem; }
</style>

<div class="marketplace-wrapper" style="max-width: 1400px; margin: 0 auto;">
    <div class="search-header">
        @if(isset($error))
            <h1 class="search-title" style="color: #ef4444;">Search Error</h1>
            <p class="search-meta">{{ $error }}</p>
        @else
            <h1 class="search-title">Search Results for "{{ $query }}"</h1>
            <p class="search-meta">Found {{ $products->count() + $services->count() + $stores->count() + $categories->count() }} results</p>
        @endif
    </div>

    @if(!isset($error))
        @php
            $hasResults = false;
        @endphp

        <!-- 1. Products -->
        @if($products->count() > 0)
            @php $hasResults = true; @endphp
            @include('user.partials.section-title', ['title' => 'Products'])
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 px-4 pb-4">
                @foreach($products as $product)
                    @include('user.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif

        <!-- 2. Services -->
        @if($services->count() > 0)
            @php $hasResults = true; @endphp
            @include('user.partials.section-title', ['title' => 'Services'])
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 px-4 pb-4">
                @foreach($services as $service)
                    <x-service-card :listing="$service" />
                @endforeach
            </div>
        @endif

        <!-- 3. Stores -->
        @if($stores->count() > 0)
            @php $hasResults = true; @endphp
            @include('user.partials.section-title', ['title' => 'Stores'])
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 px-4 pb-4">
                @foreach($stores as $store)
                    @include('user.partials.vendor-card', ['vendor' => $store])
                @endforeach
            </div>
        @endif

        <!-- 4. Categories -->
        @if($categories->count() > 0)
            @php $hasResults = true; @endphp
            @include('user.partials.section-title', ['title' => 'Categories'])
            <div class="u-service-list-layout">
                @foreach($categories as $category)
                    <a href="{{ $category->isProduct() ? route('category.show', $category->slug) : route('services.index', ['category' => $category->slug]) }}" class="u-service-card">
                        <div class="u-service-card-left">
                            <img src="{{ get_image_url($category->image_path, $category->type ?? 'category') }}" alt="{{ $category->name }}">
                        </div>
                        <div class="u-service-card-center">
                            <h4 class="u-service-card-title">{{ $category->name }}</h4>
                            <p class="u-service-card-desc">{{ $category->description ?? 'Explore ' . strtolower($category->name) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if(!$hasResults)
            <div class="empty-state">
                <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 style="font-size: 1.25rem; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">No results found</h3>
                <p>We couldn't find anything matching "{{ $query }}". Try adjusting your keywords.</p>
            </div>
        @endif
    @endif
</div>
@endsection
