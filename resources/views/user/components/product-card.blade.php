@props(['product'])

@php
    $p = is_array($product) ? $product : $product->toArray();
    $isOutOfStock = ($p['availability'] ?? '') === 'out_of_stock' || (isset($p['in_stock']) && !$p['in_stock']);
    $isOnDemand = ($p['availability'] ?? '') === 'on_demand';

    $primaryImg = !empty($p['image']) ? asset(ltrim($p['image'], '/')) : asset('images/brand/artisan-craft.jpg');
    $gallery = is_array($p['gallery'] ?? null) ? $p['gallery'] : [];
    $hoverImg = count($gallery) > 1 ? asset(ltrim($gallery[1], '/')) : null;

    $price = (float)($p['price'] ?? 0);
    $origPrice = !empty($p['original_price']) ? (float)$p['original_price'] : null;
    $discountPct = ($origPrice && $origPrice > $price) ? (int)round((($origPrice - $price) / $origPrice) * 100) : 0;

    $rating = (float)($p['rating'] ?? 5.0);
    $reviewsCount = (int)($p['reviews_count'] ?? 0);
    $colors = is_array($p['colors'] ?? null) ? $p['colors'] : [];
    $catName = strtoupper($p['category_name'] ?? ($p['category'] ?? 'COLLECTION'));
    $subName = !empty($p['subcategory_name']) ? strtoupper($p['subcategory_name']) : null;
@endphp

