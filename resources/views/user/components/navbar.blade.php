<header 
    x-data="{ 
        mobileMenuOpen: false, 
        searchOpen: false, 
        searchQuery: '',
        searchLoading: false,
        searchResults: { products: [], categories: [], total: 0 },
        searchTimer: null,
        onSearchInput() {
            if (this.searchQuery.trim().length < 1) {
                this.searchResults = { products: [], categories: [], total: 0 };
                return;
            }
            this.searchLoading = true;
            clearTimeout(this.searchTimer);
            this.searchTimer = setTimeout(() => {
                fetch('{{ route('search.live') }}?q=' + encodeURIComponent(this.searchQuery))
                    .then(res => res.json())
                    .then(data => {
                        this.searchResults = data;
                        this.searchLoading = false;
                        this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                    })
                    .catch(() => { this.searchLoading = false; });
            }, 200);
        },
        applyPopular(term) {
            this.searchQuery = term;
            this.onSearchInput();
        },
        collectionsOpen: false,
        mobileCollectionsOpen: true,
        hoverTimer: null,
        openCollections() {
            if (this.hoverTimer) clearTimeout(this.hoverTimer);
            this.collectionsOpen = true;
        },
        closeCollections() {
            if (this.hoverTimer) clearTimeout(this.hoverTimer);
            this.hoverTimer = setTimeout(() => {
                this.collectionsOpen = false;
            }, 300);
        },
        toggleCollections() {
            if (this.hoverTimer) clearTimeout(this.hoverTimer);
            this.collectionsOpen = !this.collectionsOpen;
        },
        isScrolled: false,
        isHome: {{ request()->routeIs('home') ? 'true' : 'false' }}
    }" 
    @scroll.window="isScrolled = (window.pageYOffset > 25)"
    class="transition-all duration-300 w-full inset-x-0 z-40 no-print print:hidden border-0"
    style="border-bottom: none;"
    :class="{
        'fixed top-0 left-0 right-0': isHome,
        'sticky top-0 left-0 right-0': !isHome,
        'bg-gradient-to-b from-black/65 via-black/25 to-transparent dark:from-[#161210]/85 dark:via-[#161210]/40 dark:to-transparent text-white border-0 shadow-none': isHome && !isScrolled,
        'bg-white/95 dark:bg-[#161210]/95 backdrop-blur-md shadow-sm border-0 text-espresso-900 dark:text-[#F7F4EE]': !isHome || isScrolled
    }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative bg-transparent" @click.outside="collectionsOpen = false">
        <div class="flex items-center justify-between gap-3 xl:gap-6 h-16 lg:h-20 transition-all duration-200">
            
            <!-- Mobile Left Controls: Back Button on inner pages + Menu Toggle -->
            <div class="flex items-center gap-1 lg:hidden">
                @if(!request()->routeIs('home'))
                    <button 
                        type="button" 
                        onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ route('home') }}'"
                        class="w-10 h-10 rounded-full hover:text-gold-600 transition-colors focus:outline-none flex items-center justify-center cursor-pointer"
                        :class="(isHome && !isScrolled) ? 'text-white hover:bg-white/15' : 'text-espresso-900 dark:text-ivory-200 hover:bg-ivory-100 dark:hover:bg-white/5'"
                        aria-label="Go back to previous page"
                        title="Back"
                    >
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </button>
                @endif
                <button 
                    type="button" 
                    @click="mobileMenuOpen = !mobileMenuOpen" 
                    class="w-10 h-10 rounded-full flex items-center justify-center focus:outline-none transition-colors cursor-pointer"
                    :class="(isHome && !isScrolled) ? 'text-white hover:text-gold-300 hover:bg-white/15' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 hover:bg-ivory-100 dark:hover:bg-white/5'"
                    aria-label="Toggle navigation menu"
                >
                    <i data-lucide="menu" x-show="!mobileMenuOpen" class="w-5 h-5"></i>
                    <i data-lucide="x" x-show="mobileMenuOpen" x-cloak class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Brand Logo (User's Real By Zunash Logo — Cleanly Adapted for Dark Hero & Light/Dark Navbar) -->
            <div class="flex-shrink-0 flex items-center py-2">
                <a href="{{ route('home') }}" class="group inline-flex items-center transition-all duration-300 hover:opacity-95 focus:outline-none" aria-label="By Zunash Luxury Leather Home">
                    <!-- Radiant Gold Logo: Shown on Dark Transparent Hero OR in Dark Mode -->
                    <img 
                        src="{{ asset('images/logo-transparent.png') }}" 
                        alt="By Zunash Luxury Leather" 
                        class="h-12 sm:h-13 lg:h-14 w-auto max-w-[200px] sm:max-w-[230px] object-contain transition-transform duration-300 group-hover:scale-[1.03] drop-shadow-[0_2px_10px_rgba(0,0,0,0.6)]"
                        :class="(isHome && !isScrolled) ? 'block' : 'hidden dark:block'"
                        loading="eager"
                    >
                    <!-- Deep Bronze-Gold Logo: Shown on White Scrolled Navbar in Light Mode -->
                    <img 
                        src="{{ asset('images/logo-dark-bg.png') }}" 
                        alt="By Zunash Luxury Leather" 
                        class="h-12 sm:h-13 lg:h-14 w-auto max-w-[200px] sm:max-w-[230px] object-contain transition-transform duration-300 group-hover:scale-[1.03]"
                        :class="(isHome && !isScrolled) ? 'hidden' : 'block dark:hidden'"
                        loading="eager"
                    >
                </a>
            </div>

            <!-- Desktop Navigation Links (Clean MEN & WOMEN Mega-Dropdowns like Mehaaj) -->
            @php
                $navCategories = \App\Models\Category::with([
                    'subcategories' => function($q) {
                        $q->withCount('products')->orderBy('name');
                    },
                    'products' => function($q) {
                        $q->orderByDesc('is_bestseller')->latest()->take(1);
                    }
                ])->withCount('products')->orderBy('sort_order')->orderBy('id')->get();

                $menSlugs = ['leather-belts', 'belts', 'wallets', 'travel-duffles', 'accessories'];
                $womenSlugs = ['handbags', 'cowhide-edit', 'accessories', 'travel-duffles'];

                $menCats = $navCategories->filter(fn($c) => in_array($c->slug, $menSlugs))->values();
                $womenCats = $navCategories->filter(fn($c) => in_array($c->slug, $womenSlugs))->values();

                if ($menCats->isEmpty()) { $menCats = $navCategories->take(3); }
                if ($womenCats->isEmpty()) { $womenCats = $navCategories->slice(2, 3); }

                $menFeatured = $menCats->flatMap->products->first();
                $womenFeatured = $womenCats->flatMap->products->first();

                $navGroups = [
                    [
                        'label' => 'Men',
                        'url' => route('category', $menCats->first()?->slug ?? 'leather-belts'),
                        'active' => in_array(request()->segment(2), $menSlugs) || in_array(request('category'), $menSlugs),
                        'cats' => $menCats,
                        'featured' => $menFeatured,
                        'count' => $menCats->sum('products_count'),
                        'tagline' => 'Full-grain belts, slim wallets & travel essentials handcrafted in Lahore.',
                    ],
                    [
                        'label' => 'Women',
                        'url' => route('category', $womenCats->first()?->slug ?? 'handbags'),
                        'active' => in_array(request()->segment(2), $womenSlugs) || in_array(request('category'), $womenSlugs),
                        'cats' => $womenCats,
                        'featured' => $womenFeatured,
                        'count' => $womenCats->sum('products_count'),
                        'tagline' => 'Structured leather handbags, totes & signature cowhide editions.',
                    ],
                ];
            @endphp
            <nav class="hidden lg:flex items-center gap-6 xl:gap-7 whitespace-nowrap">
                @foreach($navGroups as $grp)
                    <div
                        x-data="{ open: false }"
                        @mouseenter="open = true"
                        @mouseleave="open = false"
                        class="relative"
                    >
                        <a
                            href="{{ $grp['url'] }}"
                            class="text-sm xl:text-[15px] uppercase tracking-[0.14em] font-medium py-5 inline-flex items-center gap-1 transition-colors duration-200"
                            :class="(isHome && !isScrolled)
                                ? '{{ $grp['active'] ? 'text-[#F0C978] font-semibold drop-shadow-sm' : 'text-white/95 hover:text-[#F0C978] drop-shadow-sm' }}'
                                : '{{ $grp['active'] ? 'text-gold-600 dark:text-gold-400 font-semibold' : 'text-espresso-800 dark:text-ivory-200 hover:text-espresso-950 dark:hover:text-[#F0C978]' }}'"
                        >
                            <span>{{ $grp['label'] }}</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </a>

                        @php
                            $featuredProd = $grp['featured'];
                            $featuredImg = $featuredProd && !empty($featuredProd->image)
                                ? asset(ltrim($featuredProd->image, '/'))
                                : asset('images/brand/artisan-craft.jpg');
                            $featuredTitle = $featuredProd ? $featuredProd->name : ($grp['label'] . "'s Signature Edit");
                            $featuredSub = $featuredProd && !empty($featuredProd->short_description)
                                ? strip_tags($featuredProd->short_description)
                                : $grp['tagline'];
                            $featuredUrl = $featuredProd ? route('product.details', $featuredProd->slug) : $grp['url'];
                        @endphp
                        <div
                            x-show="open"
                            x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                            class="absolute left-0 top-full rounded-2xl shadow-2xl border overflow-hidden z-50 whitespace-normal"
                            style="width: 680px; max-width: 92vw; background: #FCF9F4; border-color: #E5DDD0; color: #1A0408;"
                        >
                            <div style="display: grid; grid-template-columns: 1.35fr 1fr;">
                                <!-- Left Column: Explore Categories -->
                                <div class="p-6" style="min-width: 0;">
                                    <div class="text-[11px] uppercase tracking-[0.18em] font-semibold mb-4" style="color: #8C7A6B;">
                                        Explore {{ $grp['label'] }}'s Collection
                                    </div>
                                    <div class="divide-y" style="border-color: #ECE5DA;">
                                        @foreach($grp['cats'] as $catItem)
                                            @php
                                                $catThumb = !empty($catItem->image) ? asset(ltrim($catItem->image, '/')) : asset('images/brand/artisan-craft.jpg');
                                            @endphp
                                            <a
                                                href="{{ route('category', $catItem->slug) }}"
                                                class="group/item flex items-center gap-3.5 py-3 px-2 -mx-2 rounded-xl hover:bg-[#F3ECE1]/70 transition-all duration-200"
                                                style="color: #1A0408;"
                                            >
                                                <div class="rounded-xl overflow-hidden shrink-0 border border-stone-200 bg-stone-100" style="width: 50px; height: 50px;">
                                                    <img
                                                        src="{{ $catThumb }}"
                                                        alt="{{ $catItem->name }}"
                                                        class="w-full h-full object-cover transition-transform duration-500 group-hover/item:scale-110"
                                                    >
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="font-semibold leading-snug truncate" style="font-size: 15px; color: #1A0408;">
                                                        {{ $catItem->name }}
                                                    </div>
                                                    <div class="text-xs truncate mt-0.5" style="color: #6E6259;">
                                                        {{ $catItem->tagline ? \Illuminate\Support\Str::limit($catItem->tagline, 34) : 'Handcrafted Full-Grain Leather' }} ({{ $catItem->products_count }} {{ \Illuminate\Support\Str::plural('item', $catItem->products_count) }})
                                                    </div>
                                                </div>
                                                <i data-lucide="arrow-right" class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover/item:translate-x-1" style="color: #8C6D46;"></i>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Right Column: Atelier Favorite -->
                                <div class="p-6 border-l flex flex-col justify-between" style="min-width: 0; border-color: #ECE5DA; background: #FAF6EE;">
                                    <div>
                                        <div class="text-[11px] uppercase tracking-[0.18em] font-semibold mb-4" style="color: #8C7A6B;">
                                            Atelier Favorite
                                        </div>
                                        <a href="{{ $featuredUrl }}" class="group/feat block">
                                            <div class="rounded-xl overflow-hidden bg-stone-200 mb-3.5 border border-stone-200/80" style="width: 100%; height: 185px;">
                                                <img
                                                    src="{{ $featuredImg }}"
                                                    alt="{{ $featuredTitle }}"
                                                    class="w-full h-full object-cover transition-transform duration-500 group-hover/feat:scale-105"
                                                >
                                            </div>
                                            <div class="font-semibold leading-snug mb-1" style="font-size: 15px; color: #1A0408;">
                                                {{ $featuredTitle }}
                                            </div>
                                            <p class="text-xs leading-relaxed line-clamp-2 mb-3" style="color: #6E6259;">
                                                {{ $featuredSub }}
                                            </p>
                                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold" style="color: #7A542E;">
                                                <span>Shop the Collection</span>
                                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover/feat:translate-x-1"></i>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Full-Width Warm Sand Footer -->
                            <div class="px-6 py-3.5 border-t text-center" style="border-color: #ECE5DA; background: #F3ECE1;">
                                <a
                                    href="{{ $grp['url'] }}"
                                    class="inline-flex items-center justify-center gap-2 text-xs font-semibold tracking-wide group/all"
                                    style="color: #5C3A21;"
                                >
                                    <span>Explore All {{ $grp['label'] }}'s Handcrafted Creations ({{ $grp['count'] }} {{ \Illuminate\Support\Str::plural('Item', $grp['count']) }})</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform duration-200 group-hover/all:translate-x-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <a 
                    href="{{ route('shop') }}" 
                    class="text-sm xl:text-[15px] uppercase tracking-[0.14em] font-medium py-1.5 transition-colors duration-200"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('shop') && !request()->has('subcategory') ? 'text-[#F0C978] font-semibold drop-shadow-sm' : 'text-white/95 hover:text-[#F0C978] drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('shop') && !request()->has('subcategory') ? 'text-gold-600 dark:text-gold-400 font-semibold' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    Shop All
                </a>

                <a 
                    href="{{ route('deals') }}" 
                    class="text-sm xl:text-[15px] uppercase tracking-[0.14em] font-medium py-1.5 transition-colors duration-200"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('deals*') ? 'text-[#F0C978] font-semibold drop-shadow-sm' : 'text-white/95 hover:text-[#F0C978] drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('deals*') ? 'text-gold-600 dark:text-gold-400 font-semibold' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    Deals
                </a>

                <a 
                    href="{{ route('about') }}" 
                    class="text-sm xl:text-[15px] uppercase tracking-[0.14em] font-medium py-1.5 transition-colors duration-200"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('about') ? 'text-[#F0C978] font-semibold drop-shadow-sm' : 'text-white/95 hover:text-[#F0C978] drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('about') ? 'text-gold-600 dark:text-gold-400 font-semibold' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    Our Story
                </a>

                <a 
                    href="{{ route('contact') }}" 
                    class="text-sm xl:text-[15px] uppercase tracking-[0.14em] font-medium py-1.5 transition-colors duration-200"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('contact') ? 'text-[#F0C978] font-semibold drop-shadow-sm' : 'text-white/95 hover:text-[#F0C978] drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('contact') ? 'text-gold-600 dark:text-gold-400 font-semibold' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    Contact
                </a>

                <a 
                    href="{{ route('track-order') }}" 
                    class="text-sm xl:text-[15px] uppercase tracking-[0.14em] font-medium py-1.5 transition-colors duration-200"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('track-order') ? 'text-[#F0C978] font-semibold drop-shadow-sm' : 'text-white/95 hover:text-[#F0C978] drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('track-order') ? 'text-gold-600 dark:text-gold-400 font-semibold' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    Track Order
                </a>
            </nav>

            <!-- Right Action Icons (Clean Frosted Luxury Pill on Hero, Minimal on Scroll) -->
            <div 
                class="flex items-center gap-0.5 sm:gap-1 transition-all duration-300"
                :class="(isHome && !isScrolled) ? 'rounded-full px-2 py-1 backdrop-blur-md border border-white/15 shadow-lg' : ''"
                :style="(isHome && !isScrolled) ? 'background: rgba(18, 12, 9, 0.50);' : ''"
            >
                
                <!-- Search Button -->
                <button 
                    type="button" 
                    @click="searchOpen = !searchOpen" 
                    class="w-9 h-9 rounded-full flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                    :class="(isHome && !isScrolled) ? 'text-white/95 hover:text-[#F0C978] hover:bg-white/10' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/10'"
                    aria-label="Search catalog"
                    title="Search"
                >
                    <i data-lucide="search" class="w-[18px] h-[18px]"></i>
                </button>

                <!-- Wishlist Icon with Dynamic Badge (Desktop & Tablet only; in mobile drawer) -->
                <a 
                    href="{{ route('wishlist') }}" 
                    class="relative w-9 h-9 rounded-full hidden md:flex items-center justify-center transition-colors focus:outline-none"
                    :class="(isHome && !isScrolled) ? 'text-white/95 hover:text-[#F0C978] hover:bg-white/10' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/10'"
                    aria-label="Wishlist"
                    title="Wishlist"
                >
                    <i data-lucide="heart" class="w-[18px] h-[18px]"></i>
                    <span 
                        x-show="$store.wishlist.count > 0" 
                        x-text="$store.wishlist.count" 
                        x-cloak
                        class="absolute inline-flex items-center justify-center px-1 text-[10px] font-bold text-white bg-chocolate-700 rounded-full shadow-sm"
                        style="top: 1px; right: 1px; min-width: 17px; height: 17px; line-height: 1;"
                    ></span>
                </a>

                <!-- Shopping Bag Button with Dynamic Badge (Mobile & Desktop Core Conversion) -->
                <button 
                    type="button" 
                    @click="$store.cart.isOpen = true" 
                    class="relative w-9 h-9 rounded-full flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                    :class="(isHome && !isScrolled) ? 'text-white/95 hover:text-[#F0C978] hover:bg-white/10' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/10'"
                    aria-label="Shopping Bag"
                    title="Shopping Bag"
                >
                    <i data-lucide="shopping-bag" class="w-[18px] h-[18px]"></i>
                    <span 
                        x-show="$store.cart.count > 0" 
                        x-text="$store.cart.count" 
                        x-cloak
                        class="absolute inline-flex items-center justify-center px-1 text-[10px] font-bold rounded-full shadow-sm"
                        style="top: 1px; right: 1px; min-width: 17px; height: 17px; line-height: 1; background-color: #E5C287; color: #180205;"
                    ></span>
                </button>

                <!-- Subtle Vertical Divider (Desktop & Tablet) -->
                <span 
                    class="hidden md:block w-px h-4 mx-1"
                    :class="(isHome && !isScrolled) ? 'bg-white/20' : 'bg-stone-200 dark:bg-white/15'"
                ></span>

                <!-- Theme Switcher Button (Desktop & Tablet only; mobile has it inside drawer header) -->
                <button 
                    type="button" 
                    @click="$store.theme.toggle()" 
                    class="w-9 h-9 rounded-full hidden md:flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                    :class="(isHome && !isScrolled) ? 'text-white/95 hover:text-[#F0C978] hover:bg-white/10' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/10'"
                    aria-label="Toggle light or dark theme"
                    :aria-label="$store.theme.current === 'dark' ? 'Switch to Light Theme' : 'Switch to Dark Atelier Theme'"
                    :title="$store.theme.current === 'dark' ? 'Switch to Light Theme' : 'Switch to Dark Atelier Theme'"
                >
                    <span x-show="$store.theme.current === 'dark'" x-cloak>
                        <i data-lucide="sun" class="w-[18px] h-[18px] text-gold"></i>
                    </span>
                    <span x-show="$store.theme.current === 'light'" x-cloak>
                        <i data-lucide="moon" class="w-[18px] h-[18px]" :class="(isHome && !isScrolled) ? 'text-white/95' : 'text-espresso-900'"></i>
                    </span>
                </button>

            </div>
        </div>
    </div>

    <!-- Search Overlay Bar with Live Instant Autocomplete Dropdown -->
    <div 
        x-show="searchOpen" 
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="bg-ivory-50 dark:bg-[#1E1815] border-t border-b border-ivory-300 dark:border-white/10 py-4 px-4 sm:px-6 shadow-md relative z-50"
    >
        <div class="max-w-3xl mx-auto relative">
            <form action="{{ route('search') }}" method="GET" class="relative flex items-center">
                <i data-lucide="search" class="absolute left-4 w-5 h-5 text-muted pointer-events-none"></i>
                <input 
                    type="search" 
                    name="q" 
                    x-model="searchQuery" 
                    @input="onSearchInput()"
                    aria-label="Search fine leather catalog"
                    placeholder="Search fine leather belts, wallets, handbags, and accessories..." 
                    class="w-full pl-12 pr-28 py-3.5 bg-white dark:bg-[#161210] border border-ivory-300 dark:border-white/10 rounded-xl text-sm text-espresso-900 dark:text-ivory-100 placeholder-muted focus:outline-none focus:ring-2 focus:ring-gold/60 focus:border-gold shadow-xs"
                    autofocus
                    autocomplete="off"
                >
                <div class="absolute right-2 flex items-center space-x-1.5">
                    <!-- Loading Indicator -->
                    <div x-show="searchLoading" class="mr-1 text-gold-600" x-cloak>
                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </div>

                    <button 
                        type="submit" 
                        class="px-4 py-1.5 bg-espresso hover:bg-chocolate-800 text-ivory text-xs uppercase tracking-wider font-semibold rounded-lg shadow-sm transition-all"
                    >
                        Search
                    </button>
                    <button 
                        type="button" 
                        @click="searchOpen = false" 
                        class="p-2 text-muted hover:text-espresso-900 dark:hover:text-white transition-colors"
                        aria-label="Close search"
                    >
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>

            <!-- Popular Suggestions Pills -->
            <div class="mt-2.5 flex items-center gap-2 text-xs text-muted flex-wrap">
                <span class="font-medium text-espresso-800 dark:text-ivory-200">Popular:</span>
                <button type="button" @click="applyPopular('Leather Belts')" class="hover:text-gold-600 dark:hover:text-gold underline underline-offset-2">Leather Belts</button>
                <span>•</span>
                <button type="button" @click="applyPopular('Reversible Belt')" class="hover:text-gold-600 dark:hover:text-gold underline underline-offset-2">Reversible Belts</button>
                <span>•</span>
                <button type="button" @click="applyPopular('Wallets')" class="hover:text-gold-600 dark:hover:text-gold underline underline-offset-2">Wallets</button>
                <span>•</span>
                <button type="button" @click="applyPopular('Handbags')" class="hover:text-gold-600 dark:hover:text-gold underline underline-offset-2">Handbags</button>
            </div>

            <!-- Instant Live Results Floating Card -->
            <div 
                x-show="searchQuery.trim().length >= 1" 
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="absolute left-0 right-0 top-full mt-2 bg-white dark:bg-[#1A1412] rounded-2xl shadow-2xl border border-ivory-300 dark:border-white/10 overflow-hidden z-50 max-h-[70vh] overflow-y-auto scrollbar-thin divide-y divide-ivory-200 dark:divide-white/5"
            >
                <!-- If No Matches -->
                <div x-show="!searchLoading && searchResults.total === 0" class="p-8 text-center">
                    <div class="w-12 h-12 rounded-full bg-ivory-100 dark:bg-[#251D18] text-muted mx-auto flex items-center justify-center mb-2.5">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-serif font-bold text-sm text-espresso-950 dark:text-white">No creations found matching "<span x-text="searchQuery"></span>"</h4>
                    <p class="text-xs text-muted mt-1">Try searching by leather type, collection name, or SKU.</p>
                </div>

                <!-- Matched Products -->
                <div x-show="searchResults.products && searchResults.products.length > 0" class="p-3">
                    <div class="px-2 py-1 text-[10px] uppercase tracking-wider font-bold text-gold-700 dark:text-gold flex items-center justify-between">
                        <span>Handcrafted Creations</span>
                        <span class="text-muted font-normal" x-text="searchResults.products.length + ' matches'"></span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-1.5">
                        <template x-for="item in searchResults.products" :key="'sp-' + item.id">
                            <a 
                                :href="item.url" 
                                class="flex items-center gap-3 p-2 rounded-xl hover:bg-ivory-100 dark:hover:bg-[#251D18] transition-all group border border-transparent hover:border-ivory-300 dark:hover:border-white/10"
                            >
                                <div class="w-12 h-12 rounded-lg bg-ivory-50 dark:bg-black/30 overflow-hidden shrink-0 border border-ivory-200 dark:border-white/10 shadow-xs">
                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="text-[10px] text-gold-700 font-medium uppercase tracking-wider block" x-text="item.category"></span>
                                    <h5 class="text-xs font-serif font-bold text-espresso-950 dark:text-white truncate group-hover:text-gold-700 transition-colors" x-text="item.name"></h5>
                                    <span class="text-xs font-mono font-bold text-espresso-900 dark:text-ivory-100" x-text="item.price"></span>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                <!-- Matched Categories -->
                <div x-show="searchResults.categories && searchResults.categories.length > 0" class="p-3 bg-ivory-50/50 dark:bg-[#161210]/50">
                    <div class="px-2 py-0.5 text-[10px] uppercase tracking-wider font-bold text-gold-700 dark:text-gold">
                        Collections
                    </div>
                    <div class="flex items-center gap-2 flex-wrap mt-1.5">
                        <template x-for="cat in searchResults.categories" :key="'sc-' + cat.id">
                            <a 
                                :href="cat.url" 
                                class="px-3 py-1 rounded-full text-xs font-semibold bg-white dark:bg-[#251D18] border border-ivory-300 dark:border-white/10 text-espresso-900 dark:text-white hover:border-gold hover:text-gold-700 transition-colors inline-flex items-center gap-1.5"
                            >
                                <i data-lucide="folder" class="w-3 h-3 text-gold-600"></i>
                                <span x-text="cat.name"></span>
                            </a>
                        </template>
                    </div>
                </div>

                <!-- Full Search Page Link Footer -->
                <div class="p-2.5 bg-ivory-100/60 dark:bg-[#120E0C] text-center">
                    <a 
                        :href="'{{ route('search') }}?q=' + encodeURIComponent(searchQuery)" 
                        class="text-xs font-bold text-espresso-950 dark:text-gold hover:underline inline-flex items-center gap-1.5"
                    >
                        <span>View all matching creations in catalog</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

            </div>

        </div>
    </div>

    <!-- Mobile Navigation Drawer with Accordion Subcategories (Teleported to body to prevent sticky header clipping on scroll) -->
    <template x-teleport="body">
        <div 
            x-show="mobileMenuOpen" 
            x-cloak
            style="display: none;"
            class="lg:hidden fixed inset-0 z-[9999] flex"
        >
            <!-- Backdrop -->
            <div 
                x-show="mobileMenuOpen" 
                x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="mobileMenuOpen = false" 
                class="fixed inset-0 bg-espresso-950/70 backdrop-blur-xs"
            ></div>

            <!-- Drawer Content -->
            <div 
                x-show="mobileMenuOpen" 
                x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative max-w-xs w-full bg-white dark:bg-[#161210] h-full shadow-2xl flex flex-col justify-between py-6 px-6 z-10 overflow-y-auto"
            >
            <div>
                <!-- Drawer Header -->
                <div class="flex items-center justify-between pb-6 border-b border-ivory-200 dark:border-white/10">
                    <x-user.components.logo height="h-10" />
                    <div class="flex items-center gap-1">
                        <!-- Mobile Theme Toggle -->
                        <button 
                            type="button" 
                            @click="$store.theme.toggle()" 
                            class="p-2 text-espresso-800 dark:text-ivory-200 hover:text-gold rounded-full focus:outline-none"
                            aria-label="Toggle Theme"
                        >
                            <span x-show="$store.theme.current === 'dark'" x-cloak>
                                <i data-lucide="sun" class="w-5 h-5 text-gold"></i>
                            </span>
                            <span x-show="$store.theme.current === 'light'" x-cloak>
                                <i data-lucide="moon" class="w-5 h-5 text-espresso-800"></i>
                            </span>
                        </button>
                        <button 
                            type="button" 
                            @click="mobileMenuOpen = false" 
                            class="p-2 -mr-2 text-espresso-800 dark:text-ivory-200 hover:text-gold-600 focus:outline-none"
                            aria-label="Close menu"
                        >
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- Navigation Links List with Accordion -->
                <nav class="mt-6 space-y-3">
                    <a 
                        href="{{ route('home') }}" 
                        @click="mobileMenuOpen = false"
                        class="block text-sm font-medium tracking-wide uppercase py-1 {{ request()->routeIs('home') ? 'text-gold-600 font-semibold' : 'text-espresso-900 dark:text-ivory-100 hover:text-gold-600' }}"
                    >
                        Home
                    </a>

                    <!-- Mobile Collections Accordion -->
                    <div class="py-1 border-t border-b border-ivory-200 dark:border-white/10">
                        <button 
                            type="button" 
                            @click="mobileCollectionsOpen = !mobileCollectionsOpen"
                            class="w-full flex items-center justify-between py-2 text-sm font-bold tracking-wide uppercase text-espresso-950 dark:text-ivory-100 focus:outline-none"
                        >
                            <span>All Collections</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="mobileCollectionsOpen ? 'rotate-180 text-gold-600' : ''"></i>
                        </button>

                        <div x-show="mobileCollectionsOpen" class="pl-3 pr-1 py-2 space-y-4">
                            @forelse($navCategories as $cat)
                                <div>
                                    <div class="flex items-center justify-between text-xs font-bold text-espresso-900 dark:text-ivory uppercase font-serif pb-1">
                                        <a href="{{ route('category', $cat->slug) }}" @click="mobileMenuOpen = false" class="hover:text-gold-600">{{ $cat->name }}</a>
                                    </div>
                                    @if($cat->subcategories->isNotEmpty())
                                        <ul class="pl-2 space-y-1.5 text-xs text-muted dark:text-ivory-300">
                                            @foreach($cat->subcategories as $sub)
                                                <li>
                                                    <a href="{{ route('shop', ['category' => $cat->slug, 'subcategory' => $sub->slug]) }}" @click="mobileMenuOpen = false" class="hover:text-gold-600 block py-0.5">
                                                        {{ $sub->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @empty
                                <div class="text-xs text-muted py-2">
                                    <a href="{{ route('shop') }}" @click="mobileMenuOpen = false" class="hover:text-gold-600">Explore All Creations</a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <a 
                        href="{{ route('wishlist') }}" 
                        @click="mobileMenuOpen = false"
                        class="flex items-center justify-between text-sm font-medium tracking-wide uppercase py-1 text-espresso-900 dark:text-ivory-100 hover:text-gold-600"
                    >
                        <span class="flex items-center gap-2">
                            <i data-lucide="heart" class="w-4 h-4 text-gold"></i>
                            <span>Saved Pieces (Wishlist)</span>
                        </span>
                        <span x-show="$store.wishlist.count > 0" x-text="$store.wishlist.count" class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-gold/20 text-gold-700"></span>
                    </a>

                    <a 
                        href="{{ route('shop') }}" 
                        @click="mobileMenuOpen = false"
                        class="block text-sm font-medium tracking-wide uppercase py-1 {{ request()->routeIs('shop') ? 'text-gold-600 font-semibold' : 'text-espresso-900 hover:text-gold-600' }}"
                    >
                        Shop All Creations
                    </a>
                    <a 
                        href="{{ route('deals') }}" 
                        @click="mobileMenuOpen = false"
                        class="flex items-center justify-between text-sm font-medium tracking-wide uppercase py-1 {{ request()->routeIs('deals*') ? 'text-gold-600 font-semibold' : 'text-espresso-900 hover:text-gold-600' }}"
                    >
                        <span>Curated Deals & Sets</span>
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-gold/20 text-gold-700">Offers</span>
                    </a>
                    <a 
                        href="{{ route('about') }}" 
                        @click="mobileMenuOpen = false"
                        class="block text-sm font-medium tracking-wide uppercase py-1 text-espresso-900 hover:text-gold-600"
                    >
                        About By Zunash
                    </a>
                    <a 
                        href="{{ route('contact') }}" 
                        @click="mobileMenuOpen = false"
                        class="block text-sm font-medium tracking-wide uppercase py-1 text-espresso-900 hover:text-gold-600"
                    >
                        Client Care & Concierge
                    </a>
                    <a 
                        href="{{ route('track-order') }}" 
                        @click="mobileMenuOpen = false"
                        class="flex items-center gap-2 text-sm font-medium tracking-wide uppercase py-1 {{ request()->routeIs('track-order') ? 'text-gold-600 font-semibold' : 'text-espresso-900 dark:text-ivory-100 hover:text-gold-600' }}"
                    >
                        <i data-lucide="compass" class="w-4 h-4 text-tan-600"></i>
                        <span>Track Consignment</span>
                    </a>
                </nav>
            </div>

            <!-- Drawer Footer -->
            <div class="pt-6 border-t border-ivory-200">
                <div class="text-xs text-muted mb-2">
                    Nationwide Cash on Delivery Across Pakistan
                </div>
                <div class="text-[11px] text-muted-dark">
                    Crafted with pride & enduring elegance.
                </div>
            </div>
        </div>
    </template>
</header>
