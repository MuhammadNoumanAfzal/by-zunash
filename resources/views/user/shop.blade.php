@extends('user.layouts.app')

@php
    $activeSubSlug = request('subcategory');
    $activeSubName = null;
    if ($activeSubSlug && $activeSubSlug !== 'all') {
        $subObj = \App\Models\Subcategory::where('slug', $activeSubSlug)->first();
        $activeSubName = $subObj?->name;
    }
    $activeCatObj = ($activeCategory !== 'all' && isset($categories[$activeCategory])) ? $categories[$activeCategory] : null;
    if ($activeSubName && $activeCatObj) {
        $pageHeading = $activeCatObj['name'] . "'s " . $activeSubName;
    } elseif ($activeCatObj) {
        $pageHeading = $activeCatObj['name'] . "'s Handcrafted Collection";
    } else {
        $pageHeading = 'Handcrafted Leather Collection';
    }
    $activeFiltersCount = (request('min_price') || request('max_price') ? 1 : 0) + (request('sort') ? 1 : 0);
@endphp

@section('title', $pageHeading . ' | By Zunash Pakistan')
@section('meta_description', 'Explore the handcrafted By Zunash leather collection sculpted from 100% pure full-grain hides. Nationwide Cash on Delivery across Pakistan.')
@section('canonical', url()->current())

@section('content')
<div
    x-data="{ priceOpen: false }"
    class="min-h-screen text-stone-900 dark:text-stone-100"
    style="background-color: #F7F5F0;"
