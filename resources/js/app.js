import './bootstrap';
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import {
    createIcons,
    ShoppingBag,
    Heart,
    Search,
    User,
    Menu,
    X,
    ChevronDown,
    ChevronRight,
    ChevronLeft,
    ArrowRight,
    Check,
    Truck,
    ShieldCheck,
    Headphones,
    RotateCcw,
    Star,
    SlidersHorizontal,
    Filter,
    Plus,
    Minus,
    Trash2,
    Eye,
    Share2,
    ExternalLink,
    Lock,
    Mail,
    Phone,
    PhoneCall,
    MapPin,
    Clock,
    Award,
    CheckCircle2,
    CheckCircle,
    AlertCircle,
    Sun,
    Moon,
    Feather,
    Scissors,
    GitCommit,
    Banknote,
    Gift,
    Sparkles,
    Layers,
    Ruler,
    Package,
    MessageSquare,
    Maximize2,
    ZoomIn,
    HelpCircle,
    Shield,
    FileText
} from 'lucide';

const iconSet = {
    ShoppingBag,
    Heart,
    Search,
    User,
    Menu,
    X,
    ChevronDown,
    ChevronRight,
    ChevronLeft,
    ArrowRight,
    Check,
    Truck,
    ShieldCheck,
    Headphones,
    RotateCcw,
    Star,
    SlidersHorizontal,
    Filter,
    Plus,
    Minus,
    Trash2,
    Eye,
    Share2,
    ExternalLink,
    Lock,
    Mail,
    Phone,
    PhoneCall,
    MapPin,
    Clock,
    Award,
    CheckCircle2,
    CheckCircle,
    AlertCircle,
    Sun,
    Moon,
    Feather,
    Scissors,
    GitCommit,
    Banknote,
    Gift,
    Sparkles,
    Layers,
    Ruler,
    Package,
    MessageSquare,
    Maximize2,
    ZoomIn,
    HelpCircle,
    Shield,
    FileText
};

window.Alpine = Alpine;
window.Swal = Swal;

