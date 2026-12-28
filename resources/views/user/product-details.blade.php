@extends('user.layouts.app')

@section('title', $product['name'] . ' | Luxury Leather Pakistan | By Zunash')
@section('meta_description', $product['short_description'] . ' Handcrafted pure full-grain leather ' . $product['name'] . '. Nationwide Cash on Delivery across Pakistan.')
@section('meta_keywords', $product['name'] . ', ' . $product['category_name'] . ', pure leather Pakistan, full grain leather ' . $product['category'] . ', By Zunash, Cash on Delivery')
@section('canonical', route('product.details', $product['slug']))
@section('og_type', 'product')
@section('og_image', $product['image'])

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "Product",
            "@id": "{{ route('product.details', $product['slug']) }}/#product",
            "name": "{{ addslashes($product['name']) }}",
            "image": [
                "{{ $product['image'] }}"
                @if(!empty($product['gallery']))
                    @foreach($product['gallery'] as $img)
                        ,"{{ $img }}"
                    @endforeach
                @endif
            ],
            "description": "{{ addslashes(strip_tags($product['description'] ?? $product['short_description'])) }}",
            "sku": "{{ $product['sku'] ?? ('BZ-' . str_pad($product['id'], 4, '0', STR_PAD_LEFT)) }}",
            "mpn": "BZ-{{ $product['id'] }}",
            "brand": {
                "@type": "Brand",
                "name": "By Zunash"
            },
            "category": "{{ addslashes($product['category_name']) }}",
            "offers": {
                "@type": "Offer",
                "url": "{{ route('product.details', $product['slug']) }}",
                "priceCurrency": "PKR",
                "price": "{{ $product['price'] }}",
                "priceValidUntil": "2027-12-31",
                "itemCondition": "https://schema.org/NewCondition",
                "availability": "{{ (($product['availability'] ?? '') === 'out_of_stock' || (isset($product['in_stock']) && !$product['in_stock'])) ? 'https://schema.org/OutOfStock' : ((($product['availability'] ?? '') === 'on_demand') ? 'https://schema.org/PreOrder' : 'https://schema.org/InStock') }}",
                "seller": {
                    "@type": "Organization",
                    "name": "By Zunash"
                }
            },
            @if(($product['reviews_count'] ?? 0) > 0)
            "aggregateRating": {
                "@type": "AggregateRating",
                "ratingValue": "{{ $product['rating'] }}",
                "reviewCount": "{{ $product['reviews_count'] }}",
                "bestRating": "5",
                "worstRating": "1"
            },
            @endif
        },
        {
            "@type": "BreadcrumbList",
            "@id": "{{ route('product.details', $product['slug']) }}/#breadcrumb",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "{{ route('home') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "{{ addslashes($product['category_name']) }}",
                    "item": "{{ route('category', $product['category']) }}"
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "{{ addslashes($product['name']) }}",
                    "item": "{{ route('product.details', $product['slug']) }}"
                }
            ]
        }
    ]
}
</script>
@endpush

@section('content')
@php
    $isOutOfStock = (($product['availability'] ?? '') === 'out_of_stock' || (isset($product['in_stock']) && !$product['in_stock']));
    $isOnDemand = (($product['availability'] ?? '') === 'on_demand');

    $productJson = json_encode([
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'original_price' => $product['original_price'] ?? null,
        'image' => $product['image'],
        'category' => $product['category'],
        'category_name' => $product['category_name'] ?? '',
        'slug' => $product['slug'],
        'colors' => $product['colors'] ?? [],
        'availability' => $product['availability'] ?? ($isOutOfStock ? 'out_of_stock' : ($isOnDemand ? 'on_demand' : 'in_stock')),
        'in_stock' => !$isOutOfStock,
        'lead_time' => $product['lead_time'] ?? null,
        'allowed_payment_methods' => $product['allowed_payment_methods'] ?? 'all',
        'custom_shipping_charge' => $product['custom_shipping_charge'] ?? null,
        'is_free_shipping' => !empty($product['is_free_shipping']),
        'weight_kg' => $product['weight_kg'] ?? null
    ]);

    $beltSizes = ['30', '32', '34', '36', '38', '40', '42'];
    $isBelt = ($product['category'] === 'belts');

    // Addon cross-sells preparation
    $addonsData = ($addons ?? collect())->map(function($a) use ($product) {
        $discountPct = (int)($product['addon_discount_percent'] ?? 15);
        $originalPrice = (float)($a->price ?? ($a['price'] ?? 0));
        $discountedPrice = round($originalPrice * (1 - ($discountPct / 100)));
        return [
            'id' => $a->id ?? ($a['id'] ?? 0),
            'name' => $a->name ?? ($a['name'] ?? ''),
            'image' => $a->image ?? ($a['image'] ?? ''),
            'original_price' => $originalPrice,
            'price' => $discountedPrice,
            'savings' => max(0, $originalPrice - $discountedPrice),
            'category' => $a->category_slug ?? ($a['category_slug'] ?? 'accessories'),
            'colors' => $a->colors ?? ($a['colors'] ?? []),
            'selected' => false,
        ];
    })->values();

    // Gift Set Upgrade preparation
    $companionGiftSet = null;
    if (!empty($giftDeal)) {
        $companionGiftSet = [
            'id' => $giftDeal->id,
            'title' => $giftDeal->title,
            'subtitle' => $giftDeal->subtitle ?? 'Pair with complementary creation in rigid presentation box',
            'slug' => $giftDeal->slug,
            'image' => $giftDeal->image,
            'deal_price' => (float)$giftDeal->deal_price,
            'original_price' => (float)($giftDeal->original_price ?: $giftDeal->deal_price),
            'savings' => max(0, (float)($giftDeal->original_price ?: $giftDeal->deal_price) - (float)$giftDeal->deal_price),
        ];
    } elseif (!empty($product['has_gift_set']) && !empty($product['gift_set_title'])) {
        $companionGiftSet = [
            'id' => 'custom-gift-set',
            'title' => $product['gift_set_title'],
            'subtitle' => $product['gift_set_subtitle'] ?? 'Handcrafted creations paired together in a rigid gold-embossed presentation box.',
            'image' => $product['gift_set_image'] ?: '/images/brand/artisan-craft.jpg',
            'deal_price' => (float)($product['gift_set_price'] ?: $product['price']),
            'original_price' => (float)($product['gift_set_original_price'] ?: ($product['price'] * 1.3)),
            'savings' => max(0, (float)($product['gift_set_original_price'] ?: ($product['price'] * 1.3)) - (float)($product['gift_set_price'] ?: $product['price'])),
        ];
    }
@endphp

