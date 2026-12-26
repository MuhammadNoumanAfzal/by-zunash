@extends('user.layouts.app')

@section('title', $category['name'] . ' | Luxury Leather Pakistan | By Zunash')
@section('meta_description', ($category['tagline'] ?? '') . ' Handcrafted pure full-grain ' . $category['name'] . ' with nationwide delivery and Cash on Delivery across Pakistan.')
@section('canonical', route('category', $category['slug']))

@section('content')
<div class="min-h-screen text-stone-900 dark:text-stone-100" style="background-color: #F7F5F0;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-5">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-3">
            <ol class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-stone-500">
                <li><a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Home</a></li>
                <li class="text-stone-300">/</li>
                <li><a href="{{ route('shop') }}" class="hover:text-stone-900 transition-colors">Shop</a></li>
                <li class="text-stone-300">/</li>
                <li class="text-stone-900 font-semibold" aria-current="page">{{ $category['name'] }}</li>
            </ol>
        </nav>

        <!-- Editorial Header -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-6 border-b border-[#E6DFD3]">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-normal text-[#1A0408] tracking-tight leading-tight">
                    {{ $category['name'] }}
                </h1>
                @if(!empty($category['tagline']))
                    <p class="text-sm text-stone-500 mt-1.5 font-normal max-w-2xl">
                        {{ $category['tagline'] }}
                    </p>
                @endif
            </div>
            <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#24160F] transition-colors self-start lg:self-auto">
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