// ========================================================
// BESPOKE LUXURY SWEETALERT2 ENGINE FOR BY ZUNASH
// ========================================================
window.ZunashAlert = {
    // Elegant Luxury Toast
    toast(title, icon = 'success') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            customClass: {
                popup: 'byzunash-swal-toast',
                title: 'text-xs font-serif'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        return Toast.fire({
            icon: icon,
            title: title
        });
    },

    // Modal Alert
    success(title, html) {
        return Swal.fire({
            icon: 'success',
            title: title,
            html: html,
            customClass: {
                popup: 'byzunash-swal-popup',
                title: 'byzunash-swal-title',
                htmlContainer: 'byzunash-swal-html',
                confirmButton: 'byzunash-swal-confirm-btn'
            },
            confirmButtonText: 'Understood'
        });
    },

    // Confirmation Modal (e.g. for clearing bag)
    confirm(title, html, confirmText = 'Yes, Proceed', cancelText = 'Cancel') {
        return Swal.fire({
            icon: 'question',
            title: title,
            html: html,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: cancelText,
            customClass: {
                popup: 'byzunash-swal-popup',
                title: 'byzunash-swal-title',
                htmlContainer: 'byzunash-swal-html',
                confirmButton: 'byzunash-swal-confirm-btn',
                cancelButton: 'byzunash-swal-cancel-btn'
            }
        });
    },

    // Cart Notification with Action
    cartAdded(product) {
        return Swal.fire({
            title: 'Added to Shopping Bag',
            html: `
                <div style="display: flex; align-items: center; gap: 14px; text-align: left; padding: 10px 0;">
                    <img src="${product.image}" style="width: 60px; height: 75px; object-fit: cover; border-radius: 6px; border: 1px solid rgba(197, 161, 107, 0.4);" />
                    <div>
                        <div style="font-family: 'Playfair Display', serif; font-weight: 600; font-size: 15px; color: #FFFFFF;">${product.name}</div>
                        <div style="color: #C5A16B; font-weight: 700; margin-top: 4px; font-size: 14px;">PKR ${Number(product.price).toLocaleString()}</div>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Checkout Now',
            cancelButtonText: 'Continue Browsing',
            customClass: {
                popup: 'byzunash-swal-popup',
                title: 'byzunash-swal-title',
                htmlContainer: 'byzunash-swal-html',
                confirmButton: 'byzunash-swal-confirm-btn',
                cancelButton: 'byzunash-swal-cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/checkout';
            }
        });
        if (window.Alpine && Alpine.store('cart')) {
            Alpine.store('cart').isOpen = true;
        }
    }
};

// ========================================================
// ALPINE THEME STORE (Light / Warm Dark Atelier)
// ========================================================
Alpine.store('theme', {
    current: localStorage.getItem('byzunash_theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),

    init() {
        this.apply(this.current);
    },

    toggle() {
        this.current = this.current === 'dark' ? 'light' : 'dark';
        this.apply(this.current);
        setTimeout(() => {
            if (window.refreshLucideIcons) window.refreshLucideIcons();
        }, 50);
    },

    apply(theme) {
        this.current = theme;
        localStorage.setItem('byzunash_theme', theme);
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
});

// ========================================================
// ALPINE CART STORE
// ========================================================
function getNormalizedCartItems() {
    try {
        const raw = JSON.parse(localStorage.getItem('byzunash_cart') || '[]');
        if (!Array.isArray(raw)) return [];
        const merged = [];
        for (const item of raw) {
            const resolvedVar = (item.variant || '').trim();
            const existing = merged.find(m => m.id === item.id && ((m.variant || '').trim()) === resolvedVar);
            if (existing) {
                existing.quantity = (parseInt(existing.quantity, 10) || 1) + (parseInt(item.quantity, 10) || 1);
            } else {
                merged.push({
                    ...item,
                    key: `${item.id}-${resolvedVar || 'default'}`,
                    quantity: Math.max(1, parseInt(item.quantity, 10) || 1)
                });
            }
        }
        return merged;
    } catch (e) {
        return [];
    }
}

Alpine.store('cart', {
    items: getNormalizedCartItems(),
    isOpen: false,

    init() {
        this.deduplicate();
    },

    save() {
        localStorage.setItem('byzunash_cart', JSON.stringify(this.items));
    },

    deduplicate() {
        const merged = [];
        for (const item of this.items) {
            const resolvedVar = (item.variant || '').trim();
            const existing = merged.find(m => m.id === item.id && ((m.variant || '').trim()) === resolvedVar);
            if (existing) {
                existing.quantity = (parseInt(existing.quantity, 10) || 1) + (parseInt(item.quantity, 10) || 1);
            } else {
                merged.push({
                    ...item,
                    key: `${item.id}-${resolvedVar || 'default'}`,
                    quantity: Math.max(1, parseInt(item.quantity, 10) || 1)
                });
            }
        }
        this.items = merged;
        this.save();
    },

    addItem(product, variant = null, quantity = 1, showPrompt = false, customAttributes = {}) {
        const qty = Math.max(1, parseInt(quantity, 10) || 1);

        // Normalize / resolve variant name consistently
        let resolvedVariant = variant;
        if (!resolvedVariant && product.colors && product.colors.length > 0) {
            resolvedVariant = typeof product.colors[0] === 'string' ? product.colors[0] : (product.colors[0]?.name || null);
        }
        resolvedVariant = resolvedVariant ? String(resolvedVariant).trim() : null;

        const engravingKey = customAttributes.engraved_name ? `engraved-${customAttributes.engraved_name.trim().toLowerCase()}` : '';
        const itemKey = `${product.id}-${resolvedVariant || 'default'}${engravingKey ? '-' + engravingKey : ''}`;

        // Match existing item by key
        const existing = this.items.find(item => item.key === itemKey);

        if (existing) {
            existing.quantity = (parseInt(existing.quantity, 10) || 0) + qty;
            existing.key = itemKey;
            if (resolvedVariant) existing.variant = resolvedVariant;
            if (customAttributes.engraved_name) existing.engraved_name = customAttributes.engraved_name;
            if (customAttributes.allowed_payment_methods) existing.allowed_payment_methods = customAttributes.allowed_payment_methods;
            else if (product.allowed_payment_methods) existing.allowed_payment_methods = product.allowed_payment_methods;
            if (product.custom_shipping_charge !== undefined) existing.custom_shipping_charge = product.custom_shipping_charge;
            if (product.is_free_shipping !== undefined) existing.is_free_shipping = Boolean(product.is_free_shipping);
            if (product.weight_kg !== undefined) existing.weight_kg = product.weight_kg;
        } else {
            const itemPrice = customAttributes.price !== undefined ? Number(customAttributes.price) : Number(product.price);
            const itemPaymentMethods = customAttributes.allowed_payment_methods || product.allowed_payment_methods || 'all';

            this.items.push({
                key: itemKey,
                id: product.id,
                name: product.name,
                price: itemPrice,
                originalPrice: product.original_price ? Number(product.original_price) : null,
                image: product.image,
                category: product.category_name || product.category,
                variant: resolvedVariant,
                engraved_name: customAttributes.engraved_name || null,
                quantity: qty,
                allowed_payment_methods: itemPaymentMethods,
                custom_shipping_charge: (product.custom_shipping_charge !== null && product.custom_shipping_charge !== undefined && product.custom_shipping_charge !== '') ? Number(product.custom_shipping_charge) : null,
                is_free_shipping: Boolean(product.is_free_shipping),
                weight_kg: product.weight_kg ? Number(product.weight_kg) : 0.50
            });
        }
        this.save();
        this.refreshIcons();

        if (showPrompt) {
            window.ZunashAlert.cartAdded(product);
        } else {
        // Standard smooth luxury ecommerce behavior: toast notification + open slide-over cart drawer
        if (window.ZunashAlert) {
            window.ZunashAlert.toast(`"${product.name}" added to shopping bag.`, 'success');
            this.isOpen = true;
        }
        this.isOpen = true;
    },

    updateQuantity(key, quantity) {
        const item = this.items.find(i => i.key === key);
        if (item) {
            item.quantity = Math.max(1, quantity);
            this.save();
        }
    },

    removeItem(key) {
        this.items = this.items.filter(i => i.key !== key);
        this.save();
        window.ZunashAlert.toast('Item removed from shopping bag.', 'info');
    },

    confirmClear() {
        window.ZunashAlert.confirm(
            'Clear Shopping Bag?',
            'Are you sure you want to remove all handcrafted pieces from your bag?',
            'Yes, Clear Bag',
            'Keep Items'
        ).then((result) => {
            if (result.isConfirmed) {
                this.items = [];
                this.save();
                window.ZunashAlert.toast('Your shopping bag has been cleared.', 'info');
            }
        });
    },

    clear() {
        this.items = [];
        this.save();
    },

    get count() {
        return this.items.reduce((total, item) => total + item.quantity, 0);
    },

    get subtotal() {
        return this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
    },

    appliedCoupon: JSON.parse(localStorage.getItem('byzunash_coupon') || 'null'),

    applyCoupon(code, percent, label = 'Promotional Discount') {
        this.appliedCoupon = { code: code.toUpperCase(), percent: Number(percent), label: label };
        localStorage.setItem('byzunash_coupon', JSON.stringify(this.appliedCoupon));
        window.ZunashAlert.toast(`Voucher "${code.toUpperCase()}" applied (${percent}% Off)!`, 'success');
        this.isOpen = true;
    },

    removeCoupon() {
        this.appliedCoupon = null;
        localStorage.removeItem('byzunash_coupon');
        window.ZunashAlert.toast('Voucher removed.', 'info');
    },

    get discount() {
        if (!this.appliedCoupon || !this.appliedCoupon.percent) return 0;
        return Math.round(this.subtotal * (this.appliedCoupon.percent / 100));
    },

    get hasPrepaidOnly() {
        return this.items.some(i => i.allowed_payment_methods === 'prepaid_only');
    },

    get hasCodOnly() {
        return this.items.some(i => i.allowed_payment_methods === 'cod_only');
    },

    get isComplimentaryShipping() {
        return this.items.length > 0 && this.items.every(i => i.is_free_shipping);
    },

    get shipping() {
        if (this.subtotal === 0) return 0;

        // If all items have guaranteed free shipping
        if (this.isComplimentaryShipping) return 0;

        // Check if any item has custom shipping charge
        let maxCustomShipping = 0;
        let hasCustomShipping = false;
        for (const item of this.items) {
            if (item.custom_shipping_charge && item.custom_shipping_charge > 0) {
                hasCustomShipping = true;
                if (item.custom_shipping_charge > maxCustomShipping) {
                    maxCustomShipping = item.custom_shipping_charge;
                }
            }
        }

        const threshold = (typeof window.BYZUNASH_FREE_SHIPPING_THRESHOLD === 'number') 
            ? window.BYZUNASH_FREE_SHIPPING_THRESHOLD 
            : 5000;

        // If cart has reached free shipping threshold AND no custom shipping item overrides it
        if (threshold > 0 && this.subtotal >= threshold && !hasCustomShipping) {
            return 0;
        }

        if (hasCustomShipping) {
            return maxCustomShipping;
        }

        const defaultRate = (typeof window.BYZUNASH_FLAT_SHIPPING_RATE === 'number')
            ? window.BYZUNASH_FLAT_SHIPPING_RATE
            : 250;

        return (threshold > 0 && this.subtotal >= threshold) ? 0 : defaultRate;
    },

    get total() {
        return Math.max(0, this.subtotal - this.discount + this.shipping);
    },

    addCustomBundle(name, items, bundlePrice, originalPrice, image = null) {
        const bundleKey = 'custom-bundle-' + Date.now();
        const itemsSummary = items.map(i => i.name).join(' + ');
        this.items.push({
            key: bundleKey,
            id: bundleKey,
            name: name,
            price: Number(bundlePrice),
            originalPrice: Number(originalPrice),
            image: image || (items[0] ? items[0].image : '/images/brand/artisan-craft.jpg'),
            category: 'Custom Atelier Bundle',
            variant: itemsSummary,
            quantity: 1
        });
        this.save();
        this.refreshIcons();
        window.ZunashAlert.toast(`Custom Pair "${name}" added to shopping bag!`, 'success');
        this.isOpen = true;
    },

    addVolumeItem(product, quantity, discountPercent) {
        const discountedPrice = Math.round(product.price * (1 - (discountPercent / 100)));
        const itemKey = `${product.id}-tier-${quantity}`;
        const existing = this.items.find(item => item.key === itemKey);

        if (existing) {
            existing.quantity += quantity;
        } else {
            this.items.push({
                key: itemKey,
                id: product.id,
                name: `${product.name} (Tier Save ${discountPercent}%)`,
                price: discountedPrice,
                originalPrice: Number(product.price),
                image: product.image,
                category: product.category_name || product.category,
                variant: `Pack of ${quantity} (${discountPercent}% Off)`,
                quantity: quantity
            });
        }
        this.save();
        this.refreshIcons();
        window.ZunashAlert.toast(`Added ${quantity}x "${product.name}" with ${discountPercent}% Volume Savings!`, 'success');
        this.isOpen = true;
    },

    refreshIcons() {
        setTimeout(() => {
            createIcons({ icons: iconSet });
        }, 50);
    }
});

// ========================================================
// ALPINE WISHLIST STORE
// ========================================================
Alpine.store('wishlist', {
    items: JSON.parse(localStorage.getItem('byzunash_wishlist') || '[]'),

    save() {
        localStorage.setItem('byzunash_wishlist', JSON.stringify(this.items));
    },

    has(id) {
        return this.items.some(item => item.id === id);
    },

    toggle(product) {
        if (this.has(product.id)) {
            this.items = this.items.filter(item => item.id !== product.id);
            this.save();
            window.ZunashAlert.toast(`"${product.name}" removed from wishlist.`, 'info');
        } else {
            this.items.push({
                id: product.id,
                name: product.name,
                price: Number(product.price),
                originalPrice: product.original_price ? Number(product.original_price) : null,
                image: product.image,
                category: product.category_name || product.category,
                slug: product.slug
            });
            this.save();
            window.ZunashAlert.toast(`"${product.name}" saved to your wishlist.`, 'success');
        }
    },

    remove(id) {
        this.items = this.items.filter(item => item.id !== id);
        this.save();
        window.ZunashAlert.toast('Item removed from wishlist.', 'info');
    },

    get count() {
        return this.items.length;
    }
});

// Toast notification store fallback
Alpine.store('toast', {
    show(msg, type = 'success') {
        window.ZunashAlert.toast(msg, type);
    },
    hide() {}
});

// Start Alpine
Alpine.start();

// ========================================================
// SCROLL REVEAL INTERSECTION OBSERVER
// ========================================================
function initScrollReveal() {
    const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
    
    if (!('IntersectionObserver' in window)) {
        revealElements.forEach(el => el.classList.add('revealed'));
        return;
    }

    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -60px 0px',
        threshold: 0.12
    };

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                obs.unobserve(entry.target);
            }
        });
    }, observerOptions);

    revealElements.forEach(el => observer.observe(el));
}

// Initialize Lucide Icons & Scroll Reveal on DOM Load
document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons: iconSet });
    initScrollReveal();
});

// Global icon refresh function
window.refreshLucideIcons = () => {
    createIcons({ icons: iconSet });
};

window.refreshScrollReveal = initScrollReveal;