>
    <!-- =========================================================================
         0. EDITORIAL CATEGORY HERO BANNER (MEN & WOMEN)
         ========================================================================= -->
    @if($activeCatObj)
        @php
            $catSlugLower = strtolower($activeCatObj['slug'] ?? '');
            $isWomenCat = str_contains($catSlugLower, 'women');
            $catHeroImg = asset($isWomenCat ? 'images/hero/cat-hero-women.jpg' : 'images/hero/cat-hero-men.jpg') . '?v=20261228b';
            $catHeroTagline = !empty($activeCatObj['tagline'])
                ? $activeCatObj['tagline']
                : 'Handcrafted from 100% pure full-grain leather — delivered across Pakistan.';
        @endphp
        <section class="relative w-full overflow-hidden flex items-center" style="min-height: 480px; height: clamp(480px, 64vh, 620px); background: #1A100B;">
            <img
                src="{{ $catHeroImg }}"
                alt="{{ $pageHeading }}"
                class="absolute inset-0 w-full h-full object-cover"
                style="object-position: center 20%;"
            >
            <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(16, 10, 6, 0.88) 0%, rgba(16, 10, 6, 0.56) 46%, rgba(16, 10, 6, 0.14) 100%);"></div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 w-full">
                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-2.5 mb-3">
                        <span class="block" style="width: 22px; height: 1px; background-color: #E5C287;"></span>
                        <span class="text-xs uppercase tracking-[0.22em] font-semibold" style="color: #F0C978;">
                            {{ $activeCatObj['name'] }} COLLECTION
                        </span>
                    </div>
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-normal text-white tracking-tight leading-tight">
                        {{ $pageHeading }}
                    </h1>
                    <p class="mt-3 text-sm sm:text-base font-normal leading-relaxed" style="color: rgba(255, 255, 255, 0.88);">
                        {{ $catHeroTagline }}
                    </p>
                </div>
            </div>
        </section>
    @endif

    <!-- =========================================================================
         1. EDITORIAL COLLECTION HEADER (CLEAN LUXURY LAYOUT — MATCHING MEHAAJ)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-5">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-3">
            <ol class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-stone-500">
                <li><a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Home</a></li>
                <li class="text-stone-300">/</li>
                <li><a href="{{ route('shop') }}" class="hover:text-stone-900 transition-colors {{ !$activeCatObj ? 'text-stone-900 font-semibold' : '' }}">Shop</a></li>
                @if($activeCatObj)
                    <li class="text-stone-300">/</li>
                    <li><a href="{{ route('category', $activeCatObj['slug']) }}" class="hover:text-stone-900 transition-colors {{ !$activeSubName ? 'text-stone-900 font-semibold' : '' }}">{{ $activeCatObj['name'] }}</a></li>
                @endif
                @if($activeSubName)
                    <li class="text-stone-300">/</li>
                    <li class="text-stone-900 font-semibold" aria-current="page">{{ $activeSubName }}</li>
                @endif
            </ol>
        </nav>

        <!-- Title + Right Filter/Sort/Price Pills -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-6 border-b border-[#E6DFD3]">
            <div>
                @if(!$activeCatObj)
                    <h1 class="font-serif text-3xl sm:text-4xl font-normal text-[#1A0408] tracking-tight leading-tight">
                        {{ $pageHeading }}
                    </h1>
                @endif
                <p class="text-sm text-stone-500 {{ !$activeCatObj ? 'mt-1.5' : '' }} font-normal">
                    {{ $products->total() }} Masterpiece Creations — Hand-stitched in Lahore from 100% full-grain leather. Cash on Delivery across Pakistan.
                </p>
            </div>

            <!-- Right Clean Pill Controls -->
            <div class="flex flex-wrap items-center gap-2.5">
                @if($activeCategory !== 'all' || ($activeSubSlug && $activeSubSlug !== 'all') || $activeFiltersCount > 0)
                    <a
                        href="{{ route('shop') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#24160F] transition-colors"
                    >
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-stone-500"></i>
                        <span>Reset</span>
                    </a>
                @endif

                <!-- Sort Pill -->
                <form action="{{ url()->current() }}" method="GET" class="inline-flex">
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    @if(request('subcategory'))<input type="hidden" name="subcategory" value="{{ request('subcategory') }}">@endif
                    @if(request('min_price'))<input type="hidden" name="min_price" value="{{ request('min_price') }}">@endif
                    @if(request('max_price'))<input type="hidden" name="max_price" value="{{ request('max_price') }}">@endif
                    <select
                        name="sort"
                        onchange="this.form.submit()"
                        aria-label="Sort products"
                        class="px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#C5A16B] focus:outline-none cursor-pointer"
                    >
                        <option value="" {{ !request('sort') ? 'selected' : '' }}>Sort: Featured</option>
                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Sort: Newest</option>
                        <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>

                <!-- Price Dropdown Pill (PKR) -->
                <div class="relative" @click.outside="priceOpen = false">
                    <button
                        type="button"
                        @click="priceOpen = !priceOpen"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#C5A16B] transition-colors cursor-pointer"
                    >
                        <span>{{ request('min_price') || request('max_price') ? ('PKR ' . number_format((int)(request('min_price') ?: 0)) . '–' . (request('max_price') ? number_format((int)request('max_price')) : '∞')) : 'Price: All' }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-stone-400"></i>
                    </button>

                    <div
                        x-show="priceOpen"
                        x-cloak
                        class="absolute right-0 mt-2 w-64 rounded-2xl bg-white border border-[#E2DAD0] shadow-xl p-4 z-40"
                    >
                        <form action="{{ url()->current() }}" method="GET" class="space-y-3">
                            @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                            @if(request('subcategory'))<input type="hidden" name="subcategory" value="{{ request('subcategory') }}">@endif
                            @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                            <div class="grid grid-cols-2 gap-2.5">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min PKR" min="0" class="w-full px-3 py-2 text-xs rounded-lg bg-[#FAF8F5] border border-stone-200 focus:outline-none focus:border-[#C5A16B]">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max PKR" min="0" class="w-full px-3 py-2 text-xs rounded-lg bg-[#FAF8F5] border border-stone-200 focus:outline-none focus:border-[#C5A16B]">
                            </div>
                            <button type="submit" class="w-full py-2 rounded-lg text-xs uppercase tracking-wider font-semibold text-white cursor-pointer" style="background: #24160F;">
                                Apply
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- =========================================================================
             2. HORIZONTAL CATEGORY / SUBCATEGORY PILL STRIP + ITEM COUNT
             ========================================================================= -->
        <div class="pt-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @if($activeCatObj && !empty($activeCatObj['subcategories']))
                    <span class="text-xs uppercase tracking-[0.14em] text-stone-500 font-semibold mr-1">
                        {{ $activeCatObj['name'] }}:
                    </span>
                    <a
                        href="{{ route('category', $activeCatObj['slug']) }}"
                        class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                        style="{{ !$activeSubSlug || $activeSubSlug === 'all' ? 'background: #24160F; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                    >
                        All {{ $activeCatObj['name'] }}
                    </a>
                    @foreach($activeCatObj['subcategories'] as $sub)
                        <a
                            href="{{ route('shop', ['category' => $activeCatObj['slug'], 'subcategory' => $sub['slug']]) }}"
                            class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                            style="{{ $activeSubSlug === $sub['slug'] ? 'background: #24160F; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                        >
                            {{ $sub['name'] }}
                        </a>
                    @endforeach
                @else
                    <a
                        href="{{ route('shop') }}"
                        class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                        style="{{ $activeCategory === 'all' ? 'background: #24160F; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                    >
                        All Collections
                    </a>
                    @foreach($categories as $slug => $cat)
                        <a
                            href="{{ route('category', $slug) }}"
                            class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                            style="{{ $activeCategory === $slug ? 'background: #24160F; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                        >
                            {{ $cat['name'] }}
                        </a>
                    @endforeach
                @endif
            </div>

            <span class="text-xs sm:text-sm text-stone-500 font-medium">
                {{ $products->total() }} {{ \Illuminate\Support\Str::plural('Item', $products->total()) }}
            </span>
        </div>
    </div>

    <!-- =========================================================================
         3. BORDERLESS EDITORIAL 4-COLUMN PRODUCT GRID
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 pt-3">
        @if(count($products) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @foreach($products as $item)
                    <x-user.components.product-card :product="$item" />
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="mt-12 pt-8 border-t border-[#E6DFD3] flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-stone-500">
                        Showing <strong class="text-stone-900">{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong> of <strong class="text-stone-900">{{ $products->total() }}</strong>
                    </p>
                    <nav class="flex items-center gap-1.5" aria-label="Pagination">
                        @if ($products->onFirstPage())
                            <span class="px-4 py-2 rounded-xl border border-[#E2DAD0] text-sm text-stone-400 cursor-not-allowed">Previous</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 rounded-xl border border-[#E2DAD0] bg-white text-sm font-medium text-stone-800 hover:border-[#24160F]">Previous</a>
                        @endif
                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if ($page == $products->currentPage())
                                <span class="w-9 h-9 rounded-xl text-sm font-semibold flex items-center justify-center text-white" style="background: #24160F;">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="w-9 h-9 rounded-xl border border-[#E2DAD0] bg-white text-sm font-medium text-stone-700 hover:border-[#24160F] flex items-center justify-center">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 rounded-xl border border-[#E2DAD0] bg-white text-sm font-medium text-stone-800 hover:border-[#24160F]">Next</a>
                        @else
                            <span class="px-4 py-2 rounded-xl border border-[#E2DAD0] text-sm text-stone-400 cursor-not-allowed">Next</span>
                        @endif
                    </nav>
                </div>
            @endif
        @else
            <div class="bg-white rounded-2xl border border-[#E6DFD3] p-12 text-center max-w-lg mx-auto my-8">
                <h3 class="font-serif text-2xl font-medium text-[#1A0408] mb-2">
                    No Creations Here Yet
                </h3>
                <p class="text-sm text-stone-500 mb-6">
                    Explore our full collection or reset your active filters.
                </p>
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-semibold text-white" style="background: #24160F;">
                    <span>View All Collections</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
