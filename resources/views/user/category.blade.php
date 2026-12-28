@extends('user.layouts.app')

@section('title', $category['name'] . ' | Luxury Leather Pakistan | By Zunash')
@section('meta_description', ($category['tagline'] ?? '') . ' Handcrafted pure full-grain ' . $category['name'] . ' with nationwide delivery and Cash on Delivery across Pakistan.')
@section('canonical', route('category', $category['slug']))

@section('content')
<div class="min-h-screen text-stone-900 dark:text-stone-100" style="background-color: #F7F5F0;">
    @php
        $catSlugLower = strtolower($category['slug'] ?? '');
        $isWomenCat = str_contains($catSlugLower, 'women');
        $catHeroImg = asset($isWomenCat ? 'images/hero/cat-hero-women.jpg' : 'images/hero/cat-hero-men.jpg') . '?v=20261228b';
        $catHeroTagline = !empty($category['tagline'])
            ? $category['tagline']
            : 'Handcrafted from 100% pure full-grain leather — delivered across Pakistan.';
    @endphp
    <!-- Editorial Category Hero Banner -->
    <section class="relative w-full overflow-hidden flex items-center" style="min-height: 480px; height: clamp(480px, 64vh, 620px); background: #1A100B;">
        <img
            src="{{ $catHeroImg }}"
            alt="{{ $category['name'] }}"
            class="absolute inset-0 w-full h-full object-cover"
            style="object-position: center 20%;"
        >
        <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(16, 10, 6, 0.88) 0%, rgba(16, 10, 6, 0.52) 45%, rgba(16, 10, 6, 0.12) 100%);"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 w-full">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="block" style="width: 22px; height: 1px; background-color: #E5C287;"></span>
                    <span class="text-xs uppercase tracking-[0.22em] font-semibold" style="color: #F0C978;">
                        {{ $category['name'] }} COLLECTION
                    </span>
                </div>
                <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-normal text-white tracking-tight leading-tight">
                    {{ $category['name'] }}'s Handcrafted Collection
                </h1>
                <p class="mt-3 text-sm sm:text-base font-normal leading-relaxed" style="color: rgba(255, 255, 255, 0.88);">
                    {{ $catHeroTagline }}
                </p>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-5">
        <!-- Breadcrumb & Catalog Link -->
        <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-[#E6DFD3]">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-stone-500">
                    <li><a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Home</a></li>
                    <li class="text-stone-300">/</li>
                    <li><a href="{{ route('shop') }}" class="hover:text-stone-900 transition-colors">Shop</a></li>
                    <li class="text-stone-300">/</li>
                    <li class="text-stone-900 font-semibold" aria-current="page">{{ $category['name'] }}</li>
                </ol>
            </nav>
            <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#24160F] transition-colors">
                <span>View Full Catalog</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <!-- Horizontal Subcategory / Category Pill Strip -->
        <div class="pt-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @if(isset($subcategories) && $subcategories->isNotEmpty())
                    <a
                        href="{{ route('category', $category['slug']) }}"
                        class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                        style="{{ ($activeSubcategory ?? 'all') === 'all' ? 'background: #24160F; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                    >
                        All {{ $category['name'] }}
                    </a>
                    @foreach($subcategories as $sub)
                        <a
                            href="{{ route('category', ['slug' => $category['slug'], 'subcategory' => $sub->slug]) }}"
                            class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                            style="{{ ($activeSubcategory ?? '') === $sub->slug ? 'background: #24160F; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                        >
                            {{ $sub->name }}
                        </a>
                    @endforeach
                @else
                    <a href="{{ route('shop') }}" class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium" style="background: #EFECE6; color: #3D3530;">All Collections</a>
                    @foreach($categories as $slug => $cat)
                        <a
                            href="{{ route('category', $slug) }}"
                            class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                            style="{{ $category['slug'] === $slug ? 'background: #24160F; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                        >
                            {{ $cat['name'] }}
                        </a>
                    @endforeach
                @endif
            </div>

            <span class="text-xs sm:text-sm text-stone-500 font-medium">
                {{ count($products) }} {{ \Illuminate\Support\Str::plural('Item', count($products)) }}
            </span>
        </div>
    </div>

    <!-- 4-Column Product Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 pt-3">
        @if(count($products) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @foreach($products as $product)
                    <x-user.components.product-card :product="$product" />
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-[#E6DFD3] p-12 text-center max-w-lg mx-auto my-8">
                <h3 class="font-serif text-2xl font-medium text-[#1A0408] mb-2">No Creations Here Yet</h3>
                <p class="text-sm text-stone-500 mb-6">Explore our other handcrafted collections.</p>
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-semibold text-white" style="background: #24160F;">
                    <span>View All Collections</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
