@extends('user.layouts.app')

@php
    $activeCategory = $activeCategory ?? request('category', 'all');
    $activeSort = $activeSort ?? request('sort', 'featured');
    $activePriceRange = $activePriceRange ?? request('price_range', 'all');
    $dbCategories = \App\Models\Category::where('is_active', true)->orderBy('display_order')->get();
@endphp

@section('title', 'Curated Sets & Atelier Deals | By Zunash Pakistan')
@section('meta_description', 'Discover curated full-grain leather gift sets and exclusive bundle deals by By Zunash Pakistan with complimentary keepsake packaging and nationwide COD.')
@section('canonical', route('deals'))

@section('content')
<div class="min-h-screen text-stone-900 dark:text-stone-100" style="background-color: #F7F5F0;">

    <!-- =========================================================================
         1. CLEAN EDITORIAL DEALS HEADER (MATCHING MEHAAJ ALABASTER THEME)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-5">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-3">
            <ol class="flex items-center gap-2 text-xs sm:text-sm text-stone-500">
                <li><a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Home</a></li>
                <li class="text-stone-300">/</li>
                <li class="text-stone-900 font-semibold" aria-current="page">Curated Sets &amp; Deals</li>
            </ol>
        </nav>

        <!-- Title + Sort Controls -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-6 border-b border-[#E6DFD3]">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-normal text-[#1A0408] tracking-tight leading-tight">
                    Curated Sets &amp; Atelier Deals
                </h1>
                <p class="text-sm text-stone-500 mt-1.5 font-normal">
                    {{ $deals->count() }} harmoniously paired full-grain leather sets — complete with luxury gift packaging &amp; nationwide COD.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($activeCategory !== 'all' || $activePriceRange !== 'all' || $activeSort !== 'featured')
                    <a
                        href="{{ route('deals') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#26060E] transition-colors"
                    >
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-stone-500"></i>
                        <span>Reset</span>
                    </a>
                @endif

                <form action="{{ route('deals') }}" method="GET" class="inline-flex">
                    @if($activeCategory !== 'all')<input type="hidden" name="category" value="{{ $activeCategory }}">@endif
                    <select
                        name="sort"
                        onchange="this.form.submit()"
                        aria-label="Sort deals"
                        class="px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#C5A16B] focus:outline-none cursor-pointer"
                    >
                        <option value="featured" {{ $activeSort === 'featured' ? 'selected' : '' }}>Sort: Featured</option>
                        <option value="savings" {{ $activeSort === 'savings' ? 'selected' : '' }}>Biggest Savings</option>
                        <option value="price_asc" {{ $activeSort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Clean Horizontal Category Filter Pills (100% Dynamic from DB) -->
        @if($dbCategories->count() > 0)
            <div class="pt-5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('deals') }}"
                        class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                        style="{{ $activeCategory === 'all' ? 'background: #1C1410; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                    >
                        All Sets
                    </a>
                    @foreach($dbCategories as $cat)
                        <a
                            href="{{ route('deals', ['category' => $cat->slug]) }}"
                            class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                            style="{{ $activeCategory === $cat->slug ? 'background: #1C1410; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                        >
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
                <span class="text-xs sm:text-sm text-stone-500 font-medium">
                    {{ $deals->count() }} {{ \Illuminate\Support\Str::plural('Set', $deals->count()) }}
                </span>
            </div>
        @endif
    </div>

    <!-- =========================================================================
         2. FULL-WIDTH 3-COLUMN LUXURY DEAL CARDS (REAL DB DEALS ONLY)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 pt-3">
        @if($deals->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($deals as $deal)
                    @php
                        $dealPrice = (float)($deal->deal_price ?? 0);
                        $origPrice = (float)($deal->original_price ?? 0);
                        $discountPct = ($origPrice > $dealPrice && $origPrice > 0) ? (int)round((($origPrice - $dealPrice) / $origPrice) * 100) : 0;
                        $dealImg = !empty($deal->image) ? asset(ltrim($deal->image, '/')) : '';
                        $itemsCount = $deal->products ? $deal->products->count() : 0;
                    @endphp
                    <div class="group bg-white rounded-2xl border border-[#EAE2D6] overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col h-full">

                        <!-- Deal Photo -->
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-[#F2EDE4]">
                            <a href="{{ route('deal.details', $deal->slug) }}" class="block w-full h-full">
                                @if($dealImg)
                                    <img
                                        src="{{ $dealImg }}"
                                        alt="{{ $deal->title }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-stone-400">
                                        <i data-lucide="gift" class="w-10 h-10"></i>
                                    </div>
                                @endif
                            </a>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] uppercase tracking-[0.14em] font-semibold text-white backdrop-blur-md" style="background: rgba(28, 20, 16, 0.85);">
                                {{ !empty($deal->badge) ? $deal->badge : 'Curated Set' }}
                            </span>
                            @if($discountPct > 0)
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md text-[10px] uppercase tracking-wider font-bold text-white shadow-sm" style="background: #9B3C2B;">
                                    -{{ $discountPct }}% OFF
                                </span>
                            @endif
                        </div>

                        <!-- Deal Details -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-[11px] uppercase tracking-[0.12em] font-semibold mb-1.5" style="color: #7D6B5D;">
                                    <span>Luxury Gift Set</span>
                                    @if($itemsCount > 0)
                                        <span>{{ $itemsCount }} {{ \Illuminate\Support\Str::plural('Piece', $itemsCount) }}</span>
                                    @endif
                                </div>

                                <a href="{{ route('deal.details', $deal->slug) }}" class="block">
                                    <h3 class="font-sans text-[17px] font-semibold text-[#1A0408] group-hover:text-[#9A6B2F] transition-colors leading-snug line-clamp-1">
                                        {{ $deal->title }}
                                    </h3>
                                </a>

                                @if(!empty($deal->subtitle) || !empty($deal->description))
                                    <p class="mt-1.5 line-clamp-2 font-normal leading-relaxed" style="font-size: 14px; color: #4B423C;">
                                        {{ strip_tags($deal->subtitle ?: $deal->description) }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-5 pt-4 border-t border-stone-100 space-y-3.5">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-lg font-bold text-[#1A0408]">
                                                PKR {{ number_format($dealPrice) }}
                                            </span>
                                            @if($origPrice > $dealPrice)
                                                <span class="text-xs text-stone-400 line-through">
                                                    PKR {{ number_format($origPrice) }}
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[11px] text-stone-400">
                                            Cash on Delivery &amp; Gift Box
                                        </span>
                                    </div>
                                    @if($origPrice > $dealPrice)
                                        <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-[#FAF4EC]" style="color: #8A5A1E;">
                                            Save PKR {{ number_format($origPrice - $dealPrice) }}
                                        </span>
                                    @endif
                                </div>

                                <a
                                    href="{{ route('deal.details', $deal->slug) }}"
                                    class="w-full py-2.5 px-4 rounded-lg text-[11px] uppercase tracking-[0.16em] font-semibold text-white flex items-center justify-center gap-2 transition-all hover:brightness-115 active:scale-[0.98]"
                                    style="background: #1C1410;"
                                >
                                    <span>View Set Details</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-[#EAE2D6] p-12 text-center max-w-lg mx-auto my-8 shadow-2xs">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-[#F7F5F0] border border-[#E2DAD0] flex items-center justify-center text-[#9A6B2F]">
                    <i data-lucide="gift" class="w-6 h-6"></i>
                </div>
                <h3 class="font-serif text-2xl font-medium text-[#1A0408] mb-2">
                    No Curated Sets Available Yet
                </h3>
                <p class="text-sm text-stone-500 mb-6">
                    Explore our full handcrafted leather collection in the meantime.
                </p>
                <a
                    href="{{ route('shop') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-semibold text-white"
                    style="background: #1C1410;"
                >
                    <span>Explore Collection</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287]"></i>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