<div class="group bg-white dark:bg-[#1A1411] rounded-2xl border border-[#EAE2D6] dark:border-[#C5A16B]/20 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col h-full {{ $isOutOfStock ? 'opacity-95' : '' }}">
    
    <!-- Compact Square Product Photo -->
    <div class="relative aspect-square w-full overflow-hidden bg-[#F2EDE4] dark:bg-black/30">
        <a href="{{ route('product.details', $p['slug']) }}" class="block w-full h-full">
            <img
                src="{{ $primaryImg }}"
                alt="{{ $p['name'] }} — Handcrafted Full-Grain Leather by Zunash Pakistan"
                loading="lazy"
                decoding="async"
                class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105 {{ $isOutOfStock ? 'grayscale-[20%] opacity-85' : '' }}"
            >
            @if($hoverImg && !$isOutOfStock)
                <img
                    src="{{ $hoverImg }}"
                    alt="{{ $p['name'] }}"
                    loading="lazy"
                    decoding="async"
                    class="absolute inset-0 w-full h-full object-cover object-center opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                >
            @endif
        </a>

        @if($isOutOfStock)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] uppercase tracking-[0.14em] font-semibold text-rose-100 backdrop-blur-md" style="background: rgba(127, 29, 29, 0.88);">
                Sold Out
            </span>
        @elseif($isOnDemand)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] uppercase tracking-[0.14em] font-semibold text-amber-200 backdrop-blur-md" style="background: rgba(69, 26, 3, 0.88);">
                Made to Order
            </span>
        @elseif(!empty($p['badge']))
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] uppercase tracking-[0.14em] font-semibold text-white backdrop-blur-md" style="background: rgba(34, 16, 12, 0.82);">
                {{ $p['badge'] }}
            </span>
        @endif

        <button
            type="button"
            @click.prevent="$store.wishlist && $store.wishlist.toggle({ id: {{ $p['id'] }}, name: @js($p['name']), slug: @js($p['slug']), price: {{ $price }}, image: @js($primaryImg) })"
            class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/95 hover:bg-white text-stone-700 flex items-center justify-center shadow-sm transition-transform hover:scale-105 cursor-pointer"
            aria-label="Save to wishlist"
        >
            <i data-lucide="heart" class="w-4 h-4" :class="$store.wishlist && $store.wishlist.has({{ $p['id'] }}) ? 'fill-[#801B2B] text-[#801B2B]' : ''"></i>
        </button>
    </div>

    <!-- Clean Card Details -->
    <div class="p-4 flex-1 flex flex-col justify-between">
        <div>
            <!-- Stars & Review Count (Only when product has real reviews) -->
            @if($reviewsCount > 0)
                <div class="flex items-center gap-1.5 mb-2">
                    <div class="flex items-center gap-0.5">
                        @for($s = 1; $s <= 5; $s++)
                            <i data-lucide="star" class="w-3.5 h-3.5" style="{{ $s <= round($rating) ? 'fill: #D4A44A; color: #D4A44A;' : 'color: #D6D3D1;' }}"></i>
                        @endfor
                    </div>
                    <span class="text-[11px] font-semibold text-stone-800 dark:text-stone-200">{{ number_format($rating, 1) }}</span>
                    <span class="text-[11px] text-stone-400">({{ $reviewsCount }} {{ \Illuminate\Support\Str::plural('review', $reviewsCount) }})</span>
                </div>
            @endif

            <!-- Category / Subcategory Eyebrow -->
            <div class="text-[11px] uppercase tracking-[0.12em] font-semibold mb-1 truncate" style="color: #7D6B5D;">
                {{ $catName }}@if($subName) / {{ $subName }}@endif
            </div>

            <!-- Crisp Readable Title -->
            <a href="{{ route('product.details', $p['slug']) }}" class="block">
                <h3 class="font-sans text-[15px] font-semibold text-[#1A0408] dark:text-white group-hover:text-gold-600 dark:group-hover:text-[#E5C287] transition-colors leading-snug line-clamp-2" style="letter-spacing: -0.01em;">
                    {{ $p['name'] }}
                </h3>
            </a>

            <!-- Color Swatches -->
            @if(count($colors) > 0)
                <div class="flex items-center gap-1.5 mt-3">
                    @foreach(array_slice($colors, 0, 3) as $c)
                        <span
                            class="w-4 h-4 rounded-full border border-stone-300 shadow-2xs"
                            style="background: {{ $c['hex'] ?? '#4A2C2A' }};"
                            title="{{ $c['name'] ?? '' }}"
                        ></span>
                    @endforeach
                    <span class="text-[11px] text-stone-400 ml-0.5">
                        ({{ count($colors) }} {{ \Illuminate\Support\Str::plural('Variant', count($colors)) }})
                    </span>
                </div>
            @endif
        </div>

        <!-- Bottom Price, Dynamic % OFF Badge & Dark Espresso CTA -->
        <div class="mt-4 pt-3 border-t border-stone-100 dark:border-white/10 space-y-3">
            <div>
                <div class="flex items-center flex-wrap gap-2">
                    <span class="text-base font-bold text-[#1A0408] dark:text-white">
                        PKR {{ number_format($price) }}
                    </span>
                    @if($origPrice && $origPrice > $price)
                        <span class="text-xs text-stone-400 line-through">
                            PKR {{ number_format($origPrice) }}
                        </span>
                    @endif
                    @if($discountPct > 0)
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider text-white" style="background: #9B3C2B;">
                            -{{ $discountPct }}% OFF
                        </span>
                    @endif
                </div>
                @php
                    $payRule = $p['allowed_payment_methods'] ?? 'both';
                @endphp
                <div class="text-[11px] text-stone-500 mt-0.5 font-medium">
                    @if($payRule === 'prepaid_only')
                        Advance Payment Only (Bank / JazzCash)
                    @elseif($payRule === 'cod_only')
                        Cash on Delivery Only
                    @else
                        Cash on Delivery Available
                    @endif
                </div>
            </div>

            <a
                href="{{ route('product.details', $p['slug']) }}"
                class="w-full py-2.5 px-4 rounded-lg text-[11px] uppercase tracking-[0.16em] font-semibold text-white flex items-center justify-center gap-2 transition-all duration-200 hover:brightness-115 active:scale-[0.98]"
                style="background: #24160F;"
            >
                <span>{{ $isOutOfStock ? 'Notify Me' : 'View Details' }}</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#E5C287] transition-transform group-hover:translate-x-0.5"></i>
            </a>
        </div>
    </div>
</div>
