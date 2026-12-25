<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class StoreController extends Controller
{
    /**
     * Retrieve all products collection from database with fallback to config
     */
    protected function getProducts(): Collection
    {
        $dbProducts = \App\Models\Product::with(['category', 'subcategory'])->get();
        if ($dbProducts->isNotEmpty()) {
            return $dbProducts->map(function ($p) {
                return [
                    'id' => $p->id,
                    'slug' => $p->slug,
                    'name' => $p->name,
                    'category' => $p->category_slug,
                    'category_name' => $p->category_name,
                    'subcategory_id' => $p->subcategory_id,
                    'subcategory_name' => $p->subcategory?->name,
                    'subcategory_slug' => $p->subcategory?->slug,
                    'price' => (float) $p->price,
                    'original_price' => $p->original_price ? (float) $p->original_price : null,
                    'badge' => $p->badge,
                    'is_bestseller' => (bool) $p->is_bestseller,
                    'is_new' => (bool) $p->is_new,
                    'in_stock' => (bool) $p->in_stock,
                    'availability' => $p->availability,
                    'stock_quantity' => $p->stock_quantity,
                    'sku' => $p->sku,
                    'rating' => (float) $p->rating,
                    'reviews_count' => (int) $p->reviews_count,
                    'short_description' => $p->short_description,
                    'description' => $p->description,
                    'image' => $p->image,
                    'gallery' => is_array($p->gallery) ? $p->gallery : [],
                    'features' => is_array($p->features) ? $p->features : [],
                    'specifications' => is_array($p->specifications) ? $p->specifications : [],
                    'colors' => is_array($p->colors) ? $p->colors : [],
                    'lead_time' => $p->lead_time,
                    'allowed_payment_methods' => $p->allowed_payment_methods ?? 'all',
                    'custom_shipping_charge' => $p->custom_shipping_charge,
                    'weight_kg' => $p->weight_kg,
                    'is_free_shipping' => (bool)$p->is_free_shipping,
                    'has_engraving' => (bool)$p->has_engraving,
                    'engraving_price' => (float)$p->engraving_price,
                    'engraving_placeholder' => $p->engraving_placeholder,
                    'engraving_note' => $p->engraving_note,
                    'has_addons' => (bool)$p->has_addons,
                    'addon_product_ids' => $p->addon_product_ids,
                    'addon_discount_percent' => (int)($p->addon_discount_percent ?: 15),
                    'has_gift_set' => (bool)$p->has_gift_set,
                    'gift_deal_id' => $p->gift_deal_id,
                    'gift_set_title' => $p->gift_set_title,
                    'gift_set_subtitle' => $p->gift_set_subtitle,
                    'gift_set_price' => $p->gift_set_price ? (float)$p->gift_set_price : null,
                    'gift_set_original_price' => $p->gift_set_original_price ? (float)$p->gift_set_original_price : null,
                    'gift_set_image' => $p->gift_set_image,
                    'whatsapp_reviews' => is_array($p->whatsapp_reviews) ? $p->whatsapp_reviews : [],
                ];
            });
        }

        return collect(config('products.items', []));
    }

    /**
     * Retrieve all categories from database with fallback to config
     */
    protected function getCategories(): array
    {
        $dbCategories = \App\Models\Category::with(['subcategories' => function($q) {
            $q->withCount('products')->orderBy('name');
        }])->withCount('products')->orderBy('sort_order')->get();

        if ($dbCategories->isNotEmpty()) {
            $result = [];
            foreach ($dbCategories as $cat) {
                $result[$cat->slug] = [
                    'id' => $cat->id,
                    'slug' => $cat->slug,
                    'name' => $cat->name,
                    'tagline' => $cat->tagline,
                    'image' => $cat->image,
                    'count' => $cat->products_count,
                    'subcategories' => $cat->subcategories->map(function ($s) {
                        return [
                            'id' => $s->id,
                            'name' => $s->name,
                            'slug' => $s->slug,
                            'count' => $s->products_count,
                        ];
                    })->toArray(),
                ];
            }
            return $result;
        }

        return config('products.categories', []);
    }

    /**
     * Homepage
     */
    public function home()
    {
        $products = $this->getProducts();
        $categories = $this->getCategories();

        // Only display products explicitly marked as Bestseller / Flagship collection
        $bestsellers = $products->filter(function ($p) {
            return !empty($p['is_bestseller']);
        })->take(8)->values();

        $newArrivals = $products->where('is_new', true)->take(4)->values();
        $testimonials = \App\Models\Review::where('status', 'published')->latest()->take(6)->get();
        $subcategories = \App\Models\Subcategory::with('category')->withCount('products')->orderBy('name')->get();

        return view('user.home', compact('bestsellers', 'newArrivals', 'categories', 'subcategories', 'testimonials'));
    }

    /**
     * Shop Catalog with filtering, sorting, and pagination (12 per page)
     */
    public function shop(Request $request)
    {
        $allProducts = $this->getProducts();
        $products = clone $allProducts;
        $categories = $this->getCategories();

        // Calculate counts per category
        $categoryCounts = $allProducts->groupBy('category')->map->count();
        $totalAllCount = $allProducts->count();

        // Filter by category
        if ($request->filled('category')) {
            $catSlug = $request->input('category');
            if ($catSlug !== 'all') {
                $products = $products->where('category', $catSlug);
            }
        }

        // Filter by subcategory
        if ($request->filled('subcategory') && $request->input('subcategory') !== 'all') {
            $subSlug = $request->input('subcategory');
            $products = $products->where('subcategory_slug', $subSlug);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $minPrice = (int) $request->input('min_price');
            $products = $products->where('price', '>=', $minPrice);
        }
        if ($request->filled('max_price')) {
            $maxPrice = (int) $request->input('max_price');
            $products = $products->where('price', '<=', $maxPrice);
        }

        // Filter by curated tag / badge
        if ($request->filled('tag')) {
            $tag = $request->input('tag');
            if ($tag === 'bestseller') {
                $products = $products->where('is_bestseller', true);
            } elseif ($tag === 'new') {
                $products = $products->where('is_new', true);
            } elseif ($tag === 'on_demand') {
                $products = $products->where('availability', 'on_demand');
            } elseif ($tag === 'deal') {
                $dealProductIds = \App\Models\Deal::active()->with('products')->get()->pluck('products')->flatten()->pluck('id')->unique()->toArray();
                $products = $products->whereIn('id', $dealProductIds);
            } elseif ($tag === 'out_of_stock') {
                $products = $products->filter(function ($p) {
                    return ($p['availability'] ?? '') === 'out_of_stock' || (isset($p['in_stock']) && !$p['in_stock']);
                });
            }
        }

        // Filter by stock availability
        if ($request->filled('availability')) {
            $avail = $request->input('availability');
            if ($avail === 'in_stock') {
                $products = $products->filter(function ($p) {
                    return ($p['availability'] ?? 'in_stock') === 'in_stock' && ($p['in_stock'] ?? true);
                });
            } elseif ($avail === 'out_of_stock') {
                $products = $products->filter(function ($p) {
                    return ($p['availability'] ?? '') === 'out_of_stock' || (isset($p['in_stock']) && !$p['in_stock']);
                });
            } elseif ($avail === 'on_demand') {
                $products = $products->where('availability', 'on_demand');
            }
        }

        // Filter by search query
        if ($request->filled('q')) {
            $query = strtolower(trim($request->input('q')));
            $products = $products->filter(function ($item) use ($query) {
                return str_contains(strtolower($item['name']), $query)
                    || str_contains(strtolower($item['short_description']), $query)
                    || str_contains(strtolower($item['category_name']), $query);
            });
        }

        // Sorting
        $sort = $request->input('sort', 'featured');
        switch ($sort) {
            case 'price_low':
                $products = $products->sortBy('price')->values();
                break;
            case 'price_high':
                $products = $products->sortByDesc('price')->values();
                break;
            case 'latest':
                $products = $products->sortByDesc('is_new')->values();
                break;
            case 'popularity':
                $products = $products->sortByDesc('reviews_count')->values();
                break;
            default:
                // Featured order: Show flagship creations on Page 1
                $featuredOrder = [1, 5, 9, 13, 2, 6, 10, 17, 22, 23, 14, 15, 18, 19, 3, 4, 7, 8, 11, 12, 16, 20, 21];
                $products = $products->sortBy(function ($item) use ($featuredOrder) {
                    $pos = array_search($item['id'], $featuredOrder);
                    return $pos !== false ? $pos : 999;
                })->values();
                break;
        }

        $activeCategory = $request->input('category', 'all');
        $activeSubcategory = $request->input('subcategory', 'all');

        // Pagination: Exactly 12 items per page
        $perPage = 12;
        $currentPage = (int) $request->input('page', 1);
        if ($currentPage < 1) {
            $currentPage = 1;
        }
        $totalItems = $products->count();
        $currentPageItems = $products->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginatedProducts = new LengthAwarePaginator(
            $currentPageItems,
            $totalItems,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('user.shop', [
            'products' => $paginatedProducts,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'activeSubcategory' => $activeSubcategory,
            'categoryCounts' => $categoryCounts,
            'totalAllCount' => $totalAllCount,
            'filteredTotal' => $totalItems,
            'dealsCount' => \App\Models\Deal::active()->count(),
        ]);
    }

    /**
     * Category page
     */
    public function category($slug, Request $request)
    {
        $categories = $this->getCategories();

        if (!isset($categories[$slug])) {
            abort(404, 'Category not found.');
        }

        $category = $categories[$slug];
        $products = $this->getProducts()->where('category', $slug);

        $activeSubcategory = $request->input('subcategory', 'all');
        if ($activeSubcategory !== 'all') {
            $products = $products->where('subcategory_slug', $activeSubcategory);
        }

        $subcategories = \App\Models\Subcategory::where('category_id', $category['id'])
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('user.category', compact('category', 'products', 'categories', 'subcategories', 'activeSubcategory'));
    }

    /**
     * Product details page
     */
    public function productDetails($slug)
    {
        $product = $this->getProducts()->firstWhere('slug', $slug);

        if (!$product) {
            abort(404, 'Product not found.');
        }

        $productModel = null;
        try {
            $hasGiftDealCol = \Illuminate\Support\Facades\Schema::hasColumn('products', 'gift_deal_id');
            $withRelations = ['category', 'subcategory'];
            if ($hasGiftDealCol) {
                $withRelations[] = 'giftDeal';
            }
            $productModel = \App\Models\Product::with($withRelations)->where('slug', $slug)->first();
        } catch (\Throwable $e) {
            try {
                $productModel = \App\Models\Product::where('slug', $slug)->first();
            } catch (\Throwable $ex) {
                $productModel = null;
            }
        }

        // Related products in same category
        $relatedProducts = $this->getProducts()
            ->where('category', $product['category'] ?? '')
            ->where('id', '!=', $product['id'])
            ->take(4);

        // Find active companion deals/bundles that include this product
        $companionDeals = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('deals')) {
                $companionDeals = \App\Models\Deal::active()
                    ->whereHas('products', function ($q) use ($product) {
                        $q->where('products.id', $product['id']);
                    })
                    ->with('products')
                    ->get();
            }
        } catch (\Throwable $e) {
            $companionDeals = collect();
        }

        // Resolved Addons for cross-sell (e.g. Add these & get 15% off)
        $addons = collect();
        try {
            if ($productModel && !empty($productModel->has_addons)) {
                $addons = $productModel->resolved_addons ?? collect();
            }
        } catch (\Throwable $e) {
            $addons = collect();
        }

        if (empty($addons) || (is_object($addons) && method_exists($addons, 'isEmpty') && $addons->isEmpty())) {
            try {
                $addons = \App\Models\Product::where('id', '!=', $product['id'])
                    ->where('in_stock', true)
                    ->take(3)
                    ->get();
            } catch (\Throwable $e) {
                $addons = collect();
            }
        }

        // Companion gift deal (if product has explicit gift deal or companion deal)
        $giftDeal = null;
        try {
            if ($productModel && !empty($productModel->has_gift_set) && $productModel->giftDeal) {
                $giftDeal = $productModel->giftDeal;
            } elseif ($companionDeals->isNotEmpty()) {
                $giftDeal = $companionDeals->first();
            }
        } catch (\Throwable $e) {
            $giftDeal = null;
        }

        // WhatsApp reviews & verified customer feedback for social proof
        $whatsappReviews = collect();
        $productReviews = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('reviews')) {
                $hasWhatsappCol = \Illuminate\Support\Facades\Schema::hasColumn('reviews', 'is_whatsapp');
                if ($hasWhatsappCol) {
                    $whatsappReviews = \App\Models\Review::where('is_whatsapp', true)
                        ->whereIn('status', ['published', 'approved'])
                        ->latest()
                        ->take(6)
                        ->get();
                }

                $productReviews = \App\Models\Review::whereIn('status', ['published', 'approved'])
                    ->where(function($q) use ($slug, $product) {
                        $q->where('product_slug', $slug)->orWhere('product_name', $product['name'] ?? '');
                    })
                    ->latest()
                    ->get();
            }
        } catch (\Throwable $e) {
            $whatsappReviews = collect();
            $productReviews = collect();
        }

        return view('user.product-details', compact(
            'product',
            'productModel',
            'relatedProducts',
            'companionDeals',
            'addons',
            'giftDeal',
            'whatsappReviews',
            'productReviews'
        ));
    }

    /**
     * Deals & Curated Bundles page with sidebar category and price filters
     */
    public function deals(Request $request)
    {
        $allActiveDeals = \App\Models\Deal::active()->with('products')->get();

        // Calculate counts for categories
        $categoryCounts = [
            'all' => $allActiveDeals->count(),
            'belts' => 0,
            'wallets' => 0,
            'handbags' => 0,
            'accessories' => 0,
        ];

        foreach ($allActiveDeals as $d) {
            $catSlugs = [$d->category_slug];
            foreach ($d->products as $p) {
                if ($p->category_slug) {
                    $catSlugs[] = $p->category_slug;
                }
            }
            $catSlugs = array_unique(array_filter($catSlugs));
            foreach (['belts', 'wallets', 'handbags', 'accessories'] as $key) {
                if (in_array($key, $catSlugs)) {
                    $categoryCounts[$key]++;
                }
            }
        }

        // Filtering
        $query = \App\Models\Deal::active()->with('products');

        $activeCategory = $request->input('category', 'all');
        if ($activeCategory !== 'all' && !empty($activeCategory)) {
            $query->where(function ($q) use ($activeCategory) {
                $q->where('category_slug', $activeCategory)
                  ->orWhereHas('products', function ($pq) use ($activeCategory) {
                      $pq->where('category_slug', $activeCategory);
                  });
            });
        }

        $activePriceRange = $request->input('price_range', 'all');
        if ($activePriceRange === 'under-8k') {
            $query->where('deal_price', '<=', 8000);
        } elseif ($activePriceRange === '8k-15k') {
            $query->where('deal_price', '>', 8000)->where('deal_price', '<=', 15000);
        } elseif ($activePriceRange === 'above-15k') {
            $query->where('deal_price', '>', 15000);
        }

        $activeSort = $request->input('sort', 'featured');
        if ($activeSort === 'discount') {
            $query->orderBy('discount_percentage', 'desc');
        } elseif ($activeSort === 'price_asc') {
            $query->orderBy('deal_price', 'asc');
        } elseif ($activeSort === 'price_desc') {
            $query->orderBy('deal_price', 'desc');
        } else {
            $query->orderBy('is_featured', 'desc')->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
        }

        $deals = $query->get();

        $categories = $this->getCategories();

        return view('user.deals', compact('deals', 'categories', 'categoryCounts', 'activeCategory', 'activePriceRange', 'activeSort'));
    }

    /**
     * Dedicated Deal & Curated Set Details Page
     */
    public function dealDetails($slug)
    {
        $deal = \App\Models\Deal::active()
            ->where('slug', $slug)
            ->with(['products'])
            ->firstOrFail();

        $otherDeals = \App\Models\Deal::active()
            ->where('id', '!=', $deal->id)
            ->with('products')
            ->take(3)
            ->get();

        return view('user.deal-details', compact('deal', 'otherDeals'));
    }

    /**
     * Cart page
     */
    public function cart()
    {
        return view('user.cart');
    }

    /**
     * Checkout page
     */
    public function checkout()
    {
        $pakistaniCities = [
            'Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad',
            'Peshawar', 'Multan', 'Gujranwala', 'Quetta', 'Sialkot',
            'Hyderabad', 'Bahawalpur', 'Sargodha', 'Abbottabad', 'Sukkur',
            'Larkana', 'Sheikhupura', 'Jhelum', 'Gujrat', 'Mardan'
        ];

        return view('user.checkout', compact('pakistaniCities'));
    }

    /**
     * Wishlist page
     */
    public function wishlist()
    {
        return view('user.wishlist');
    }

    /**
     * About page
     */
    public function about()
    {
        return view('user.about');
    }

    /**
     * Contact page
     */
    public function contact()
    {
        return view('user.contact');
    }

    /**
     * Process contact form submission (frontend simulation with validation)
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10|max:2000',
        ]);

        \App\Models\Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'unread',
            'is_read' => false,
        ]);

        return back()->with('success', 'Thank you for reaching out to By Zunash. Our client care team will respond within 24 business hours.');
    }

    /**
     * Client Reviews & Testimonials page
     */
    public function reviews()
    {
        $dbReviews = \App\Models\Review::where('status', 'published')->latest()->get();
        $reviewsCount = $dbReviews->count();
        $averageRating = $reviewsCount > 0 ? round($dbReviews->avg('rating'), 1) : 0;

        $distribution = [
            5 => $reviewsCount > 0 ? round(($dbReviews->where('rating', 5)->count() / $reviewsCount) * 100) : 0,
            4 => $reviewsCount > 0 ? round(($dbReviews->where('rating', 4)->count() / $reviewsCount) * 100) : 0,
            3 => $reviewsCount > 0 ? round(($dbReviews->where('rating', 3)->count() / $reviewsCount) * 100) : 0,
            2 => $reviewsCount > 0 ? round(($dbReviews->where('rating', 2)->count() / $reviewsCount) * 100) : 0,
            1 => $reviewsCount > 0 ? round(($dbReviews->where('rating', 1)->count() / $reviewsCount) * 100) : 0,
        ];

        $reviews = $dbReviews->map(function ($r) {
            return [
                'id' => $r->id,
                'author' => $r->author,
                'city' => $r->city,
                'initials' => $r->initials ?: strtoupper(substr($r->author, 0, 2)),
                'category' => $r->category ?: 'all',
                'product_name' => $r->product_name,
                'product_slug' => $r->product_slug ?: \Illuminate\Support\Str::slug($r->product_name),
                'rating' => (int) $r->rating,
                'date' => $r->created_at ? $r->created_at->format('F d, Y') : 'Recent',
                'verified' => (bool) $r->verified,
                'title' => $r->title,
                'comment' => $r->comment,
                'image' => $r->image ?: null,
                'helpful' => (int) $r->helpful,
            ];
        })->values()->toArray();

        $categories = \App\Models\Category::all();

        return view('user.reviews', compact('reviews', 'reviewsCount', 'averageRating', 'distribution', 'categories'));
    }

    /**
     * Submit client review
     */
    public function submitReview(Request $request)
    {
        $validated = $request->validate([
            'author' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'product_name' => 'required|string|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:150',
            'comment' => 'required|string|min:10|max:2000',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('images/reviews');
            if (!file_exists($dir)) {
                @mkdir($dir, 0755, true);
            }
            $filename = 'client-' . time() . '-' . \Illuminate\Support\Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $imagePath = '/images/reviews/' . $filename;
        }

        \App\Models\Review::create([
            'author' => $validated['author'],
            'city' => $validated['city'],
            'initials' => strtoupper(substr($validated['author'], 0, 2)),
            'product_name' => $validated['product_name'],
            'product_slug' => \Illuminate\Support\Str::slug($validated['product_name']),
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'comment' => $validated['comment'],
            'image' => $imagePath,
            'status' => 'published',
            'verified' => true,
        ]);

        return back()->with('review_success', 'Thank you for sharing your experience. Your client review and leather photo have been verified and recorded.');
    }

    /**
     * Process checkout submission via API or Form
     */
    public function processCheckout(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'order_notes' => 'nullable|string|max:500',
            'payment_method' => 'nullable|string|max:50',
            'transaction_id' => 'nullable|string|max:100',
            'payment_receipt_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:10240',
            'items' => 'required',
            'subtotal' => 'required|numeric',
            'total' => 'required|numeric',
        ]);

        $orderNumber = 'BZ-' . date('Ym') . '-' . rand(1000, 9999);
        $fullName = trim($validated['first_name'] . ' ' . $validated['last_name']);

        $discount = (float)($request->input('discount', 0));
        if ($request->filled('coupon_code')) {
            $code = strtoupper(trim($request->input('coupon_code')));
            $coupon = \App\Models\Coupon::where('code', $code)->first();
            if ($coupon) {
                $coupon->increment('used_count');
                $fresh = $coupon->fresh();
                if ($fresh->usage_limit !== null && $fresh->used_count >= $fresh->usage_limit) {
                    $fresh->update(['is_active' => false]);
                }
            }
        }

        // Handle Payment Receipt Screenshot Upload
        $paymentReceipt = null;
        if ($request->hasFile('payment_receipt_file')) {
            $file = $request->file('payment_receipt_file');
            $dir = public_path('images/receipts');
            if (!file_exists($dir)) {
                @mkdir($dir, 0755, true);
            }
            $filename = 'proof-' . $orderNumber . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $paymentReceipt = '/images/receipts/' . $filename;
        }

        $rawMethod = strtolower($request->input('payment_method', 'cod'));
        $paymentMethodFormatted = match($rawMethod) {
            'bank', 'ibft' => 'BANK_TRANSFER',
            'jazzcash' => 'JAZZCASH',
            'easypaisa' => 'EASYPAISA',
            default => 'COD',
        };

        $shippingFee = (float)($request->input('shipping_fee', 0));

        $rawItems = $request->input('items');
        $itemsArray = is_string($rawItems) ? json_decode($rawItems, true) : $rawItems;
        if (!is_array($itemsArray)) {
            $itemsArray = [];
        }

        // Enforce Per-Product Payment Restrictions
        $itemProductIds = array_filter(array_column($itemsArray, 'id'));
        if (!empty($itemProductIds)) {
            $hasPrepaidOnly = \App\Models\Product::whereIn('id', $itemProductIds)
                ->where('allowed_payment_methods', 'prepaid_only')
                ->exists();
            if ($hasPrepaidOnly && $paymentMethodFormatted === 'COD') {
                return response()->json([
                    'success' => false,
                    'message' => 'Your order contains bespoke pieces that require Advance Payment (Bank Transfer). Cash on Delivery is not available for these items.'
                ], 422);
            }
        }

        $order = \App\Models\Order::create([
            'order_number' => $orderNumber,
            'customer_name' => $fullName,
            'customer_email' => $validated['email'],
            'customer_phone' => $validated['phone'],
            'shipping_address' => $validated['address'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'] ?? null,
            'order_notes' => $validated['order_notes'] ?? null,
            'payment_method' => $paymentMethodFormatted,
            'payment_receipt' => $paymentReceipt,
            'transaction_id' => $request->input('transaction_id'),
            'payment_status' => 'pending',
            'order_status' => 'pending',
            'subtotal' => $validated['subtotal'],
            'shipping_fee' => $shippingFee,
            'discount' => $discount,
            'total' => $validated['total'],
            'items' => $itemsArray,
        ]);

        // Customer auto sync
        $customer = \App\Models\Customer::firstOrNew(['email' => $validated['email']]);
        $customer->name = $fullName;
        $customer->phone = $validated['phone'];
        $customer->city = $validated['city'];
        $customer->address = $validated['address'];
        $customer->total_orders = ($customer->total_orders ?? 0) + 1;
        $customer->total_spent = ($customer->total_spent ?? 0) + $validated['total'];
        $customer->save();

        // Inventory Stock Deduction & Audit Trail Logging
        if (is_array($itemsArray)) {
            foreach ($itemsArray as $it) {
                $qty = (int)($it['quantity'] ?? $it['qty'] ?? 1);
                $prod = null;
                if (!empty($it['id'])) {
                    $prod = \App\Models\Product::find($it['id']);
                } elseif (!empty($it['sku'])) {
                    $prod = \App\Models\Product::where('sku', $it['sku'])->first();
                } elseif (!empty($it['name'])) {
                    $prod = \App\Models\Product::where('name', $it['name'])->first();
                }

                if ($prod) {
                    $prev = $prod->stock_quantity;
                    $new = max(0, $prev - $qty);
                    $prod->stock_quantity = $new;
                    if ($new == 0 && $prod->availability !== 'on_demand') {
                        $prod->availability = 'out_of_stock';
                        $prod->in_stock = false;
                    }
                    $prod->save();

                    \App\Models\InventoryLog::create([
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'sku' => $prod->sku,
                        'admin_name' => 'Storefront Checkout',
                        'change_type' => 'order_placed',
                        'quantity_change' => -$qty,
                        'previous_stock' => $prev,
                        'new_stock' => $new,
                        'reason' => "Order #{$orderNumber} placed: -{$qty}",
                    ]);
                }
            }
        }

        // Mark any matching abandoned cart as Recovered!
        \App\Models\AbandonedCart::where(function ($q) use ($validated) {
            $q->where('customer_phone', $validated['phone'])
              ->orWhere('customer_email', $validated['email']);
        })->update([
            'status' => 'recovered',
            'recovered_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'order_number' => $orderNumber,
            'message' => 'Order successfully placed!',
        ]);
    }

    /**
     * Validate Coupon & Calculate Live Discount
     */
    public function validateCoupon(Request $request)
    {
        $code = strtoupper(trim($request->input('code', '')));
        $subtotal = (float)$request->input('subtotal', 0);

        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a promotional code.',
            ], 422);
        }

        $coupon = \App\Models\Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => "Promotional code '{$code}' does not exist.",
            ], 404);
        }

        $error = null;
        if (!$coupon->validateForCart($subtotal, $error)) {
            return response()->json([
                'success' => false,
                'message' => $error,
            ], 422);
        }

        $discount = $coupon->calculateDiscount($subtotal);
        $newTotal = max(0, $subtotal - $discount);

        return response()->json([
            'success' => true,
            'code' => $coupon->code,
            'description' => $coupon->description,
            'badge' => $coupon->badge_text,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'discount' => $discount,
            'new_total' => $newTotal,
            'message' => "Promotional code '{$coupon->code}' applied! You save Rs. " . number_format($discount) . ".",
        ]);
    }

    /**
     * Track Drop-off / Abandoned Cart in real-time as shopper fills checkout fields.
     */
    public function trackAbandoned(Request $request)
    {
        $phone = trim($request->input('phone', ''));
        $name = trim($request->input('name', ''));
        $email = trim($request->input('email', ''));

        if (empty($phone) && empty($name) && empty($email)) {
            return response()->json(['success' => false, 'message' => 'No contact info provided']);
        }

        $cart = null;

        if (!empty($phone)) {
            $cart = \App\Models\AbandonedCart::where('customer_phone', $phone)
                ->where('status', '!=', 'recovered')
                ->latest()
                ->first();
        }

        if (!$cart && !empty($email)) {
            $cart = \App\Models\AbandonedCart::where('customer_email', $email)
                ->where('status', '!=', 'recovered')
                ->latest()
                ->first();
        }

        if (!$cart && $request->filled('cart_token')) {
            $cart = \App\Models\AbandonedCart::where('cart_token', $request->input('cart_token'))
                ->where('status', '!=', 'recovered')
                ->first();
        }

        if (!$cart) {
            $cart = new \App\Models\AbandonedCart();
        }

        $cart->cart_token = $request->input('cart_token') ?: ($cart->cart_token ?: \Illuminate\Support\Str::random(32));
        if (!empty($name)) $cart->customer_name = $name;
        if (!empty($phone)) $cart->customer_phone = $phone;
        if (!empty($email)) $cart->customer_email = $email;
        if ($request->filled('city')) $cart->city = $request->input('city');
        if ($request->filled('address')) $cart->shipping_address = $request->input('address');
        if ($request->filled('items')) $cart->items = $request->input('items');
        if ($request->filled('subtotal')) $cart->subtotal = (float)$request->input('subtotal');
        if ($request->filled('total')) $cart->total = (float)$request->input('total');

        if ($cart->status !== 'contacted') {
            $cart->status = 'abandoned';
        }

        $cart->save();

        return response()->json([
            'success' => true,
            'cart_id' => $cart->id,
            'cart_token' => $cart->cart_token,
        ]);
    }

    /**
     * FAQ page
     */
    public function faq()
    {
        return view('user.faq');
    }

    /**
     * Search page
     */
    public function search(Request $request)
    {
        $query = trim($request->input('q', ''));
        $products = collect();

        if (!empty($query)) {
            $lowerQuery = strtolower($query);
            $products = $this->getProducts()->filter(function ($item) use ($lowerQuery) {
                return str_contains(strtolower($item['name'] ?? ''), $lowerQuery)
                    || str_contains(strtolower($item['short_description'] ?? ''), $lowerQuery)
                    || str_contains(strtolower($item['category_name'] ?? ''), $lowerQuery)
                    || str_contains(strtolower($item['sku'] ?? ''), $lowerQuery);
            });
        }

        $categories = \App\Models\Category::all();

        return view('user.search', compact('products', 'query', 'categories'));
    }

    /**
     * Frontend Live Ajax Instant Search
     */
    public function searchLive(Request $request)
    {
        $query = trim($request->input('q', ''));

        if ($query === '') {
            return response()->json([
                'products' => [],
                'categories' => [],
                'total' => 0
            ]);
        }

        $lowerQuery = strtolower($query);

        $matchedProducts = $this->getProducts()->filter(function ($item) use ($lowerQuery) {
            return str_contains(strtolower($item['name'] ?? ''), $lowerQuery)
                || str_contains(strtolower($item['short_description'] ?? ''), $lowerQuery)
                || str_contains(strtolower($item['category_name'] ?? ''), $lowerQuery)
                || str_contains(strtolower($item['sku'] ?? ''), $lowerQuery);
        })->take(6)->values()->map(function ($p) {
            return [
                'id' => $p['id'],
                'name' => $p['name'],
                'slug' => $p['slug'],
                'category' => $p['category_name'] ?? 'Collection',
                'price' => 'PKR ' . number_format($p['price']),
                'original_price' => !empty($p['original_price']) ? 'PKR ' . number_format($p['original_price']) : null,
                'image' => $p['image'] ?? '/images/products/prod-reversible-belt.jpg',
                'in_stock' => $p['in_stock'] ?? true,
                'url' => route('product.details', $p['slug']),
            ];
        });

        $matchedCategories = \App\Models\Category::where('name', 'like', "%{$query}%")
            ->orWhere('slug', 'like', "%{$query}%")
            ->take(3)
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'url' => route('category', $c->slug),
                ];
            });

        return response()->json([
            'products' => $matchedProducts,
            'categories' => $matchedCategories,
            'total' => $matchedProducts->count() + $matchedCategories->count(),
        ]);
    }

    /**
     * Shipping Policy
     */
    public function shippingPolicy()
    {
        return view('user.policies.shipping');
    }

    /**
     * Returns Policy
     */
    public function returnsPolicy()
    {
        return view('user.policies.returns');
    }

    /**
     * Privacy Policy
     */
    public function privacyPolicy()
    {
        return view('user.policies.privacy');
    }

    /**
     * XML Sitemap for Google, Bing, and search crawlers
     */
    public function sitemap()
    {
        $products = $this->getProducts();
        $categories = $this->getCategories();
        $deals = \App\Models\Deal::active()->with('products')->get();

        $xml = view('user.sitemap', compact('products', 'categories', 'deals'))->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * Public Order Tracking Page (/track-order)
     */
    public function trackOrder(Request $request)
    {
        $search = trim($request->input('q') ?? $request->input('order_number') ?? $request->input('phone') ?? '');
        $order = null;
        $searched = false;

        if (!empty($search)) {
            $searched = true;
            $cleanPhone = preg_replace('/[^0-9]/', '', $search);
            $last7 = strlen($cleanPhone) >= 7 ? substr($cleanPhone, -7) : $cleanPhone;

            $order = \App\Models\Order::where(function($q) use ($search, $last7) {
                $q->where('order_number', $search)
                  ->orWhere('order_number', 'like', "%{$search}%")
                  ->orWhere('tracking_number', $search)
                  ->orWhere('customer_email', $search);
                if (!empty($last7)) {
                    $q->orWhere('customer_phone', 'like', "%{$last7}%");
                }
            })->latest()->first();
        }

        return view('user.track-order', compact('order', 'search', 'searched'));
    }

    /**
     * 1-Click Post-Purchase Upsell (/api/order/add-upsell)
     */
    public function addUpsell(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string',
        ]);

        $order = \App\Models\Order::where('order_number', $validated['order_number'])->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        $items = is_array($order->items) ? $order->items : (json_decode($order->items, true) ?: []);
        foreach ($items as $it) {
            if (($it['is_upsell'] ?? false) || ($it['sku'] ?? '') === 'UPSELL-CARDHOLDER') {
                return response()->json([
                    'success' => true,
                    'already_added' => true,
                    'message' => 'VIP Cardholder is already included in your parcel dossier!',
                    'order' => $order
                ]);
            }
        }

        $upsellPrice = 990;
        $upsellItem = [
            'id' => null,
            'name' => 'Full-Grain Minimalist Cardholder (Heirloom Edition)',
            'sku' => 'UPSELL-CARDHOLDER',
            'price' => $upsellPrice,
            'quantity' => 1,
            'image' => '/images/products/cardholder.webp',
            'is_upsell' => true,
        ];

        $items[] = $upsellItem;
        $newSubtotal = (float)$order->subtotal + $upsellPrice;
        $newTotal = (float)$order->total + $upsellPrice;

        $order->update([
            'items' => $items,
            'subtotal' => $newSubtotal,
            'total' => $newTotal,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'VIP Cardholder successfully added to your order for Rs. 990!',
            'order' => [
                'order_number' => $order->order_number,
                'total' => $order->total,
                'items_count' => count($items),
            ]
        ]);
    }
}
