import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

async function jsonRequest(url, method = 'POST', payload = null) {
    const options = {
        method,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken(),
        },
    };
    if (payload !== null && method !== 'GET') {
        options.body = JSON.stringify(payload);
    }
    const response = await fetch(url, options);
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
        throw new Error(data.message || 'Unable to complete request.');
    }
    return data;
}

document.addEventListener('alpine:init', () => {
    Alpine.store('toast', {
        items: [],
        push(message, type = 'dark') {
            const id = Date.now() + Math.random();
            this.items.push({ id, message, type });
            setTimeout(() => {
                this.items = this.items.filter((t) => t.id !== id);
            }, 3800);
        },
    });

    Alpine.store('bag', {
        open: false,
        loading: false,
        state: window.__LUXE_CART__ || {
            items: [],
            item_count: 0,
            currency_code: 'INR',
            currency_symbol: '₹',
            subtotal_formatted: '₹0.00',
            discount_formatted: '₹0.00',
            shipping_formatted: '₹0.00',
            grand_total_formatted: '₹0.00',
            discount_total: 0,
            coupon_code: null,
            free_shipping_progress: 0,
            free_shipping_remaining_formatted: null,
        },
        couponInput: '',

        toggle(force = null) {
            this.open = force !== null ? force : !this.open;
        },

        sync(cartPayload) {
            if (cartPayload) {
                this.state = cartPayload;
            }
        },

        async addItem(variantId, quantity = 1) {
            this.loading = true;
            try {
                const res = await jsonRequest('/cart/items', 'POST', {
                    product_variant_id: variantId,
                    quantity: quantity,
                });
                this.sync(res.cart);
                this.open = true;
                Alpine.store('toast').push(res.message || 'Added to shopping bag.');
            } catch (err) {
                Alpine.store('toast').push(err.message, 'error');
            } finally {
                this.loading = false;
            }
        },

        async updateQuantity(itemId, quantity) {
            if (quantity < 1) {
                return this.removeItem(itemId);
            }
            this.loading = true;
            try {
                const res = await jsonRequest(`/cart/items/${itemId}`, 'PATCH', { quantity });
                this.sync(res.cart);
            } catch (err) {
                Alpine.store('toast').push(err.message, 'error');
            } finally {
                this.loading = false;
            }
        },

        async removeItem(itemId) {
            this.loading = true;
            try {
                const res = await jsonRequest(`/cart/items/${itemId}`, 'DELETE');
                this.sync(res.cart);
                Alpine.store('toast').push(res.message || 'Removed from bag.');
            } catch (err) {
                Alpine.store('toast').push(err.message, 'error');
            } finally {
                this.loading = false;
            }
        },

        async applyCoupon() {
            if (!this.couponInput.trim()) return;
            this.loading = true;
            try {
                const res = await jsonRequest('/cart/coupon', 'POST', {
                    code: this.couponInput.trim(),
                });
                this.sync(res.cart);
                this.couponInput = '';
                Alpine.store('toast').push(res.message || 'Privilege code applied.');
            } catch (err) {
                Alpine.store('toast').push(err.message, 'error');
            } finally {
                this.loading = false;
            }
        },

        async removeCoupon() {
            this.loading = true;
            try {
                const res = await jsonRequest('/cart/coupon', 'DELETE');
                this.sync(res.cart);
                Alpine.store('toast').push(res.message || 'Privilege code removed.');
            } catch (err) {
                Alpine.store('toast').push(err.message, 'error');
            } finally {
                this.loading = false;
            }
        },
    });

    Alpine.data('wishlistToggle', (productId, initiallySaved = false) => ({
        saved: initiallySaved,
        busy: false,
        async toggle() {
            if (this.busy) return;
            this.busy = true;
            try {
                const res = await jsonRequest(`/wishlist/toggle/${productId}`, 'POST');
                if (res.redirect) {
                    window.location.href = res.redirect;
                    return;
                }
                this.saved = Boolean(res.saved);
                const badge = document.getElementById('header-wishlist-count');
                if (badge && typeof res.count === 'number') {
                    badge.textContent = res.count;
                    badge.classList.toggle('hidden', res.count === 0);
                }
                Alpine.store('toast').push(res.message);
            } catch (err) {
                if (err.message.toLowerCase().includes('unauthenticated') || err.message.toLowerCase().includes('sign in')) {
                    window.location.href = '/login';
                    return;
                }
                Alpine.store('toast').push(err.message, 'error');
            } finally {
                this.busy = false;
            }
        },
    }));

    Alpine.data('productDetail', (config) => ({
        images: config.images || [],
        variants: config.variants || [],
        activeImageIndex: 0,
        lightboxOpen: false,
        selectedColor: config.initialColor || '',
        selectedSize: config.initialSize || '',
        quantity: 1,

        init() {
            if (!this.selectedColor && this.availableColors.length > 0) {
                this.selectedColor = this.availableColors[0].name;
            }
            this.ensureValidSize();
        },

        get availableColors() {
            const seen = new Map();
            this.variants.forEach((v) => {
                if (!seen.has(v.color_name)) {
                    seen.set(v.color_name, { name: v.color_name, hex: v.color_hex });
                }
            });
            return Array.from(seen.values());
        },

        get sizesForColor() {
            return this.variants.filter((v) => v.color_name === this.selectedColor);
        },

        get activeVariant() {
            return (
                this.variants.find(
                    (v) => v.color_name === this.selectedColor && v.size === this.selectedSize
                ) || this.sizesForColor[0] || null
            );
        },

        get maxQty() {
            return Math.max(1, Math.min(10, this.activeVariant ? this.activeVariant.stock : 1));
        },

        selectColor(colorName) {
            this.selectedColor = colorName;
            const matchingImgIdx = this.images.findIndex(
                (img) => img.color_name && img.color_name.toLowerCase() === colorName.toLowerCase()
            );
            if (matchingImgIdx !== -1) {
                this.activeImageIndex = matchingImgIdx;
            }
            this.ensureValidSize();
        },

        ensureValidSize() {
            const sizes = this.sizesForColor;
            const currentMatch = sizes.find((v) => v.size === this.selectedSize && v.stock > 0);
            if (!currentMatch) {
                const firstInStock = sizes.find((v) => v.stock > 0) || sizes[0];
                this.selectedSize = firstInStock ? firstInStock.size : '';
            }
            if (this.quantity > this.maxQty) {
                this.quantity = this.maxQty;
            }
        },

        selectSize(size) {
            this.selectedSize = size;
            if (this.quantity > this.maxQty) {
                this.quantity = this.maxQty;
            }
        },

        addToBag() {
            if (!this.activeVariant || this.activeVariant.stock < 1) return;
            Alpine.store('bag').addItem(this.activeVariant.id, this.quantity);
        },
    }));
});

Alpine.start();
