<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Primary SEO Meta Tags -->
    <title>@yield('title', 'By Zunash | Luxury Pakistani Leather Goods — Belts, Wallets & Bags')</title>
    <meta name="title" content="@yield('title', 'By Zunash | Luxury Pakistani Leather Goods — Belts, Wallets & Bags')">
    <meta name="description" content="@yield('meta_description', 'Discover handcrafted full-grain leather belts, luxury bifold wallets, sculpted handbags, shoulder bags, and accessories in Pakistan by By Zunash. Nationwide Cash on Delivery.')">
    <meta name="keywords" content="@yield('meta_keywords', 'pure leather belts Pakistan, full grain leather wallets Pakistan, luxury leather handbags Lahore, handmade leather bags Karachi, Pakistani leather goods, By Zunash')">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="author" content="By Zunash Atelier">
    <!-- Canonical & Standardized Favicons for Google Search & Browsers -->
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#231B15">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Regional & Local Pakistani E-Commerce SEO -->
    <meta name="geo.region" content="PK">
    <meta name="geo.placename" content="Lahore, Karachi, Islamabad, Pakistan">
    <meta name="geo.position" content="31.5204;74.3587">
    <meta name="ICBM" content="31.5204, 74.3587">
    <meta name="language" content="English">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="By Zunash">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', View::getSection('title', 'By Zunash | Luxury Pakistani Leather Goods'))">
    <meta property="og:description" content="@yield('og_description', View::getSection('meta_description', 'Handcrafted full-grain leather silhouettes, reversible belts, and accessories in Pakistan.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/hero/slide-bag.jpg'))">
    <meta property="og:image:alt" content="By Zunash Luxury Pakistani Leathercraft">
    <meta property="og:locale" content="en_PK">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('og_title', View::getSection('title', 'By Zunash | Luxury Pakistani Leather Goods'))">
    <meta name="twitter:description" content="@yield('og_description', View::getSection('meta_description', 'Handcrafted full-grain leather silhouettes, reversible belts, and accessories in Pakistan.'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero/slide-bag.jpg'))">

    <!-- Google Global Structured Data (Organization, Brand, Knowledge Graph & Sitelinks) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": ["Organization", "Brand", "OnlineStore"],
                "@id": "{{ url('/') }}/#organization",
                "name": "By Zunash",
                "legalName": "By Zunash Luxury Leather",
                "alternateName": [
                    "ByZunash",
                    "byzunash.com",
                    "By Zunash Atelier",
                    "Zunash",
                    "Zunash Leather"
                ],
                "url": "{{ url('/') }}",
                "logo": {
                    "@type": "ImageObject",
                    "@id": "{{ url('/') }}/#logo",
                    "url": "{{ asset('images/logo.png') }}",
                    "caption": "By Zunash Luxury Leather Monogram & Identity",
                    "width": "512",
                    "height": "512"
                },
                "image": "{{ asset('images/logo.png') }}",
                "slogan": "Crafted for a Lifetime of Elegance",
                "description": "By Zunash is an authentic Pakistani luxury leather atelier specializing in handcrafted full-grain calfskin belts, RFID wallets, and structural handbags.",
                "disambiguatingDescription": "Official website and atelier of By Zunash Luxury Leather Goods Pakistan, distinct from social media personal accounts or other fashion labels.",
                "knowsAbout": [
                    "Luxury Leather Goods",
                    "Handcrafted Leather Bags",
                    "Full-Grain Calfskin Belts",
                    "RFID Leather Wallets",
                    "Pakistani Artisanal Craftsmanship"
                ],
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "Gulberg III",
                    "addressLocality": "Lahore",
                    "addressRegion": "Punjab",
                    "postalCode": "54000",
                    "addressCountry": "PK"
                },
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "+92-321-4700545",
                    "contactType": "customer service",
                    "areaServed": "PK",
                    "availableLanguage": ["English", "Urdu"]
                },
                "sameAs": [
                    "https://www.instagram.com/byzunash",
                    "https://www.facebook.com/byzunash"
                ]
            },
            {
                "@type": "WebSite",
                "@id": "{{ url('/') }}/#website",
                "url": "{{ url('/') }}",
                "name": "By Zunash",
                "alternateName": "ByZunash",
                "publisher": {
                    "@id": "{{ url('/') }}/#organization"
                },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "{{ route('search') }}?q={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            },
            {
                "@type": "SiteNavigationElement",
                "@id": "{{ url('/') }}/#navigation",
                "name": [
                    "Handcrafted Handbags",
                    "Reversible Belts",
                    "RFID Wallets",
                    "Curated Deals & Bundles",
                    "Atelier Catalog",
                    "Our Story & Craft",
                    "Client Reviews",
                    "Contact Atelier"
                ],
                "url": [
                    "{{ route('category', 'handbags') }}",
                    "{{ route('category', 'belts') }}",
                    "{{ route('category', 'wallets') }}",
                    "{{ route('deals') }}",
                    "{{ route('shop') }}",
                    "{{ route('about') }}",
                    "{{ route('reviews') }}",
                    "{{ route('contact') }}"
                ]
            }
        ]
    }
    </script>

    @stack('schema')

    @if(request()->routeIs('home'))
    <!-- Preload Critical Hero LCP Image for Instant Mobile & Desktop Performance -->
    <link rel="preload" as="image" href="{{ asset('images/hero/slide-bag-mobile-v2.webp') }}" type="image/webp" media="(max-width: 640px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('images/hero/slide-bag-v2.webp') }}" type="image/webp" media="(min-width: 641px)" fetchpriority="high">
    @endif

    <!-- Preconnect & Asynchronous High-Performance Luxury Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap">
    </noscript>

    <!-- Critical Alpine Cloak Protection & Print Styling -->
    <style>
        [x-cloak] {
            display: none !important;
        }
        @media print {
            .no-print, [no-print], .print\:hidden, a[href*="wa.me"], a[href*="whatsapp"] {
                display: none !important;
                visibility: hidden !important;
            }
        }
        main .prose h1, main .prose h2, main .prose h3,
        main [x-show="activeTab === 'description'"] h2,
        main [x-show="activeTab === 'description'"] h3 {
            font-family: 'Playfair Display', Georgia, serif !important;
            font-size: 1.35rem !important;
            font-weight: 700 !important;
            color: #1C1410 !important;
            margin-top: 1.5rem !important;
            margin-bottom: 0.65rem !important;
            letter-spacing: -0.01em !important;
        }
        main [x-show="activeTab === 'description'"] ul {
            list-style: none !important;
            padding-left: 0 !important;
            margin-top: 1rem !important;
            display: grid !important;
            grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
            gap: 0.85rem 2rem !important;
        }
        @media (min-width: 768px) {
            main [x-show="activeTab === 'description'"] ul {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }
        main [x-show="activeTab === 'description'"] ul li {
            position: relative !important;
            padding-left: 2.25rem !important;
            margin-bottom: 0 !important;
            line-height: 1.55 !important;
            color: #3D3530 !important;
        }
        main [x-show="activeTab === 'description'"] ul li::before {
            content: "✓" !important;
            position: absolute !important;
            left: 0 !important;
            top: 0.1rem !important;
            width: 1.65rem !important;
            height: 1.65rem !important;
            border-radius: 9999px !important;
            background: #FBF4E4 !important;
            border: 1px solid #EAD8B1 !important;
            color: #9A6B2F !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        /* Sleek, Compact Product Buy Buttons */
        #main-buy-actions button,
        #main-buy-actions a {
            height: 40px !important;
            padding-top: 0.45rem !important;
            padding-bottom: 0.45rem !important;
            font-size: 0.8125rem !important;
            border-radius: 0.5rem !important;
        }
    </style>

    <!-- Immediate Theme & Dynamic Store Settings Initialization -->
    @php
        $freeShippingThreshold = (int) \App\Models\StoreSetting::get('free_shipping_threshold', 5000);
        $currencySymbol = \App\Models\StoreSetting::get('currency_symbol', 'Rs.');
        $validProductIds = \App\Models\Product::pluck('id')->map(fn($id) => (string) $id)->values()->all();
    @endphp
    <script>
        window.BYZUNASH_FREE_SHIPPING_THRESHOLD = {{ $freeShippingThreshold }};
        window.BYZUNASH_CURRENCY_SYMBOL = "{{ $currencySymbol }}";
        (function() {
            // Auto-clean stale cart & wishlist items that no longer exist in DB
            try {
                const validIds = new Set(@json($validProductIds));
                const rawCart = localStorage.getItem('byzunash_cart');
                if (rawCart) {
                    const parsed = JSON.parse(rawCart);
                    if (Array.isArray(parsed)) {
                        const cleaned = parsed.filter(item => item && validIds.has(String(item.id)));
                        if (cleaned.length !== parsed.length) {
                            localStorage.setItem('byzunash_cart', JSON.stringify(cleaned));
                        }
                    }
                }
                const rawWish = localStorage.getItem('byzunash_wishlist');
                if (rawWish) {
                    const parsedW = JSON.parse(rawWish);
                    if (Array.isArray(parsedW)) {
                        const cleanedW = parsedW.filter(item => item && validIds.has(String(item.id ?? item)));
                        if (cleanedW.length !== parsedW.length) {
                            localStorage.setItem('byzunash_wishlist', JSON.stringify(cleanedW));
                        }
                    }
                }
            } catch (e) {}

            const saved = localStorage.getItem('byzunash_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Stylesheet & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Standard Storefront Typography Scale (Clean, Readable, Luxury Standard) -->
    <style>
        html {
            font-size: 16px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        main p, footer p {
            font-size: 1rem;
            line-height: 1.72;
            font-weight: 400 !important;
        }
        main p.text-xs,
        main p.text-\[10px\],
        main p.text-\[11px\],
        main p.text-\[12px\],
        main p.text-\[13px\],
        footer p.text-xs,
        footer p.text-\[11px\],
        footer p.text-\[12px\] {
            font-size: 0.9375rem !important; /* 15px */
            line-height: 1.7 !important;
        }
        main p.text-sm,
        footer p.text-sm {
            font-size: 1rem !important; /* 16px */
            line-height: 1.75 !important;
        }
        main li, footer li, footer a {
            font-size: 0.9375rem; /* 15px */
            line-height: 1.65;
        }
        main .text-\[10px\],
        main .text-\[11px\] {
            font-size: 0.8rem !important; /* 12.8px */
        }
        main .text-xs {
            font-size: 0.875rem !important; /* 14px */
            line-height: 1.55 !important;
        }
        main .text-sm {
            font-size: 0.96875rem !important; /* 15.5px */
            line-height: 1.65 !important;
        }
        main input, main select, main textarea, main label {
            font-size: 0.9375rem; /* 15px */
        }
        /* Consistent, Compact, Easy-to-Read Buttons Across Entire Site */
        main a.uppercase[class*="px-"],
        main button.uppercase[class*="px-"],
        [role="dialog"] a.uppercase[class*="px-"],
        [role="dialog"] button.uppercase[class*="px-"] {
            text-transform: capitalize !important;
            letter-spacing: 0.02em !important;
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            padding: 0.625rem 1.25rem !important;
            border-radius: 0.5rem !important;
            line-height: 1.25 !important;
        }
        main .prose h1, main .prose h2, main .prose h3,
        main [x-show="activeTab === 'description'"] h2,
        main [x-show="activeTab === 'description'"] h3 {
            font-family: 'Playfair Display', Georgia, serif !important;
            font-size: 1.35rem !important;
            font-weight: 700 !important;
            color: #1C1410 !important;
            margin-top: 1.5rem !important;
            margin-bottom: 0.65rem !important;
            letter-spacing: -0.01em !important;
        }
        main [x-show="activeTab === 'description'"] ul {
            list-style: none !important;
            padding-left: 0 !important;
            margin-top: 1rem !important;
            display: grid !important;
            grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
            gap: 0.85rem 2rem !important;
        }
        @media (min-width: 768px) {
            main [x-show="activeTab === 'description'"] ul {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }
        main [x-show="activeTab === 'description'"] ul li {
            position: relative !important;
            padding-left: 2.25rem !important;
            margin-bottom: 0 !important;
            line-height: 1.55 !important;
            color: #3D3530 !important;
        }
        main [x-show="activeTab === 'description'"] ul li::before {
            content: "✓" !important;
            position: absolute !important;
            left: 0 !important;
            top: 0.1rem !important;
            width: 1.65rem !important;
            height: 1.65rem !important;
            border-radius: 9999px !important;
            background: #FBF4E4 !important;
            border: 1px solid #EAD8B1 !important;
            color: #9A6B2F !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        /* Sleek, Compact Product Buy Buttons */
        #main-buy-actions button,
        #main-buy-actions a {
            height: 40px !important;
            padding-top: 0.45rem !important;
            padding-bottom: 0.45rem !important;
            font-size: 0.8125rem !important;
            border-radius: 0.5rem !important;
        }
    </style>
    
    @stack('styles')
</head>
<body class="antialiased bg-[#FAF8F5] dark:bg-[#161210] text-espresso-900 dark:text-[#F7F4EE] selection:bg-gold selection:text-white flex flex-col min-h-screen transition-colors duration-300">
    
    <!-- Main Navigation Bar -->
    <x-user.components.navbar />

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <x-user.components.footer />

    <!-- Slide-over Shopping Bag Drawer (Zero-FOUC Glitch Protected) -->
    <div 
        x-data 
        x-show="$store.cart.isOpen" 
        x-cloak 
        x-effect="if ($store.cart.isOpen) { setTimeout(() => window.refreshLucideIcons && window.refreshLucideIcons(), 50); }"
        style="display: none;"
        class="fixed inset-0 z-50 overflow-hidden" 
        role="dialog" 
        aria-modal="true"
        aria-labelledby="cart-drawer-title"
    >
        <!-- Background Backdrop -->
        <div 
            x-show="$store.cart.isOpen" 
            x-cloak
            x-transition:enter="ease-in-out duration-400"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in-out duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="$store.cart.isOpen = false" 
            class="fixed inset-0 bg-espresso-950/70 backdrop-blur-xs transition-opacity"
        ></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-6 sm:pl-10" x-show="$store.cart.isOpen" x-cloak style="display: none;">
            <div 
                x-show="$store.cart.isOpen" 
                x-cloak
                x-transition:enter="transform transition ease-out duration-300 sm:duration-400"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-250 sm:duration-300"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="w-screen max-w-md bg-white dark:bg-[#161210] shadow-2xl flex flex-col h-full border-l border-ivory-300 dark:border-white/10"
            >
                <!-- Minimal Luxury Drawer Header -->
                <div class="px-6 py-5 bg-white dark:bg-[#161210] border-b border-ivory-200 dark:border-white/10 flex items-center justify-between flex-shrink-0">
                    <div class="flex items-baseline gap-2">
                        <h2 id="cart-drawer-title" class="font-serif text-lg font-semibold text-espresso-950 dark:text-ivory tracking-tight">
                            Shopping Bag
                        </h2>
                        <span class="text-xs text-muted dark:text-ivory-400 font-medium" x-text="'(' + $store.cart.count + ')'"></span>
                    </div>
                    <button 
                        type="button" 
                        @click="$store.cart.isOpen = false" 
                        class="w-8 h-8 rounded-full hover:bg-ivory-100 dark:hover:bg-white/10 text-muted hover:text-espresso-950 dark:text-ivory-400 dark:hover:text-ivory flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                        aria-label="Close cart"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>

                <!-- Sleek Free Delivery Bar -->
                @php
                    $freeShippingThreshold = (int) \App\Models\StoreSetting::get('free_shipping_threshold', 5000);
                @endphp
                <div class="px-6 py-2.5 bg-ivory-50/80 dark:bg-white/[0.03] border-b border-ivory-200/80 dark:border-white/10 flex-shrink-0" x-data="{ threshold: {{ $freeShippingThreshold }} }">
                    <template x-if="threshold <= 0 || $store.cart.subtotal >= threshold">
                        <div class="flex items-center gap-2 text-[11px] text-emerald-700 dark:text-emerald-400 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 flex-shrink-0"></span>
                            <span>Free nationwide delivery unlocked</span>
                        </div>
                    </template>
                    <template x-if="threshold > 0 && $store.cart.subtotal > 0 && $store.cart.subtotal < threshold">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-[11px] text-espresso-800 dark:text-ivory-200">
                                <span>Add <strong class="font-semibold">PKR <span x-text="(threshold - $store.cart.subtotal).toLocaleString()"></span></strong> for free delivery</span>
                                <span class="text-muted tabular-nums" x-text="Math.min(100, Math.round(($store.cart.subtotal / threshold) * 100)) + '%'"></span>
                            </div>
                            <div class="w-full h-1 rounded-full bg-ivory-200 dark:bg-white/10 overflow-hidden">
                                <div class="h-full bg-espresso-900 dark:bg-gold rounded-full transition-all duration-500" :style="'width: ' + Math.min(100, Math.round(($store.cart.subtotal / threshold) * 100)) + '%'"></div>
                            </div>
                        </div>
                    </template>
                    <template x-if="threshold > 0 && $store.cart.subtotal === 0">
                        <div class="flex items-center gap-2 text-[11px] text-muted dark:text-ivory-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold flex-shrink-0"></span>
                            <span>Free delivery on orders over PKR {{ number_format($freeShippingThreshold) }}</span>
                        </div>
                    </template>
                </div>

                <!-- Cart Items List -->
                <div class="flex-1 overflow-y-auto overflow-x-hidden px-6 divide-y divide-ivory-200/70 dark:divide-white/10 scrollbar-thin bg-white dark:bg-[#161210]">
                    
                    <!-- Empty State -->
                    <template x-if="$store.cart.items.length === 0">
                        <div class="py-20 text-center px-4">
                            <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-ivory-100 dark:bg-white/5 flex items-center justify-center text-muted">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                            </div>
                            <h3 class="font-serif text-base font-semibold text-espresso-950 dark:text-ivory mb-1">Your bag is empty</h3>
                            <p class="text-xs text-muted dark:text-ivory-400 max-w-[230px] mx-auto mb-6 leading-relaxed">
                                Explore handcrafted full-grain leather bags, wallets, and belts.
                            </p>
                            <a 
                                href="{{ route('shop') }}" 
                                @click="$store.cart.isOpen = false" 
                                class="inline-flex items-center justify-center px-6 py-2.5 bg-espresso-950 dark:bg-ivory text-ivory dark:text-espresso-950 text-[11px] uppercase tracking-[0.15em] font-semibold rounded-lg hover:opacity-90 transition-opacity"
                            >
                                Explore Collection
                            </a>
                        </div>
                    </template>

                    <!-- Clean Minimalist Item Rows -->
                    <template x-for="item in $store.cart.items" :key="item.key">
                        <div class="py-4 flex items-start gap-4">
                            
                            <!-- Thumbnail -->
                            <img 
                                :src="item.image" 
                                :alt="item.name" 
                                class="rounded-lg bg-ivory-50 dark:bg-[#1E1815] border border-ivory-200 dark:border-white/10 flex-shrink-0"
                                style="width: 72px; height: 84px; min-width: 72px; object-fit: cover;"
                            >

                            <!-- Details -->
                            <div class="flex-1 min-w-0 flex flex-col justify-between min-h-[84px]">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="text-[13px] font-semibold text-espresso-950 dark:text-ivory leading-snug line-clamp-2" x-text="item.name"></h4>
                                        <button 
                                            type="button" 
                                            @click="$store.cart.removeItem(item.key)" 
                                            class="text-muted hover:text-red-500 p-1 -mr-1 -mt-0.5 transition-colors flex-shrink-0 cursor-pointer"
                                            aria-label="Remove item"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </button>
                                    </div>

                                    <!-- Variant & Engraving -->
                                    <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[11px] text-muted dark:text-ivory-400" x-show="item.variant || item.engraved_name">
                                        <span x-show="item.variant" x-text="item.variant"></span>
                                        <span x-show="item.variant && item.engraved_name">·</span>
                                        <span class="text-amber-800 dark:text-amber-300 font-medium" x-show="item.engraved_name">
                                            Engraved: <strong x-text="item.engraved_name"></strong>
                                        </span>
                                    </div>
                                </div>

                                <!-- Bottom Row: Qty + Price -->
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="inline-flex items-center h-7 rounded-md border border-ivory-300 dark:border-white/15 bg-ivory-50/70 dark:bg-white/5">
                                        <button 
                                            type="button" 
                                            @click="$store.cart.updateQuantity(item.key, item.quantity - 1)" 
                                            class="w-7 h-full flex items-center justify-center text-espresso-800 dark:text-ivory-200 hover:text-espresso-950 disabled:opacity-35 cursor-pointer"
                                            :disabled="item.quantity <= 1"
                                            aria-label="Decrease quantity"
                                        >
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                        </button>
                                        <span class="w-6 text-center text-xs font-semibold text-espresso-950 dark:text-ivory tabular-nums" x-text="item.quantity"></span>
                                        <button 
                                            type="button" 
                                            @click="$store.cart.updateQuantity(item.key, item.quantity + 1)" 
                                            class="w-7 h-full flex items-center justify-center text-espresso-800 dark:text-ivory-200 hover:text-espresso-950 cursor-pointer"
                                            aria-label="Increase quantity"
                                        >
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                        </button>
                                    </div>
                                    <span class="text-sm font-semibold text-espresso-950 dark:text-ivory tabular-nums" x-text="'PKR ' + (item.price * item.quantity).toLocaleString()"></span>
                                </div>
                            </div>

                        </div>
                    </template>

                </div>

                <!-- Clean Compact Footer -->
                <div x-show="$store.cart.items.length > 0" class="px-6 py-5 bg-ivory-50/80 dark:bg-[#120E0C] border-t border-ivory-200 dark:border-white/10 space-y-4 flex-shrink-0">
                    
                    <div class="space-y-1.5 text-xs">
                        <div class="flex justify-between text-muted dark:text-ivory-400">
                            <span>Subtotal</span>
                            <span class="font-medium text-espresso-950 dark:text-ivory tabular-nums">PKR <span x-text="$store.cart.subtotal.toLocaleString()"></span></span>
                        </div>
                        <div class="flex justify-between text-muted dark:text-ivory-400">
                            <span>Shipping (Pakistan)</span>
                            <span class="font-semibold tabular-nums" :class="$store.cart.shipping === 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-espresso-950 dark:text-ivory'" x-text="$store.cart.shipping === 0 ? 'Free' : 'PKR ' + $store.cart.shipping"></span>
                        </div>
                        <div class="pt-2.5 mt-1 border-t border-ivory-200 dark:border-white/10 flex items-baseline justify-between">
                            <span class="text-sm font-semibold text-espresso-950 dark:text-ivory">Total</span>
                            <span class="text-base font-bold text-espresso-950 dark:text-ivory tabular-nums">PKR <span x-text="$store.cart.total.toLocaleString()"></span></span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <a 
                            href="{{ route('checkout') }}" 
                            @click="$store.cart.isOpen = false" 
                            class="w-full py-3 px-4 text-xs uppercase tracking-[0.15em] font-semibold rounded-lg text-center transition-colors flex items-center justify-center gap-2"
                            style="background: #1C1410; color: #FFFFFF;"
                        >
                            <span>Checkout</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                        <a 
                            href="{{ route('cart') }}" 
                            @click="$store.cart.isOpen = false" 
                            class="w-full py-1.5 text-center block text-[11px] font-medium text-muted hover:text-espresso-950 dark:text-ivory-400 dark:hover:text-ivory transition-colors"
                        >
                            View full bag
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Global Toast Alert -->
    <div 
        x-data 
        x-show="$store.toast.visible" 
        x-cloak
        style="display: none;"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-3"
        class="fixed top-6 right-6 z-50 max-w-sm w-full bg-espresso-950 text-ivory px-4 py-3 rounded-lg shadow-2xl border border-gold/40 flex items-center justify-between gap-3"
        role="alert"
    >
        <div class="flex items-center gap-3">
            <template x-if="$store.toast.type === 'success'">
                <div class="w-7 h-7 rounded-full bg-gold/20 flex items-center justify-center text-gold flex-shrink-0">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </div>
            </template>
            <template x-if="$store.toast.type === 'info'">
                <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center text-ivory flex-shrink-0">
                    <i data-lucide="check" class="w-4 h-4 text-gold"></i>
                </div>
            </template>
            <p class="text-xs font-medium text-ivory-200" x-text="$store.toast.message"></p>
        </div>
        <button 
            type="button" 
            @click="$store.toast.hide()" 
            class="text-ivory-400 hover:text-white"
            aria-label="Dismiss notification"
        >
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>

    <!-- ================= FLOATING WHATSAPP CONCIERGE BUTTON (Hidden on Hero, Shown After Scroll) ================= -->
    <a 
        x-data="{ showWa: {{ request()->routeIs('home') ? 'false' : 'true' }} }"
        @scroll.window="showWa = {{ request()->routeIs('home') ? 'window.scrollY > 520' : 'true' }}"
        x-show="showWa"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        href="https://wa.me/923214700545?text={{ urlencode('Assalam-o-Alaikum By Zunash Concierge! I would like assistance with an inquiry or order.') }}" 
        target="_blank" 
        rel="noopener noreferrer" 
        class="fixed bottom-6 right-6 z-40 group flex items-center gap-2.5 p-3.5 sm:px-4 sm:py-3 bg-[#075E54] hover:bg-[#128C7E] text-white rounded-full shadow-2xl hover:shadow-[#075E54]/40 hover:scale-105 transition-all duration-300 no-print print:hidden"
        aria-label="Chat with By Zunash Concierge on WhatsApp"
        title="Chat on WhatsApp (+92 321 4700545)"
    >
        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
        <span class="hidden sm:inline-block text-xs font-bold uppercase tracking-wider">WhatsApp</span>
        <span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-white rounded-full flex items-center justify-center shadow-xs">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
        </span>
    </a>

    <!-- Smooth Auto-Scroll & Viewport Management -->
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        window.addEventListener('pageshow', function() {
            if (!window.location.hash) {
                window.scrollTo(0, 0);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