<div 
    x-data="{ 
        product: {{ $productJson }},
        activeImage: '{{ $product['image'] }}',
        activeImageIndex: 0,
        gallery: {{ json_encode($product['gallery'] ?? [$product['image']]) }},
        selectedColor: '{{ !empty($product['colors']) ? $product['colors'][0]['name'] : '' }}',
        selectedSize: '{{ $isBelt ? '34' : '' }}',
        sizeGuideOpen: false,
        quantity: 1,
        activeTab: 'description',
        isZoomed: false,
        zoomX: 50,
        zoomY: 50,
        lightboxOpen: false,
        touchStartX: 0,
        touchEndX: 0,
        showStickyBar: false,

        // Customization & Name Engraving
        customizationType: 'normal',
        engravedName: '',
        selectedFoil: 'gold',
        hasEngraving: {{ !empty($product['has_engraving']) ? 'true' : 'false' }},
        engravingPrice: {{ (float)($product['engraving_price'] ?? 0) }},
        engravingNote: '{{ addslashes($product['engraving_note'] ?? 'Advance payment only. Personalised, so not returnable for change of mind.') }}',

        // Cross-sell Addons
        addons: {{ json_encode($addonsData) }},

        get isEngravingActive() {
            return this.hasEngraving && this.customizationType === 'engraving' && this.engravedName.trim().length > 0;
        },
        get currentProductPrice() {
            return Number(this.product.price) + (this.hasEngraving && this.customizationType === 'engraving' ? this.engravingPrice : 0);
        },
        get selectedAddons() {
            return this.addons.filter(a => a.selected);
        },
        get addonsTotalPrice() {
            return this.selectedAddons.reduce((sum, a) => sum + a.price, 0);
        },
        get addonsTotalOriginalPrice() {
            return this.selectedAddons.reduce((sum, a) => sum + a.original_price, 0);
        },
        get addonsTotalSavings() {
            return this.addonsTotalOriginalPrice - this.addonsTotalPrice;
        },

        handleTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        handleTouchEnd(e) {
            this.touchEndX = e.changedTouches[0].screenX;
            if (this.touchStartX - this.touchEndX > 40) {
                this.nextImage();
            } else if (this.touchEndX - this.touchStartX > 40) {
                this.prevImage();
            }
        },
        handleMouseMove(e) {
            const rect = e.currentTarget.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            this.zoomX = Math.max(0, Math.min(100, x));
            this.zoomY = Math.max(0, Math.min(100, y));
        },
        setActiveImage(url, index) {
            this.activeImage = url;
            this.activeImageIndex = index;
        },
        selectColor(name, imageUrl) {
            this.selectedColor = name;
            if (imageUrl) {
                this.activeImage = imageUrl;
                this.product.image = imageUrl;
                const idx = this.gallery.indexOf(imageUrl);
                if (idx >= 0) this.activeImageIndex = idx;
            }
        },
        nextImage() {
            this.activeImageIndex = (this.activeImageIndex + 1) % this.gallery.length;
            this.activeImage = this.gallery[this.activeImageIndex];
        },
        prevImage() {
            this.activeImageIndex = (this.activeImageIndex - 1 + this.gallery.length) % this.gallery.length;
            this.activeImage = this.gallery[this.activeImageIndex];
        },
        getVariantLabel() {
            const parts = [];
            if (this.selectedColor) parts.push(this.selectedColor);
            if (this.selectedSize) parts.push('Size ' + this.selectedSize + (this.product.category === 'belts' ? '″' : ''));
            return parts.length ? parts.join(' • ') : null;
        },
        addToCart() {
            const isEngraved = this.isEngravingActive;
            $store.cart.addItem(
                this.product, 
                this.getVariantLabel(), 
                this.quantity, 
                false,
                {
                    price: this.currentProductPrice,
                    engraved_name: isEngraved ? this.engravedName.trim().toUpperCase() : null,
                    allowed_payment_methods: isEngraved ? 'prepaid_only' : (this.product.allowed_payment_methods || 'all')
                }
            );
        },
        buyNow(targetPayment = null) {
            const isEngraved = this.isEngravingActive;
            if (targetPayment === 'cod' && isEngraved) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Advance Payment Only',
                        text: 'Personalised & engraved creations are handcrafted exclusively for you and require advance payment via Bank Transfer / Raast or JazzCash / EasyPaisa.',
                        confirmButtonColor: '#24160F'
                    });
                } else {
                    alert('Personalised & engraved creations require advance payment via Bank Transfer or JazzCash/EasyPaisa.');
                }
                return;
            }

            $store.cart.addItem(
                this.product, 
                this.getVariantLabel(), 
                this.quantity, 
                false,
                {
                    price: this.currentProductPrice,
                    engraved_name: isEngraved ? this.engravedName.trim().toUpperCase() : null,
                    allowed_payment_methods: isEngraved ? 'prepaid_only' : (this.product.allowed_payment_methods || 'all')
                }
            );

            const url = targetPayment === 'cod' ? '{{ route('checkout') }}?payment=cod' : '{{ route('checkout') }}';
            window.location.href = url;
        },
        claimAddonOffer() {
            if (this.selectedAddons.length === 0) {
                window.ZunashAlert?.toast('Please select at least one add-on offer item.', 'info');
                return;
            }
            // Add main product
            this.addToCart();
            // Add each selected addon with 15% discount
            for (const addon of this.selectedAddons) {
                $store.cart.addItem(
                    {
                        id: addon.id,
                        name: addon.name + ' (15% Off Add-on)',
                        price: addon.price,
                        original_price: addon.original_price,
                        image: addon.image,
                        category: addon.category,
                        allowed_payment_methods: 'all'
                    },
                    'Special Add-on Offer',
                    1,
                    false
                );
            }
            window.ZunashAlert?.toast('Main creation and discounted add-ons added to bag!', 'success');
            $store.cart.isOpen = true;
        },
        addGiftSet() {
            @if(!empty($giftDeal))
                if (typeof window.addDealToCart === 'function') {
                    window.addDealToCart({{ json_encode($giftDeal) }});
                } else {
                    $store.cart.addItem(
                        {
                            id: 'deal-{{ $giftDeal->id }}',
                            name: '{{ addslashes($giftDeal->title) }} (Gift Set)',
                            price: {{ (float)$giftDeal->deal_price }},
                            original_price: {{ (float)($giftDeal->original_price ?: $giftDeal->deal_price) }},
                            image: '{{ $giftDeal->image }}',
                            category: 'Gift Set',
                            allowed_payment_methods: 'all'
                        },
                        'Gift Presentation Box Included',
                        1,
                        false
                    );
                    window.ZunashAlert?.toast('Luxury Gift Set added to shopping bag!', 'success');
                    $store.cart.isOpen = true;
                }
            @elseif(!empty($companionGiftSet))
                $store.cart.addItem(
                    {
                        id: 'gift-set-' + this.product.id,
                        name: '{{ addslashes($companionGiftSet['title']) }}',
                        price: {{ (float)$companionGiftSet['deal_price'] }},
                        original_price: {{ (float)$companionGiftSet['original_price'] }},
                        image: '{{ $companionGiftSet['image'] }}',
                        category: 'Gift Set',
                        allowed_payment_methods: 'all'
                    },
                    'Gift Presentation Box Included',
                    1,
                    false
                );
                window.ZunashAlert?.toast('Luxury Gift Set added to shopping bag!', 'success');
                $store.cart.isOpen = true;
            @endif
        }
    }" 
    x-init="
        const observer = new IntersectionObserver(([entry]) => {
            showStickyBar = !entry.isIntersecting;
        }, { threshold: 0.1 });
        const targetEl = document.getElementById('main-buy-actions');
        if (targetEl) observer.observe(targetEl);
    " 
    @keydown.escape.window="lightboxOpen = false; sizeGuideOpen = false"
    @keydown.arrow-right.window="if (lightboxOpen) nextImage()"
    @keydown.arrow-left.window="if (lightboxOpen) prevImage()"
    class="bg-[#F7F5F0] dark:bg-[#161210] text-stone-900 dark:text-[#FAF7F2] min-h-screen py-5 sm:py-8 lg:py-10 overflow-x-hidden transition-colors duration-200"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb Navigation -->
        <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-[11px] text-stone-500 dark:text-stone-400 mb-4 sm:mb-6 uppercase tracking-[0.14em]">
            <a href="{{ route('home') }}" class="hover:text-[#C5A16B] transition-colors">Home</a>
            <span class="text-stone-300 dark:text-white/20">/</span>
            <a href="{{ route('shop') }}" class="hover:text-[#C5A16B] transition-colors">Collections</a>
            <span class="text-stone-300 dark:text-white/20">/</span>
            <a href="{{ route('category', $product['category']) }}" class="hover:text-[#C5A16B] transition-colors">{{ $product['category_name'] }}</a>
            <span class="text-stone-300 dark:text-white/20">/</span>
            <span class="text-stone-900 dark:text-white font-semibold truncate">{{ $product['name'] }}</span>
        </nav>

        <!-- Modern Luxury Split Layout (7-Col Sticky Gallery / 5-Col Flagship Buy Column) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-start">
            
            <!-- Left 7 Cols: Sticky Editorial Gallery -->
            <div class="lg:col-span-7 space-y-4 lg:sticky lg:top-24 lg:self-start">
                
                <!-- Main Product Photo Viewport (Compact, Uncropped & Crisp) -->
                <div 
                    class="relative aspect-square w-full rounded-2xl overflow-hidden border border-stone-200/80 dark:border-[#C5A16B]/25 shadow-sm group select-none cursor-crosshair transition-all"
                    style="max-width: 460px; max-height: 440px; margin-left: auto; margin-right: auto; background: #F7F4EE;"
                    @mouseenter="isZoomed = true"
                    @mouseleave="isZoomed = false"
                    @mousemove="handleMouseMove($event)"
                    @touchstart.passive="handleTouchStart($event)"
                    @touchend.passive="handleTouchEnd($event)"
                    @click="lightboxOpen = true"
                >
                    <img 
                        :src="activeImage" 
                        alt="{{ $product['name'] }} - By Zunash Pakistan" 
                        class="w-full h-full object-contain object-center transition-transform duration-150 ease-out will-change-transform"
                        :style="isZoomed ? `transform-origin: ${zoomX}% ${zoomY}%; transform: scale(2.1);` : 'transform-origin: center center; transform: scale(1);'"
                    >

                    <!-- Minimalist Top-Left Hallmark -->
                    <div class="absolute top-4 left-4 z-10 pointer-events-none">
                        <span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-[0.2em] font-semibold bg-[#1A120D]/85 text-[#E5C287] border border-[#C5A16B]/30 backdrop-blur-md">
                            {{ !empty($product['badge']) ? $product['badge'] : '100% Full-Grain Leather' }}
                        </span>
                    </div>

                    <!-- Expand Lightbox Button -->
                    <button 
                        type="button"
                        @click.stop="lightboxOpen = true"
                        class="absolute top-4 right-4 z-10 p-2.5 rounded-full bg-white/90 dark:bg-[#1E1714]/90 backdrop-blur-md text-stone-800 dark:text-[#FAF7F2] border border-stone-200/80 dark:border-white/10 shadow-sm hover:border-[#C5A16B] hover:text-[#C5A16B] transition-all focus:outline-none cursor-pointer"
                        title="Fullscreen View"
                        aria-label="Open fullscreen view"
                    >
                        <i data-lucide="maximize-2" class="w-4 h-4"></i>
                    </button>

                    <!-- Subtle Zoom Indicator -->
                    <div class="absolute bottom-4 right-4 z-10 pointer-events-none hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/65 backdrop-blur-md border border-white/15 text-white text-[11px] tracking-wide">
                        <i data-lucide="zoom-in" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                        <span x-text="isZoomed ? 'Zoom Active (2.1x)' : 'Hover to Inspect Grain'"></span>
                    </div>

                    <!-- Slide Counter -->
                    <div class="absolute bottom-4 left-4 z-10 pointer-events-none px-3 py-1 rounded-full bg-white/90 dark:bg-[#1E1714]/90 backdrop-blur-md border border-stone-200/80 dark:border-white/10 text-stone-900 dark:text-stone-200 text-xs font-semibold tracking-wider">
                        <span x-text="(activeImageIndex + 1) + ' / ' + gallery.length"></span>
                    </div>
                </div>

                <!-- Mobile Pagination Dots -->
                @if(!empty($product['gallery']) && count($product['gallery']) > 1)
                    <div class="flex sm:hidden items-center justify-center gap-1.5 pt-1">
                        @foreach($product['gallery'] as $idx => $img)
                            <button 
                                type="button" 
                                @click="setActiveImage('{{ $img }}', {{ $idx }})"
                                class="h-1.5 rounded-full transition-all duration-300"
                                :class="activeImageIndex === {{ $idx }} ? 'w-6 bg-[#C5A16B]' : 'w-1.5 bg-stone-300 dark:bg-white/20'"
                                aria-label="Image {{ $idx + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif

                <!-- Minimalist Thumbnails Strip (Aligned with Main Photo, No Scrollbar) -->
                @if(!empty($product['gallery']) && count($product['gallery']) > 1)
                    <div class="flex items-center gap-2.5 overflow-x-auto pb-1 pt-1" style="max-width: 500px; margin-left: auto; margin-right: auto; scrollbar-width: none; -ms-overflow-style: none;">
                        @foreach($product['gallery'] as $idx => $img)
                            <button 
                                type="button" 
                                @click="setActiveImage('{{ $img }}', {{ $idx }})" 
                                class="relative w-16 h-16 rounded-xl overflow-hidden border-2 flex-shrink-0 transition-all duration-200 focus:outline-none group/thumb bg-white dark:bg-[#1E1714] cursor-pointer"
                                :class="activeImage === '{{ $img }}' ? 'border-[#C5A16B] shadow-md ring-2 ring-[#C5A16B]/25' : 'border-stone-200 dark:border-white/10 opacity-70 hover:opacity-100'"
                            >
                                <img src="{{ $img }}" alt="{{ $product['name'] }} {{ $idx + 1 }}" class="w-full h-full object-cover group-hover/thumb:scale-105 transition-transform duration-300">
                            </button>
                        @endforeach
                    </div>
                @endif

                <!-- Product Video Player (If Uploaded or Linked) -->
                @php
                    $prodVideoUrl = $product['video_url'] ?? \App\Models\Product::where('slug', $product['slug'] ?? '')->value('video_url');
                @endphp
                @if(!empty($prodVideoUrl))
                    <div class="rounded-2xl overflow-hidden border border-stone-200 dark:border-white/10 bg-black shadow-sm" style="max-width: 500px; margin-left: auto; margin-right: auto;">
                        @if(str_contains($prodVideoUrl, 'youtube.com') || str_contains($prodVideoUrl, 'youtu.be'))
                            @php
                                preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $prodVideoUrl, $ytMatch);
                                $ytId = $ytMatch[1] ?? null;
                            @endphp
                            @if($ytId)
                                <iframe src="https://www.youtube.com/embed/{{ $ytId }}" class="w-full" style="aspect-ratio: 16/9;" allowfullscreen loading="lazy"></iframe>
                            @endif
                        @else
                            <video src="{{ str_starts_with($prodVideoUrl, 'http') ? $prodVideoUrl : asset(ltrim($prodVideoUrl, '/')) }}" controls playsinline preload="metadata" class="w-full max-h-[340px] object-contain bg-black"></video>
                        @endif
                    </div>
                @endif

                <!-- Doorstep Inspection & Authenticity Guarantee (Under Gallery on Desktop) -->
                <div class="hidden lg:grid grid-cols-3 gap-3 pt-2">
                    <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E1714] border border-stone-200/80 dark:border-white/10 flex items-start gap-2.5">
                        <i data-lucide="truck" class="w-4 h-4 text-[#C5A16B] shrink-0 mt-0.5"></i>
                        <div class="text-xs">
                            <span class="font-semibold text-stone-900 dark:text-white block">24–48h Dispatch</span>
                            <span class="text-[11px] text-stone-500 dark:text-stone-400">Across Pakistan</span>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E1714] border border-stone-200/80 dark:border-white/10 flex items-start gap-2.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#C5A16B] shrink-0 mt-0.5"></i>
                        <div class="text-xs">
                            <span class="font-semibold text-stone-900 dark:text-white block">Open Parcel Check</span>
                            <span class="text-[11px] text-stone-500 dark:text-stone-400">Inspect Before Paying</span>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E1714] border border-stone-200/80 dark:border-white/10 flex items-start gap-2.5">
                        <i data-lucide="rotate-ccw" class="w-4 h-4 text-[#C5A16B] shrink-0 mt-0.5"></i>
                        <div class="text-xs">
                            <span class="font-semibold text-stone-900 dark:text-white block">7-Day Exchange</span>
                            <span class="text-[11px] text-stone-500 dark:text-stone-400">Hassle-Free Policy</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 5 Cols: Clean Modern Flagship Buy Column -->
            <div class="lg:col-span-5 space-y-5">
                
                <!-- Category Eyebrow + SKU -->
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] uppercase tracking-[0.22em] text-[#947137] dark:text-[#E5C287] font-semibold">
                            {{ $product['category_name'] }}
                        </span>
                        <span class="text-[11px] text-stone-400 dark:text-stone-500 uppercase tracking-wider">
                            {{ $product['sku'] ?? ('BZ-' . str_pad($product['id'], 4, '0', STR_PAD_LEFT)) }}
                        </span>
                    </div>

                    <!-- Product Title -->
                    <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-stone-900 dark:text-white leading-snug tracking-tight">
                        {{ $product['name'] }}
                    </h1>

                    <!-- Rating + Stock Status Inline -->
                    @php
                        $ratingVal = $product['rating'] ?? 5.0;
                        $reviewsCount = $product['reviews_count'] ?? 0;
                        $payRule = $product['allowed_payment_methods'] ?? 'all';
                    @endphp
                    <div class="flex flex-wrap items-center gap-3 pt-1 text-xs">
                        @if($reviewsCount > 0)
                            <div class="flex items-center gap-1 text-[#C5A16B]">
                                @for($i = 0; $i < 5; $i++)
                                    <i data-lucide="star" class="w-3.5 h-3.5 {{ $i < round($ratingVal) ? 'fill-[#C5A16B] text-[#C5A16B]' : 'text-stone-300 dark:text-stone-600' }}"></i>
                                @endfor
                                <span class="font-semibold text-stone-900 dark:text-stone-200 ml-1">{{ number_format($ratingVal, 1) }}</span>
                            </div>
                            <a href="{{ route('reviews') }}" class="text-stone-500 dark:text-stone-400 hover:text-[#C5A16B] underline underline-offset-2 transition-colors">
                                {{ $reviewsCount }} {{ Str::plural('Review', $reviewsCount) }}
                            </a>
                            <span class="text-stone-300 dark:text-white/20">|</span>
                        @endif
                        @if($isOutOfStock)
                            <span class="inline-flex items-center gap-1.5 font-medium text-rose-700 dark:text-rose-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                Out of Stock
                            </span>
                        @elseif($isOnDemand)
                            <span class="inline-flex items-center gap-1.5 font-medium text-amber-800 dark:text-amber-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Made to Order ({{ $product['lead_time'] ?? '7–10 Days' }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 font-medium text-emerald-700 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                In Stock — Ships in 24h across Pakistan
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Modern Borderless Editorial Price Block -->
                <div class="py-4 border-y border-stone-200 dark:border-white/10 space-y-1.5">
                    <div class="flex items-baseline flex-wrap gap-3">
                        <span class="font-serif text-3xl sm:text-[32px] font-semibold text-stone-950 dark:text-white tracking-tight" x-text="'PKR ' + currentProductPrice.toLocaleString()">
                            PKR {{ number_format($product['price']) }}
                        </span>
                        @if(!empty($product['original_price']) && $product['original_price'] > $product['price'])
                            <span class="text-base text-stone-400 line-through">
                                PKR {{ number_format($product['original_price']) }}
                            </span>
                            @php
                                $savings = $product['original_price'] - $product['price'];
                                $pct = round(($savings / $product['original_price']) * 100);
                            @endphp
                            <span class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold uppercase tracking-wider" style="background: #24160F; color: #E5C287;">
                                Save {{ $pct }}%
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-stone-500 dark:text-stone-400">
                        @if($payRule === 'prepaid_only')
                            Advance Payment Only • Bank Transfer / Raast / JazzCash / EasyPaisa
                        @elseif($payRule === 'cod_only')
                            Cash on Delivery Only • Open Parcel Inspection Available
                        @else
                            Nationwide Cash on Delivery • Open Parcel Inspection Available
                        @endif
                    </p>
                </div>

                <!-- Short Narrative Summary -->
                <div class="text-sm text-stone-600 dark:text-stone-300 leading-relaxed font-normal max-w-none">
                    {!! $product['short_description'] !!}
                </div>

                <!-- VARIATION 1: Belt Size Selector -->
                @if($isBelt)
                    <div class="pt-2 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs uppercase tracking-[0.14em] font-semibold text-stone-900 dark:text-white">
                                Belt Size: <span class="text-[#947137] dark:text-[#E5C287]" x-text="selectedSize + '″'"></span>
                            </label>
                            <button 
                                type="button" 
                                @click="sizeGuideOpen = true"
                                class="inline-flex items-center gap-1 text-xs text-[#947137] dark:text-[#E5C287] hover:underline font-medium cursor-pointer"
                            >
                                <i data-lucide="ruler" class="w-3.5 h-3.5"></i>
                                <span>Size Guide</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                            @foreach($beltSizes as $sz)
                                <button 
                                    type="button" 
                                    @click="selectedSize = '{{ $sz }}'"
                                    class="py-2.5 px-2 rounded-xl border text-xs font-semibold transition-all duration-200 focus:outline-none flex flex-col items-center justify-center gap-0.5 cursor-pointer"
                                    :class="selectedSize === '{{ $sz }}' 
                                        ? 'bg-[#24160F] text-white border-[#C5A16B] shadow-sm' 
                                        : 'bg-white dark:bg-[#1E1714] text-stone-900 dark:text-[#FAF7F2] border-stone-200 dark:border-white/10 hover:border-[#C5A16B]'"
                                >
                                    <span>{{ $sz }}″</span>
                                    <span class="text-[9.5px] opacity-70">W {{ (int)$sz - 2 }}″</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- VARIATION 2: Leather Shade Swatches -->
                @if(!empty($product['colors']))
                    <div class="pt-2 space-y-2.5">
                        <label class="block text-xs uppercase tracking-[0.14em] font-semibold text-stone-900 dark:text-white">
                            Leather Shade: <span class="text-[#947137] dark:text-[#E5C287] font-medium" x-text="selectedColor"></span>
                        </label>
                        <div class="flex items-center gap-3">
                            @foreach($product['colors'] as $c)
                                <button 
                                    type="button" 
                                    @click="selectColor('{{ addslashes($c['name']) }}', '{{ !empty($c['image']) ? asset(ltrim($c['image'], '/')) : '' }}')"
                                    class="group/swatch relative p-1 rounded-full border-2 transition-all duration-200 focus:outline-none flex items-center justify-center cursor-pointer"
                                    :class="selectedColor === '{{ $c['name'] }}' ? 'border-[#C5A16B] shadow-sm scale-110' : 'border-transparent hover:border-stone-300 dark:hover:border-white/20'"
                                    title="{{ $c['name'] }}"
                                >
                                    <span 
                                        class="block w-8 h-8 rounded-full border border-black/20 shadow-inner relative flex items-center justify-center" 
                                        style="background-color: {{ $c['hex'] }};"
                                    >
                                        <template x-if="selectedColor === '{{ $c['name'] }}'">
                                            <i data-lucide="check" class="w-3.5 h-3.5 text-white drop-shadow-md"></i>
                                        </template>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- VARIATION 3: Bespoke Monogramming & Name Engraving -->
                @if(!empty($product['has_engraving']))
                    <div class="pt-4 border-t border-stone-200 dark:border-white/10">
                        <label class="text-xs uppercase tracking-[0.14em] font-semibold text-stone-900 dark:text-white flex items-center gap-2 mb-2.5">
                            <i data-lucide="pen-tool" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                            <span>Bespoke Monogramming / Name Engraving</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <button 
                                type="button" 
                                @click="customizationType = 'normal'"
                                class="py-3 px-4 rounded-xl border text-xs font-semibold tracking-wide transition-all duration-200 flex items-center justify-center gap-2 text-center cursor-pointer"
                                :class="customizationType === 'normal' 
                                    ? 'bg-[#24160F] text-white border-[#C5A16B] shadow-sm ring-1 ring-[#C5A16B]/40' 
                                    : 'bg-white dark:bg-[#1E1714] text-stone-800 dark:text-white border-stone-200 dark:border-white/15 hover:border-[#C5A16B]'"
                            >
                                <i data-lucide="check-circle" class="w-3.5 h-3.5" :class="customizationType === 'normal' ? 'text-[#E5C287]' : 'text-stone-400'"></i>
                                <span>Classic Finish</span>
                            </button>
                            <button 
                                type="button" 
                                @click="customizationType = 'engraving'"
                                class="py-3 px-4 rounded-xl border text-xs font-semibold tracking-wide transition-all duration-200 flex items-center justify-center gap-2 text-center cursor-pointer"
                                :class="customizationType === 'engraving' 
                                    ? 'bg-[#24160F] text-white border-[#C5A16B] shadow-sm ring-1 ring-[#C5A16B]/40' 
                                    : 'bg-white dark:bg-[#1E1714] text-stone-800 dark:text-white border-stone-200 dark:border-white/15 hover:border-[#C5A16B]'"
                            >
                                <i data-lucide="pen-tool" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                                <span>Name Engraving {{ (float)($product['engraving_price'] ?? 0) > 0 ? '(+PKR ' . number_format((float)$product['engraving_price']) . ')' : '(Complimentary)' }}</span>
                            </button>
                        </div>

                        <!-- Live Engraving Input & Leather Plate Deboss Preview -->
                        <div x-show="customizationType === 'engraving'" x-cloak x-transition class="mt-3 p-4 rounded-2xl bg-gradient-to-b from-[#1C1410] to-[#120B08] text-white border border-[#C5A16B]/50 shadow-xl space-y-3.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#E5C287] flex items-center gap-1.5">
                                    <i data-lucide="award" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                                    <span>Hot-Foil / Blind Debossing</span>
                                </span>
                                <span class="text-xs font-serif font-bold text-white">
                                    <template x-if="engravingPrice > 0">
                                        <span>+ PKR <span x-text="engravingPrice.toLocaleString()"></span></span>
                                    </template>
                                    <template x-if="engravingPrice == 0">
                                        <span class="text-emerald-400 font-semibold uppercase text-[10px] tracking-wider">Complimentary</span>
                                    </template>
                                </span>
                            </div>

                            <!-- Foil Type Selection -->
                            <div>
                                <label class="block text-[10px] font-mono uppercase tracking-wider text-stone-300 mb-1.5 font-bold">Select Foil Finish:</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <button 
                                        type="button" 
                                        @click="selectedFoil = 'gold'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] font-bold border transition-all flex items-center justify-center gap-1 cursor-pointer"
                                        :class="selectedFoil === 'gold' 
                                            ? 'bg-amber-950/80 border-[#E5C287] text-[#F3E5AB] ring-1 ring-[#E5C287]' 
                                            : 'bg-black/40 border-white/10 text-stone-400 hover:text-white'"
                                    >
                                        <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-r from-amber-400 to-yellow-200"></span>
                                        <span>Gold Foil</span>
                                    </button>
                                    <button 
                                        type="button" 
                                        @click="selectedFoil = 'silver'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] font-bold border transition-all flex items-center justify-center gap-1 cursor-pointer"
                                        :class="selectedFoil === 'silver' 
                                            ? 'bg-stone-900 border-stone-300 text-white ring-1 ring-stone-300' 
                                            : 'bg-black/40 border-white/10 text-stone-400 hover:text-white'"
                                    >
                                        <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-r from-slate-200 to-gray-400"></span>
                                        <span>Silver Foil</span>
                                    </button>
                                    <button 
                                        type="button" 
                                        @click="selectedFoil = 'blind'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] font-bold border transition-all flex items-center justify-center gap-1 cursor-pointer"
                                        :class="selectedFoil === 'blind' 
                                            ? 'bg-[#2A1B12] border-amber-800 text-stone-200 ring-1 ring-amber-800' 
                                            : 'bg-black/40 border-white/10 text-stone-400 hover:text-white'"
                                    >
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#3B2618] border border-stone-600"></span>
                                        <span>Blind Deboss</span>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] text-stone-300 mb-1 font-mono">Enter Name or Initials (Max 15 Characters):</label>
                                <input 
                                    type="text" 
                                    maxlength="15" 
                                    x-model="engravedName" 
                                    placeholder="e.g. ZUNASH / M. ALI"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-black/60 border border-[#C5A16B]/50 text-white placeholder-stone-500 text-sm tracking-[0.2em] font-serif font-bold uppercase focus:outline-none focus:ring-2 focus:ring-[#C5A16B]"
                                >
                            </div>

                            <!-- Live Debossed Leather Plate Preview -->
                            <div class="p-4 rounded-xl bg-gradient-to-br from-[#24160F] to-[#0D0805] border border-[#C5A16B]/40 flex flex-col items-center justify-center shadow-inner relative overflow-hidden">
                                <span class="text-[9px] uppercase tracking-widest text-[#C5A16B]/80 mb-1 font-mono">Live Deboss Preview on Full-Grain Hide</span>
                                <div class="font-serif text-xl tracking-[0.25em] font-bold uppercase py-1.5 select-none transition-all duration-300"
                                    :class="{
                                        'text-transparent bg-clip-text bg-gradient-to-r from-[#FBE587] via-[#DDB05B] to-[#FDF0A6] drop-shadow-[0_2px_4px_rgba(0,0,0,0.9)]': selectedFoil === 'gold',
                                        'text-transparent bg-clip-text bg-gradient-to-r from-[#FFFFFF] via-[#CBD5E1] to-[#E2E8F0] drop-shadow-[0_2px_4px_rgba(0,0,0,0.9)]': selectedFoil === 'silver',
                                        'text-[#5C4030] drop-shadow-[0_-1px_1px_rgba(0,0,0,0.9)]': selectedFoil === 'blind'
                                    }">
                                    <span x-text="engravedName.trim() ? engravedName.trim().toUpperCase() : 'YOUR NAME'"></span>
                                </div>
                            </div>

                            <!-- Advance Payment Notice for Pakistani Shoppers -->
                            <p class="text-[10.5px] text-amber-200/90 leading-relaxed font-sans bg-black/40 p-2.5 rounded-lg border border-amber-500/20">
                                <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1 text-[#C5A16B]"></i>
                                <span x-text="engravingNote"></span>
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Prepaid Faster Dispatch Banner (Only when COD is also allowed) -->
                @if(($product['allowed_payment_methods'] ?? 'all') !== 'prepaid_only')
                    <div class="p-3.5 rounded-2xl bg-[#FFF9F2] dark:bg-[#201815] border border-amber-300/70 dark:border-amber-700/40 flex items-center gap-3 shadow-2xs">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center shrink-0 text-amber-800">
                            <i data-lucide="zap" class="w-4 h-4"></i>
                        </div>
                        <div class="text-xs leading-snug">
                            <span class="font-bold text-espresso-950 dark:text-white block">Prepaid = faster dispatch</span>
                            <span class="text-espresso-800 dark:text-ivory-300">
                                Pay via Bank Transfer / Raast and save 10% with code <span class="inline-block px-1.5 py-0.5 rounded bg-rose-700 text-white font-bold text-[11px] tracking-wider">BT10</span> at checkout.
                            </span>
                        </div>
                    </div>
                @endif

                <!-- Quantity & High-Converting CTAs -->
                <div class="space-y-3 pt-3 border-t border-stone-200 dark:border-white/10">
                    @if($isOutOfStock)
                        <button 
                            type="button" 
                            disabled 
                            class="w-full h-12 px-5 bg-stone-200 dark:bg-white/10 text-stone-500 dark:text-stone-400 text-xs uppercase tracking-widest font-semibold rounded-xl cursor-not-allowed flex items-center justify-center gap-2 border border-stone-300 dark:border-white/10 select-none"
                        >
                            <i data-lucide="slash" class="w-4 h-4"></i>
                            <span>Temporarily Sold Out</span>
                        </button>
                        <a 
                            href="{{ route('contact', ['subject' => 'Restock Inquiry: ' . $product['name']]) }}" 
                            class="w-full h-12 px-6 bg-[#24160F] hover:bg-black text-white text-xs uppercase tracking-widest font-bold rounded-xl shadow-md transition-all active:scale-[0.98] flex items-center justify-center gap-2.5 border border-[#C5A16B]/40"
                        >
                            <i data-lucide="bell" class="w-4 h-4 text-[#C5A16B]"></i>
                            <span>Notify Me When Back in Stock</span>
                        </a>
                    @else
                        <!-- Compact Aligned Luxury Buy Controls -->
                        <div id="main-buy-actions" class="space-y-2.5 pt-1">
                            <!-- Row 1: Quantity Stepper + ADD TO BAG + Wishlist (All Inline) -->
                            <div class="flex items-center gap-2">
                                <div class="flex items-center border border-stone-300 dark:border-white/15 rounded-xl overflow-hidden bg-white dark:bg-[#1E1714] h-12 w-24 sm:w-28 shrink-0">
                                    <button 
                                        type="button" 
                                        @click="if(quantity > 1) quantity--" 
                                        class="w-9 h-full flex items-center justify-center text-stone-900 dark:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition-colors focus:outline-none cursor-pointer"
                                        aria-label="Decrease quantity"
                                    >
                                        <i data-lucide="minus" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <span class="flex-1 text-center font-semibold text-sm text-stone-900 dark:text-white" x-text="quantity"></span>
                                    <button 
                                        type="button" 
                                        @click="quantity++" 
                                        class="w-9 h-full flex items-center justify-center text-stone-900 dark:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition-colors focus:outline-none cursor-pointer"
                                        aria-label="Increase quantity"
                                    >
                                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>

                                <button 
                                    type="button" 
                                    @click="addToCart()" 
                                    class="flex-1 h-12 px-5 text-white text-xs font-bold rounded-xl transition-all active:scale-[0.98] flex items-center justify-center gap-2 shadow-md group cursor-pointer"
                                    style="background: #1C1410; color: #FFFFFF; border: 1px solid rgba(197, 161, 107, 0.45);"
                                >
                                    <i data-lucide="shopping-bag" class="w-4 h-4 text-[#E5C287]"></i>
                                    <span>Add to Bag</span>
                                </button>
                                
                                <button 
                                    type="button" 
                                    @click="$store.wishlist.toggle(product)" 
                                    class="w-12 h-12 rounded-xl border border-stone-300 dark:border-white/15 bg-white dark:bg-[#1E1714] flex items-center justify-center text-stone-900 dark:text-white hover:border-[#C5A16B] transition-all focus:outline-none shrink-0 cursor-pointer"
                                    :class="$store.wishlist.has(product.id) ? 'border-[#C5A16B] bg-stone-100 dark:bg-white/10' : ''"
                                    aria-label="Save to wishlist"
                                    title="Save to wishlist"
                                >
                                    <i 
                                        data-lucide="heart" 
                                        class="w-4.5 h-4.5 transition-all" 
                                        :class="$store.wishlist.has(product.id) ? 'fill-[#C5A16B] text-[#C5A16B] scale-110' : 'text-stone-700 dark:text-stone-300 hover:text-[#C5A16B]'"
                                    ></i>
                                </button>
                            </div>

                            <!-- Row 2: Direct Order + WhatsApp Concierge Side-by-Side -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <button 
                                    type="button" 
                                    @click="buyNow('{{ ($product['allowed_payment_methods'] ?? 'all') === 'prepaid_only' ? 'bank' : 'cod' }}')" 
                                    class="h-11 px-4 hover:brightness-105 text-xs font-bold rounded-xl transition-all active:scale-[0.98] flex items-center justify-center gap-2 shadow-sm cursor-pointer"
                                    style="background: linear-gradient(90deg, #D4AF37 0%, #E5C287 50%, #C8A24A 100%); color: #180205;"
                                >
                                    <span>{{ ($product['allowed_payment_methods'] ?? 'all') === 'prepaid_only' ? 'Order Now' : 'Order with COD' }}</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#180205]"></i>
                                </button>

                                <a 
                                    href="https://wa.me/923214700545?text={{ urlencode('Hello By Zunash Concierge! I want to order ' . $product['name'] . ' (PKR ' . number_format($product['price']) . '). Link: ' . url()->current() . ' — My delivery city is: ') }}" 
                                    target="_blank"
                                    rel="noopener"
                                    class="h-11 px-4 bg-white dark:bg-[#1E1714] hover:bg-stone-50 dark:hover:bg-white/5 text-stone-800 dark:text-stone-200 text-xs font-medium rounded-xl border border-stone-200 dark:border-white/10 transition-all flex items-center justify-center gap-2 active:scale-[0.98]"
                                >
                                    <svg class="w-4 h-4 fill-[#25D366] shrink-0" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                    <span>WhatsApp Concierge</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Compact Inline Pakistani Payment & SSL Bar (Only Allowed Methods) -->
                <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-stone-200/80 dark:border-white/10 text-[11px] text-stone-500 dark:text-stone-400">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if(($product['allowed_payment_methods'] ?? 'all') !== 'prepaid_only')
                            <span class="px-2.5 py-1 rounded-md bg-white dark:bg-white/10 border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-200 font-medium">Cash on Delivery</span>
                        @endif
                        @if(($product['allowed_payment_methods'] ?? 'all') !== 'cod_only')
                            <span class="px-2.5 py-1 rounded-md bg-white dark:bg-white/10 border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-200 font-medium">Bank / Raast</span>
                            <span class="px-2.5 py-1 rounded-md bg-white dark:bg-white/10 border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-200 font-medium">JazzCash / EasyPaisa</span>
                        @endif
                    </div>
                    <span class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-400 font-medium">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        <span>SSL</span>
                    </span>
                </div>

                <!-- GIFT SET / BUNDLE UPGRADE -->
                @if(!empty($companionGiftSet))
                    <div class="p-4 rounded-2xl bg-white dark:bg-[#1E1714] border border-[#C5A16B]/30 shadow-xs space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-stone-100 dark:bg-black/30 shrink-0 border border-stone-200 dark:border-white/10 shadow-inner">
                                <img src="{{ asset($companionGiftSet['image']) }}" alt="{{ $companionGiftSet['title'] }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-[11px] text-[#C5A16B] font-mono uppercase tracking-wider block">Buying it as a gift?</span>
                                <h4 class="font-serif text-base font-bold text-stone-900 dark:text-white leading-snug">
                                    {{ $companionGiftSet['title'] }}
                                </h4>
                            </div>
                        </div>

                        <div class="space-y-1.5 pt-2 border-t border-stone-200 dark:border-white/10 text-xs">
                            <div class="flex items-center justify-between text-stone-600 dark:text-stone-400">
                                <span>{{ $companionGiftSet['subtitle'] ?: 'Separately' }}</span>
                                <span class="line-through text-stone-400 font-mono">
                                    PKR {{ number_format($companionGiftSet['original_price']) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between font-bold text-stone-900 dark:text-white">
                                <span>Together, gift-boxed</span>
                                <span class="font-mono text-sm text-[#8A1A28] dark:text-[#E5C158]">PKR {{ number_format($companionGiftSet['deal_price']) }}</span>
                            </div>
                        </div>

                        <button 
                            type="button" 
                            @click="addGiftSet()"
                            class="w-full py-3 px-4 bg-[#24160F] hover:bg-black text-white text-xs uppercase tracking-wider font-bold rounded-xl transition-all active:scale-[0.98] shadow-md flex items-center justify-center text-center border border-[#C5A16B]/40 cursor-pointer"
                        >
                            <span>ADD GIFT SET &amp; SAVE PKR {{ number_format($companionGiftSet['savings']) }}</span>
                        </button>
                    </div>
                @endif

            </div>

        </div>

        <!-- FULL-WIDTH PAIR WITH / BUNDLE SAVINGS SECTION -->
        @if($addonsData->count() > 0)
            <div class="mt-10 p-5 sm:p-6 rounded-2xl bg-white dark:bg-[#1E1714] border border-stone-200 dark:border-white/10 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <h4 class="font-serif text-lg font-medium text-stone-900 dark:text-white">
                            Pair With &bull; {{ (int)($product['addon_discount_percent'] ?? 15) }}% Bundle Savings
                        </h4>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider bg-[#C5A16B]/20 text-[#8A1A28] dark:text-[#E5C158]">
                            Limited Offer
                        </span>
                    </div>

                    <button 
                        type="button" 
                        @click="claimAddonOffer()"
                        :disabled="selectedAddons.length === 0"
                        class="px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider font-semibold transition-all inline-flex items-center justify-center gap-2 shrink-0"
                        :class="selectedAddons.length > 0 
                            ? 'bg-[#24160F] hover:bg-black text-white cursor-pointer shadow-sm' 
                            : 'bg-stone-100 dark:bg-white/10 text-stone-400 cursor-not-allowed'"
                    >
                        <span x-text="selectedAddons.length > 0 ? 'Add Selected Items' : 'Select an item to add'"></span>
                        <template x-if="selectedAddons.length > 0">
                            <span>&middot; PKR <span x-text="addonsTotalPrice.toLocaleString()"></span></span>
                        </template>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    <template x-for="(addon, index) in addons" :key="addon.id">
                        <label class="flex items-center gap-3.5 p-3 rounded-xl border transition-all cursor-pointer select-none"
                               :class="addon.selected ? 'border-[#C5A16B] bg-[#FAF6F0] dark:bg-white/5 shadow-xs' : 'border-stone-200 dark:border-white/10 hover:border-[#C5A16B]/50 bg-white dark:bg-transparent'">
                            <input 
                                type="checkbox" 
                                x-model="addon.selected"
                                class="w-4 h-4 rounded text-[#24160F] focus:ring-[#C5A16B] border-stone-300 accent-[#24160F] cursor-pointer shrink-0"
                            >
                            <div class="w-14 h-14 rounded-lg bg-stone-100 dark:bg-white/5 overflow-hidden shrink-0 border border-stone-200 dark:border-white/10">
                                <img :src="addon.image" :alt="addon.name" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-stone-900 dark:text-white truncate" x-text="addon.name"></p>
                                <div class="flex items-baseline gap-2 mt-0.5">
                                    <span class="text-sm font-semibold text-[#8A1A28] dark:text-[#E5C158]">
                                        PKR <span x-text="addon.price.toLocaleString()"></span>
                                    </span>
                                    <span class="text-xs text-stone-400 line-through">
                                        PKR <span x-text="addon.original_price.toLocaleString()"></span>
                                    </span>
                                </div>
                            </div>
                        </label>
                    </template>
                </div>
            </div>
        @endif

        <!-- Specifications, Narrative & Care Tabs -->
        <div class="mt-14 pt-10 border-t border-ivory-200">
            
            <!-- Modern Tab Bar (Dark, Bold & High-Contrast) -->
            <div class="flex items-center gap-2 sm:gap-4 border-b-2 border-[#E2D9CC] dark:border-white/10 overflow-x-auto pb-px scrollbar-none">
                <button 
                    type="button" 
                    @click="activeTab = 'specifications'; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                    class="font-serif text-xs sm:text-sm pb-3.5 px-3.5 font-semibold transition-all relative whitespace-nowrap focus:outline-none cursor-pointer inline-flex items-center gap-2"
                    :class="activeTab === 'specifications' ? 'text-[#120B08] dark:text-white border-b-2 border-gold-600 font-bold -mb-[2px]' : 'text-[#574D46] dark:text-[#E8DCCF] hover:text-[#8C6B38] dark:hover:text-gold border-b-2 border-transparent'"
                >
                    <i data-lucide="award" class="w-4 h-4 text-gold-600"></i>
                    <span>Craftsmanship &amp; Specs</span>
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'description'; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                    class="font-serif text-xs sm:text-sm pb-3.5 px-3.5 font-semibold transition-all relative whitespace-nowrap focus:outline-none cursor-pointer inline-flex items-center gap-2"
                    :class="activeTab === 'description' ? 'text-[#120B08] dark:text-white border-b-2 border-gold-600 font-bold -mb-[2px]' : 'text-[#574D46] dark:text-[#E8DCCF] hover:text-[#8C6B38] dark:hover:text-gold border-b-2 border-transparent'"
                >
                    <i data-lucide="file-text" class="w-4 h-4 text-gold-600"></i>
                    <span>The Atelier Story</span>
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'care'; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                    class="font-serif text-xs sm:text-sm pb-3.5 px-3.5 font-semibold transition-all relative whitespace-nowrap focus:outline-none cursor-pointer inline-flex items-center gap-2"
                    :class="activeTab === 'care' ? 'text-[#120B08] dark:text-white border-b-2 border-gold-600 font-bold -mb-[2px]' : 'text-[#574D46] dark:text-[#E8DCCF] hover:text-[#8C6B38] dark:hover:text-gold border-b-2 border-transparent'"
                >
                    <i data-lucide="sparkles" class="w-4 h-4 text-gold-600"></i>
                    <span>Leather Care Guide</span>
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'shipping'; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                    class="font-serif text-xs sm:text-sm pb-3.5 px-3.5 font-semibold transition-all relative whitespace-nowrap focus:outline-none cursor-pointer inline-flex items-center gap-2"
                    :class="activeTab === 'shipping' ? 'text-[#120B08] dark:text-white border-b-2 border-gold-600 font-bold -mb-[2px]' : 'text-[#574D46] dark:text-[#E8DCCF] hover:text-[#8C6B38] dark:hover:text-gold border-b-2 border-transparent'"
                >
                    <i data-lucide="truck" class="w-4 h-4 text-gold-600"></i>
                    <span>Delivery &amp; Returns</span>
                </button>
            </div>

            <!-- Tab Content Viewport -->
            <div class="py-8">
                <div class="bg-white dark:bg-[#1A1411] rounded-2xl border border-[#EAE2D6] dark:border-white/10 p-6 sm:p-8 shadow-2xs">
                
                <!-- Tab 1: Specifications & Features -->
                <div x-show="activeTab === 'specifications'" class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                    <div class="bg-ivory-50/60 p-6 rounded-2xl border border-ivory-300">
                        <h3 class="font-serif text-base font-bold text-espresso-950 mb-4 flex items-center gap-2">
                            <i data-lucide="award" class="w-4 h-4 text-gold-600"></i>
                            <span>Artisanal Highlights</span>
                        </h3>
                        <ul class="space-y-3 text-xs text-espresso-800 leading-relaxed">
                            @foreach($product['features'] as $feature)
                                <li class="flex items-start gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-gold-600 flex-shrink-0 mt-0.5"></i>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-ivory-50/60 dark:bg-[#1A1412] p-6 rounded-2xl border border-ivory-300 dark:border-white/10">
                        <h3 class="font-serif text-base font-bold text-espresso-950 dark:text-white mb-4 flex items-center gap-2">
                            <i data-lucide="layers" class="w-4 h-4 text-gold-600"></i>
                            <span>Technical Specifications</span>
                        </h3>
                        @if(!empty($product['specifications']) && count($product['specifications']) > 0)
                            <dl class="divide-y divide-ivory-200 dark:divide-white/10 text-xs">
                                @foreach($product['specifications'] as $key => $val)
                                    @if(!empty($val))
                                        <div class="py-2.5 flex justify-between gap-4">
                                            <dt class="text-muted font-medium uppercase tracking-wider">{{ $key }}</dt>
                                            <dd class="text-espresso-900 dark:text-ivory font-semibold text-right">{{ $val }}</dd>
                                        </div>
                                    @endif
                                @endforeach
                            </dl>
                        @else
                            <p class="text-xs text-muted italic">Specifications will be updated soon for this creation.</p>
                        @endif
                    </div>
                </div>

                <!-- Tab 2: Atelier Story (Clean, Centered & Easy Wording for Pakistani Shoppers) -->
                <div x-show="activeTab === 'description'" x-cloak class="w-full max-w-5xl mx-auto text-sm text-espresso-800 dark:text-ivory-200 font-light leading-relaxed space-y-6">
                    @if(!empty($product['description']))
                        <div class="text-sm sm:text-base text-espresso-950 dark:text-white font-sans font-normal leading-relaxed prose dark:prose-invert max-w-none">
                            {!! $product['description'] !!}
                        </div>
                    @else
                        <div class="space-y-3.5 bg-white dark:bg-[#1A1412] p-6 sm:p-8 rounded-3xl border border-[#E8DFD5] dark:border-[#2E241F] shadow-xs">
                            <h3 class="text-lg sm:text-xl text-espresso-950 dark:text-white font-serif font-bold">
                                Handcrafted with 100% Pure Genuine Cowhide Leather
                            </h3>
                            <p class="text-muted dark:text-[#A89F95] text-xs sm:text-sm leading-relaxed">
                                Every By Zunash creation is individually cut, stitched, and finished by experienced leather craftsmen in Pakistan. We use only authentic full-grain leather — never synthetic rexine, bonded plastics, or artificial coatings. With everyday use, the natural leather softens and develops a rich natural shine that lasts for years.
                            </p>
                        </div>
                    @endif

                    <!-- Genuine Leather Guarantee Card (Easy Wording) -->
                    <div class="p-5 sm:p-6 rounded-3xl bg-ivory-100/90 dark:bg-[#201815] border border-gold/40 flex items-start gap-4 text-xs sm:text-sm text-espresso-950 dark:text-white shadow-2xs">
                        <div class="w-11 h-11 rounded-2xl bg-gold/15 text-gold-700 dark:text-gold flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-6 h-6"></i>
                        </div>
                        <div class="space-y-1.5 min-w-0">
                            <span class="font-serif font-bold text-sm sm:text-base text-espresso-950 dark:text-white block">100% Asli Leather Guarantee</span>
                            <p class="text-xs text-muted dark:text-[#A89F95] leading-relaxed">
                                Natural leather textures and subtle grain variations are the authentic hallmark of pure real hide. Unlike synthetic rexine or plastic prints, no two original leather creations are identical.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Leather Care Guide (Balanced Full Width Luxury Cards) -->
                <div x-show="activeTab === 'care'" x-cloak class="w-full max-w-6xl mx-auto space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6 w-full">
                        
                        <!-- 1. Daily Dusting -->
                        <div class="bg-white dark:bg-[#1A1412] p-6 sm:p-7 rounded-3xl border border-[#E8DFD5] dark:border-[#2E241F] shadow-xs hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-tan-100 to-tan-200/80 dark:from-[#30221B] dark:to-[#221713] text-tan-800 dark:text-gold flex items-center justify-center shadow-2xs border border-tan-300/40 dark:border-gold/20">
                                        <i data-lucide="sparkles" class="w-6 h-6 text-tan-700 dark:text-gold"></i>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#FAF6F0] dark:bg-[#251C17] text-tan-800 dark:text-gold-300 border border-tan-200 dark:border-gold/20 font-mono">Routine Care</span>
                                </div>
                                <h4 class="font-serif font-bold text-espresso-950 dark:text-white text-base sm:text-lg mb-2">1. Daily Dusting</h4>
                                <p class="text-xs sm:text-[13px] text-[#5C5046] dark:text-[#C5B8AC] leading-relaxed">
                                    Gently wipe surface dust with a dry, soft cotton or microfiber cloth.
                                </p>
                            </div>
                            <div class="pt-3 border-t border-[#F0EAE1] dark:border-white/5 text-[11px] text-rose-700 dark:text-rose-400 font-medium">
                                ✕ Never use alcohol wipes, wet tissues, chemical cleaners, or soap.
                            </div>
                        </div>

                        <!-- 2. Leather Conditioning -->
                        <div class="bg-white dark:bg-[#1A1412] p-6 sm:p-7 rounded-3xl border border-[#E8DFD5] dark:border-[#2E241F] shadow-xs hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-100 to-amber-200/80 dark:from-[#352516] dark:to-[#24170E] text-amber-800 dark:text-amber-400 flex items-center justify-center shadow-2xs border border-amber-300/40 dark:border-amber-500/20">
                                        <i data-lucide="droplet" class="w-6 h-6 text-amber-700 dark:text-amber-400"></i>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 dark:bg-[#251A10] text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-500/20 font-mono">Every 3–6 Mo</span>
                                </div>
                                <h4 class="font-serif font-bold text-espresso-950 dark:text-white text-base sm:text-lg mb-2">2. Conditioning</h4>
                                <p class="text-xs sm:text-[13px] text-[#5C5046] dark:text-[#C5B8AC] leading-relaxed">
                                    Apply a tiny pea-sized dab of neutral leather wax or balm occasionally to nourish the pure hide.
                                </p>
                            </div>
                            <div class="pt-3 border-t border-[#F0EAE1] dark:border-white/5 text-[11px] text-emerald-700 dark:text-emerald-400 font-medium">
                                ✓ Keeps real leather supple, glossy, and crack-free in all seasons.
                            </div>
                        </div>

                        <!-- 3. Safe Storage -->
                        <div class="bg-white dark:bg-[#1A1412] p-6 sm:p-7 rounded-3xl border border-[#E8DFD5] dark:border-[#2E241F] shadow-xs hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-espresso-100 to-tan-100 dark:from-[#2B201B] dark:to-[#1F1714] text-espresso-800 dark:text-gold flex items-center justify-center shadow-2xs border border-espresso-200/40 dark:border-gold/20">
                                        <i data-lucide="box" class="w-6 h-6 text-espresso-800 dark:text-gold"></i>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#FAF6F0] dark:bg-[#251C17] text-tan-800 dark:text-gold-300 border border-tan-200 dark:border-gold/20 font-mono">Dust Protection</span>
                                </div>
                                <h4 class="font-serif font-bold text-espresso-950 dark:text-white text-base sm:text-lg mb-2">3. Proper Storage</h4>
                                <p class="text-xs sm:text-[13px] text-[#5C5046] dark:text-[#C5B8AC] leading-relaxed">
                                    Store inside the complimentary By Zunash breathable dust bag in a clean, dry cupboard.
                                </p>
                            </div>
                            <div class="pt-3 border-t border-[#F0EAE1] dark:border-white/5 text-[11px] text-[#8F8379] dark:text-[#A89F95] font-medium">
                                Keep away from prolonged direct hot sunlight and damp areas.
                            </div>
                        </div>

                    </div>

                    <!-- Climate Care Tip Banner -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-ivory-50/90 dark:bg-[#1C1613] border border-[#E7DFD5] dark:border-white/10 flex items-start sm:items-center gap-3.5 text-xs text-espresso-900 dark:text-ivory shadow-xs">
                        <div class="w-8 h-8 rounded-xl bg-gold/15 text-gold-700 dark:text-gold flex items-center justify-center shrink-0">
                            <i data-lucide="info" class="w-4 h-4"></i>
                        </div>
                        <span class="leading-relaxed"><strong>Pro-Tip for Pakistan Weather:</strong> Pure leather breathes naturally. If it gets wet in the rain, simply let it air dry naturally at room temperature — never use a hair dryer or place it near a heater.</span>
                    </div>
                </div>

                <!-- Tab 4: Delivery & Returns (Centered Full-Width Balanced Luxury Cards) -->
                @php
                    $delMetro = \App\Models\StoreSetting::get('delivery_timeline_metro', '24–48 Hours (Lahore, Karachi, Islamabad, Rawalpindi)');
                    $delOther = \App\Models\StoreSetting::get('delivery_timeline_other', '2–3 Business Days (Faisalabad, Multan, Sialkot, Peshawar & nationwide)');
                    $delCouriers = \App\Models\StoreSetting::get('delivery_courier_partners', 'Dispatched via TCS, Leopards & Trax with real-time SMS tracking updates.');
                    $codNote = \App\Models\StoreSetting::get('cod_policy_note', 'Cash on Delivery available nationwide. You can open and inspect the courier parcel at your doorstep before paying cash. Direct bank transfer is also accepted.');
                    $exchDays = \App\Models\StoreSetting::get('exchange_policy_days', '7-Day Size & Model Exchange');
                    $exchNote = \App\Models\StoreSetting::get('exchange_policy_note', 'If your size or model needs an adjustment, simply WhatsApp our atelier concierge within 7 days of delivery. We will arrange a courier pickup and replacement promptly with zero hassle.');
                    $phone = \App\Models\StoreSetting::get('contact_phone', '+92 321 4700545');
                    $phoneClean = preg_replace('/[^0-9]/', '', $phone);
                @endphp
                <div x-show="activeTab === 'shipping'" x-cloak class="w-full max-w-6xl mx-auto space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6 w-full">
                        
                        <!-- 1. Delivery Card -->
                        <div class="bg-white dark:bg-[#1A1412] p-6 sm:p-7 rounded-3xl border border-[#E8DFD5] dark:border-[#2E241F] shadow-xs hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shadow-2xs border border-emerald-500/20">
                                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="1" y="3" width="15" height="13"></rect>
                                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                        </svg>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-800 dark:text-emerald-300 border border-emerald-500/20 font-mono">All Pakistan</span>
                                </div>
                                <h4 class="font-serif font-bold text-espresso-950 dark:text-white text-base sm:text-lg mb-3">Express Courier</h4>
                                <div class="text-xs sm:text-[13px] text-[#5C5046] dark:text-[#C5B8AC] space-y-2 leading-relaxed">
                                    <div class="flex items-start gap-2">
                                        <span class="text-emerald-600 font-bold shrink-0">•</span>
                                        <div><strong class="text-espresso-950 dark:text-white">Major Metros:</strong> {{ $delMetro }}</div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="text-emerald-600 font-bold shrink-0">•</span>
                                        <div><strong class="text-espresso-950 dark:text-white">Other Cities:</strong> {{ $delOther }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-[#F0EAE1] dark:border-white/5 text-[11px] text-[#8F8379] dark:text-[#A89F95]">
                                {{ $delCouriers }}
                            </div>
                        </div>

                        <!-- 2. COD & Inspection Card -->
                        <div class="bg-white dark:bg-[#1A1412] p-6 sm:p-7 rounded-3xl border border-[#E8DFD5] dark:border-[#2E241F] shadow-xs hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shadow-2xs border border-amber-500/20">
                                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                            <circle cx="12" cy="12" r="2"></circle>
                                            <path d="M6 12h.01M18 12h.01"></path>
                                        </svg>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/20 font-mono">Doorstep COD</span>
                                </div>
                                <h4 class="font-serif font-bold text-espresso-950 dark:text-white text-base sm:text-lg mb-3">Cash on Delivery</h4>
                                <p class="text-xs sm:text-[13px] text-[#5C5046] dark:text-[#C5B8AC] leading-relaxed">
                                    {{ $codNote }}
                                </p>
                            </div>
                            <div class="pt-3 border-t border-[#F0EAE1] dark:border-white/5 text-[11px] text-emerald-700 dark:text-emerald-400 font-semibold flex items-center gap-1.5">
                                <i data-lucide="check-circle" class="w-3.5 h-3.5 text-emerald-600"></i>
                                <span>Check & inspect before you pay</span>
                            </div>
                        </div>

                        <!-- 3. 7-Day Exchange Card -->
                        <div class="bg-white dark:bg-[#1A1412] p-6 sm:p-7 rounded-3xl border border-[#E8DFD5] dark:border-[#2E241F] shadow-xs hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-2xs border border-blue-500/20">
                                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="1 4 1 10 7 10"></polyline>
                                            <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                                        </svg>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-500/15 text-blue-800 dark:text-blue-300 border border-blue-500/20 font-mono">Zero Risk</span>
                                </div>
                                <h4 class="font-serif font-bold text-espresso-950 dark:text-white text-base sm:text-lg mb-3">{{ $exchDays }}</h4>
                                <p class="text-xs sm:text-[13px] text-[#5C5046] dark:text-[#C5B8AC] leading-relaxed">
                                    {{ $exchNote }}
                                </p>
                            </div>
                            @if(!empty($phone))
                                <div class="pt-3 border-t border-[#F0EAE1] dark:border-white/5">
                                    <a 
                                        href="https://wa.me/{{ $phoneClean }}?text={{ urlencode('Hello By Zunash Concierge, I would like to request an exchange for Product: ' . $product['name']) }}" 
                                        target="_blank"
                                        class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba5a] text-white text-xs font-bold shadow-xs hover:shadow transition-all group"
                                    >
                                        <i data-lucide="message-circle" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                                        <span>WhatsApp Concierge</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

                </div>
            </div>
        </div>

        @if(false)
        <!-- WHAT'S APP REVIEWS (Verified Real Client Unboxing & Conversations - Matches Screenshot 4) -->
        <div class="mt-16 pt-12 border-t border-ivory-200">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#25D366]/10 border border-[#25D366]/30 text-[#128C7E] dark:text-[#25D366] text-xs font-bold uppercase tracking-wider mb-2">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Verified Real Patrons</span>
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-950 dark:text-white">What's App Reviews</h2>
                    <p class="text-xs sm:text-sm text-muted mt-1">Real unboxing feedback, doorstep parcel inspection proof, and client conversations.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400 flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-950/40 px-3 py-1.5 rounded-full border border-emerald-200 dark:border-emerald-800">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>100% Authentic Pakistani Clients</span>
                    </span>
                </div>
            </div>

            <!-- WhatsApp Chat Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @php
                    $displayWhatsappReviews = (!empty($whatsappReviews) && $whatsappReviews->count() > 0) ? $whatsappReviews : collect([
                        (object)[
                            'author_name' => 'Dr. Usman Tariq',
                            'author_city' => 'Lahore (DHA Ph 6)',
                            'rating' => 5,
                            'title' => 'Personalised Name Engraving is exceptional!',
                            'content' => 'Assalam o alaikum brother! Received my personalised belt and wallet today via TCS. Truly impressed by the full-grain leather smell and the gold debossing of my name is crisp! Doorstep inspection allowed by the courier made it completely risk-free.',
                            'photos' => ['/images/products/prod-reversible-belt-thumb.webp'],
                            'created_at' => now()->subDays(2),
                        ],
                        (object)[
                            'author_name' => 'Capt. Daniyal Khan',
                            'author_city' => 'Islamabad (F-7)',
                            'rating' => 5,
                            'title' => 'Gentleman\'s Gift Set for my brother',
                            'content' => 'Ordered the Gentleman\'s Set gift-boxed. Packaging is rigid, luxurious gold stamped box with satin lining. Bhai loved the craftsmanship. Fast dispatch in 24 hours. Recommended 100%!',
                            'photos' => ['/images/products/prod-bifold-wallet.webp'],
                            'created_at' => now()->subDays(5),
                        ],
                        (object)[
                            'author_name' => 'Hamza Malik',
                            'author_city' => 'Karachi (Clifton)',
                            'rating' => 5,
                            'title' => 'Top grain leather and prompt COD delivery',
                            'content' => 'Bhai parcel received through Trax courier. Checked open parcel before paying cash. Pure hide leather, heavy brass buckle. Worth every rupee! Claimed the 15% off key fob add-on too.',
                            'photos' => ['/images/products/prod-key-fob.webp'],
                            'created_at' => now()->subDays(7),
                        ],
                    ]);
                @endphp

                @foreach($displayWhatsappReviews as $wa)
                    @php
                        $author = $wa->author ?? $wa->author_name ?? 'Verified Patron';
                        $city = $wa->city ?? $wa->author_city ?? 'Verified Client';
                        $reviewText = $wa->comment ?? $wa->content ?? '';
                        $reviewImg = !empty($wa->image) ? $wa->image : (!empty($wa->photos) ? $wa->photos[0] : null);
                    @endphp
                    <div class="rounded-2xl overflow-hidden border border-[#D1D7DB] dark:border-white/10 shadow-md bg-[#EFEAE2] dark:bg-[#0B141A] flex flex-col justify-between">
                        <!-- WhatsApp Top Bar -->
                        <div class="bg-[#075E54] dark:bg-[#202C33] text-white p-3 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-full bg-[#128C7E] flex items-center justify-center font-bold text-sm text-white border border-white/20 shadow-inner">
                                    {{ strtoupper(substr($author, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold tracking-wide leading-tight text-white">{{ $author }}</h4>
                                    <p class="text-[10px] text-emerald-200/90 leading-none mt-0.5">
                                        {{ $city }} • <span class="text-white/90">online</span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-white/80">
                                <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                                <i data-lucide="video" class="w-3.5 h-3.5"></i>
                            </div>
                        </div>

                        <!-- Chat Messages Container -->
                        <div class="p-3.5 space-y-3 flex-1 flex flex-col justify-between" style="background-image: radial-gradient(#d4cdc5 1px, transparent 1px); background-size: 16px 16px;">
                            <!-- Client Message Bubble -->
                            <div class="self-start max-w-[92%] bg-white dark:bg-[#202C33] rounded-2xl rounded-tl-xs p-3 shadow-xs border border-black/5 dark:border-white/5 space-y-2">
                                <div class="flex items-center gap-1 text-amber-500 text-xs">
                                    @for($i = 0; $i < ($wa->rating ?? 5); $i++)
                                        <i data-lucide="star" class="w-3 h-3 fill-amber-400 text-amber-400"></i>
                                    @endfor
                                    <span class="text-[10px] font-bold text-emerald-700 dark:text-emerald-400 ml-1">Verified Order</span>
                                </div>

                                <p class="text-xs text-espresso-950 dark:text-[#E9EDEF] leading-relaxed">
                                    {{ $reviewText }}
                                </p>

                                @if(!empty($reviewImg))
                                    <div class="rounded-xl overflow-hidden border border-black/10 dark:border-white/10 mt-2 max-h-40 bg-black/5">
                                        <img src="{{ asset($reviewImg) }}" alt="Client photo" class="w-full h-36 object-cover">
                                    </div>
                                @endif

                                <div class="flex items-center justify-end gap-1 pt-1 text-[10px] text-zinc-400">
                                    <span>{{ \Carbon\Carbon::parse($wa->created_at)->format('g:i A') }}</span>
                                </div>
                            </div>

                            <!-- Concierge Reply Bubble -->
                            <div class="self-end max-w-[85%] bg-[#D9FDD3] dark:bg-[#005C4B] rounded-2xl rounded-tr-xs p-2.5 shadow-xs border border-emerald-900/10 space-y-1">
                                <span class="text-[10px] font-bold text-[#075E54] dark:text-[#25D366] block">By Zunash Concierge</span>
                                <p class="text-[11px] text-espresso-950 dark:text-[#E9EDEF] leading-snug">
                                    JazakAllah sir! It was an absolute honor handcrafting this for you. Wear it in good health! ✨
                                </p>
                                <div class="flex items-center justify-end gap-1 text-[9px] text-zinc-500 dark:text-zinc-300">
                                    <span>{{ \Carbon\Carbon::parse($wa->created_at)->addMinutes(4)->format('g:i A') }}</span>
                                    <span class="text-[#53BDEB] font-bold">✓✓</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer: Courier Verification -->
                        <div class="p-2.5 bg-white/80 dark:bg-[#111B21] border-t border-[#D1D7DB] dark:border-white/10 flex items-center justify-between text-[11px] text-espresso-900 dark:text-ivory-300">
                            <span class="flex items-center gap-1 text-emerald-700 dark:text-emerald-400 font-semibold">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600"></i>
                                <span>Courier Doorstep Verified</span>
                            </span>
                            <span class="text-zinc-400 font-mono text-[10px]">TCS / Leopards</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Related Products Section (Clean leather photos) -->
        @if(!empty($relatedProducts) && count($relatedProducts) > 0)
            <div class="mt-14 pt-10 border-t border-ivory-200">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <span class="text-xs uppercase tracking-widest text-gold-600 font-serif font-bold">Complementary Pieces</span>
                        <h2 class="font-serif text-2xl font-bold text-espresso-950 mt-1">You May Also Appreciate</h2>
                    </div>
                    <a href="{{ route('category', $product['category']) }}" class="text-xs uppercase tracking-wider text-muted hover:text-gold-600 font-medium transition-colors">
                        View All {{ $product['category_name'] }} →
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                    @foreach($relatedProducts as $rel)
                        <x-user.components.product-card :product="$rel" />
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Sizing Guide Interactive Modal -->
        <div 
            x-show="sizeGuideOpen" 
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-black/75 backdrop-blur-md flex items-center justify-center p-4"
            @click.self="sizeGuideOpen = false"
        >
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-ivory-300 relative text-espresso-900">
                <button 
                    type="button" 
                    @click="sizeGuideOpen = false"
                    class="absolute top-5 right-5 p-2 rounded-full text-muted hover:text-espresso-950 hover:bg-ivory-100 transition-colors focus:outline-none"
                    aria-label="Close modal"
                >
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>

                <div class="flex items-center gap-2 text-gold-600 mb-1">
                    <i data-lucide="ruler" class="w-5 h-5"></i>
                    <span class="text-xs font-serif uppercase tracking-widest font-bold">Atelier Measurement Guide</span>
                </div>
                <h3 class="font-serif text-2xl font-bold text-espresso-950 mb-3">How to Find Your Belt Size</h3>

                <p class="text-xs text-muted leading-relaxed mb-4">
                    By Zunash belts feature 5 precision prong holes. Our belts are measured from the fold of the leather at the buckle to the <strong>middle hole</strong> (hole #3), giving you 2 inches of adjustment in either direction.
                </p>

                <!-- Golden Rule Callout -->
                <div class="p-3.5 bg-ivory-100 rounded-xl border border-ivory-300 mb-5 text-xs text-espresso-950">
                    <strong class="text-gold-700">The Simple Rule:</strong> Trouser Waist Size + 2 Inches = Your By Zunash Belt Size.
                    <div class="text-muted mt-0.5">Example: If you wear size 32 waist trousers, choose size <strong>34</strong>.</div>
                </div>

                <!-- Sizing Table -->
                <div class="overflow-hidden rounded-xl border border-ivory-200 mb-5 text-xs">
                    <table class="w-full text-left">
                        <thead class="bg-ivory-100 text-espresso-950 font-serif uppercase tracking-wider text-[11px]">
                            <tr>
                                <th class="py-2.5 px-3">Belt Size</th>
                                <th class="py-2.5 px-3">Trouser Waist</th>
                                <th class="py-2.5 px-3">Middle Hole</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ivory-200">
                            @foreach([
                                ['30″', '28 inches (71 cm)', '30 inches (76 cm)'],
                                ['32″', '30 inches (76 cm)', '32 inches (81 cm)'],
                                ['34″', '32 inches (81 cm)', '34 inches (86 cm)'],
                                ['36″', '34 inches (86 cm)', '36 inches (91 cm)'],
                                ['38″', '36 inches (91 cm)', '38 inches (96 cm)'],
                                ['40″', '38 inches (96 cm)', '40 inches (101 cm)'],
                                ['42″', '40 inches (101 cm)', '42 inches (106 cm)']
                            ] as $row)
                                <tr class="hover:bg-ivory-50 transition-colors">
                                    <td class="py-2 px-3 font-bold text-espresso-950">{{ $row[0] }}</td>
                                    <td class="py-2 px-3 text-muted">{{ $row[1] }}</td>
                                    <td class="py-2 px-3 text-espresso-900">{{ $row[2] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button 
                    type="button" 
                    @click="sizeGuideOpen = false"
                    class="w-full py-3 bg-espresso hover:bg-chocolate-800 text-ivory text-xs uppercase tracking-widest font-semibold rounded-xl transition-all"
                >
                    Got It, Continue Shopping
                </button>
            </div>
        </div>

        <!-- Fullscreen Editorial Lightbox Modal -->
        <div 
            x-show="lightboxOpen" 
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-black/95 backdrop-blur-xl flex items-center justify-center p-4 sm:p-8"
            @click.self="lightboxOpen = false"
        >
            <!-- Close Button -->
            <button 
                type="button" 
                @click="lightboxOpen = false"
                class="absolute top-6 right-6 z-50 p-3 rounded-full bg-white/10 hover:bg-white/20 text-white transition-all transform hover:scale-110 focus:outline-none"
                aria-label="Close fullscreen view"
            >
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>

            <!-- Navigation Buttons -->
            <button 
                type="button" 
                @click="prevImage()"
                class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 p-3.5 rounded-full bg-white/10 hover:bg-white/25 text-white transition-all transform hover:scale-110 focus:outline-none"
                aria-label="Previous image"
            >
                <i data-lucide="chevron-left" class="w-6 h-6"></i>
            </button>
            <button 
                type="button" 
                @click="nextImage()"
                class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 p-3.5 rounded-full bg-white/10 hover:bg-white/25 text-white transition-all transform hover:scale-110 focus:outline-none"
                aria-label="Next image"
            >
                <i data-lucide="chevron-right" class="w-6 h-6"></i>
            </button>

            <!-- Image View Container -->
            <div class="max-w-5xl max-h-[85vh] flex flex-col items-center">
                <img 
                    :src="activeImage" 
                    alt="{{ $product['name'] }}" 
                    class="max-h-[78vh] max-w-full object-contain rounded-2xl shadow-2xl border border-white/10"
                >
                <div class="mt-4 flex items-center gap-3 text-ivory-300 text-xs font-serif tracking-widest uppercase">
                    <span>{{ $product['name'] }}</span>
                    <span>•</span>
                    <span>Angle <span x-text="activeImageIndex + 1"></span> of <span x-text="gallery.length"></span></span>
                </div>
            </div>
        </div>

        <!-- STICKY MOBILE CONVERSION BAR (Matches Screenshot 4) -->
        <div 
            x-data="{ showStickyBar: false }"
            @scroll.window="showStickyBar = (window.pageYOffset > 450)"
            x-show="showStickyBar"
            x-cloak
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="translate-y-full opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-full opacity-0"
            class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-white/98 dark:bg-[#120B08]/98 backdrop-blur-md border-t border-ivory-300 dark:border-white/10 p-2.5 shadow-2xl"
        >
            <div class="flex items-center justify-between gap-2.5">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-ivory-100 shrink-0 border border-ivory-200 shadow-2xs">
                        <img :src="activeImage" alt="{{ $product['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-bold text-espresso-950 dark:text-white truncate block">
                            {{ $product['name'] }}
                        </span>
                        <div class="flex items-baseline gap-1.5">
                            <span class="font-serif text-sm font-bold text-espresso-950 dark:text-gold-400">
                                Rs.<span x-text="currentProductPrice.toLocaleString()"></span>
                            </span>
                            @if(!empty($product['original_price']) && $product['original_price'] > $product['price'])
                                <span class="text-[10px] text-muted-light line-through">
                                    Rs.{{ number_format($product['original_price']) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="shrink-0 flex items-center gap-1.5">
                    <button 
                        type="button" 
                        @click="buyNow('cod')" 
                        class="px-3.5 py-2.5 bg-black hover:bg-neutral-900 text-white text-[11px] font-bold uppercase tracking-wider rounded-xl transition-all active:scale-95 flex items-center gap-1.5 shadow-md border border-white/10"
                        @click="buyNow()" 
                        class="px-4 py-2.5 bg-[#1a1412] hover:bg-black text-white text-[11px] font-bold uppercase tracking-wider rounded-xl transition-all active:scale-95 flex items-center gap-1.5 shadow-md border border-white/10"
                    >
                        <i data-lucide="shopping-cart" class="w-3.5 h-3.5 text-white"></i>
                        <span>Buy with Cash on Delivery</span>
                        <span>BUY IT NOW</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-gold-400"></i>
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const descBox = document.querySelector('[x-show="activeTab === \'description\'"]');
    if (!descBox) return;

    const isFeaturePara = (el) => {
        if (!el || el.tagName !== 'P') return false;
        return /^\s*(?:•|\-|\*)?\s*<strong[^>]*>[^<]+:<\/strong>/i.test(el.innerHTML);
    };

    // 1. Group consecutive <p><strong>Label:</strong> Value</p> into a 2-column gold-badge <ul>
    const children = Array.from(descBox.querySelectorAll('p'));
    let i = 0;
    while (i < children.length) {
        const p = children[i];
        if (!p.isConnected) { i++; continue; }
        const html = p.innerHTML;

        if ((html.match(/<strong[^>]*>[^<]+:<\/strong>/gi) || []).length >= 2) {
            const lines = html.split(/<br\s*\/?>/i).map(s => s.trim()).filter(Boolean);
            const ul = document.createElement('ul');
            lines.forEach(function (line) {
                const li = document.createElement('li');
                li.innerHTML = line.replace(/^[•\-\*]\s*/, '');
                ul.appendChild(li);
            });
            p.replaceWith(ul);
        } else if (isFeaturePara(p)) {
            const group = [p];
            let next = p.nextElementSibling;
            while (next && isFeaturePara(next)) {
                group.push(next);
                next = next.nextElementSibling;
            }
            if (group.length >= 2) {
                const ul = document.createElement('ul');
                group.forEach(function (item) {
                    const li = document.createElement('li');
                    li.innerHTML = item.innerHTML.replace(/^[•\-\*]\s*/, '');
                    ul.appendChild(li);
                });
                p.replaceWith(ul);
                group.slice(1).forEach(el => el.remove());
            }
        } else if (/^\s*(<em[^>]*>)?\s*Note:/i.test(html)) {
            p.style.cssText = 'background:#F6F7F9;border:1px solid #E5E7EB;border-radius:12px;padding:12px 16px;font-size:13px;color:#475569;margin-top:16px;';
        }
        i++;
    }
});
</script>
@endpush
