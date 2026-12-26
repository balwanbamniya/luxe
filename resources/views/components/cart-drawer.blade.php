<div x-show="$store.bag.open"
     x-cloak
     @keydown.escape.window="$store.bag.toggle(false)"
     class="fixed inset-0 z-50 overflow-hidden"
     aria-labelledby="bag-drawer-title"
     role="dialog"
     aria-modal="true">

    <!-- Backdrop -->
    <div x-show="$store.bag.open"
         x-transition.opacity
         @click="$store.bag.toggle(false)"
         class="fixed inset-0 bg-black/45 backdrop-blur-[1px]"></div>

    <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
        <div x-show="$store.bag.open"
             x-transition:enter="transform transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transform transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="w-screen max-w-md bg-luxe-bg border-l border-luxe-border flex flex-col justify-between shadow-2xl">

            <!-- Drawer Header -->
            <div class="px-6 py-5 border-b border-luxe-border flex items-center justify-between bg-white">
                <div>
                    <h2 id="bag-drawer-title" class="text-xs font-medium uppercase tracking-[0.22em]">
                        Shopping Bag (<span class="tabular-nums" x-text="$store.bag.state.item_count || 0"></span>)
                    </h2>
                </div>
                <button type="button"
                        @click="$store.bag.toggle(false)"
                        class="text-xs uppercase tracking-[0.18em] text-luxe-muted hover:text-luxe-ink cursor-pointer">
                    Close ✕
                </button>
            </div>

            <!-- Free Shipping Progress Bar -->
            <div class="px-6 py-3 bg-luxe-surface border-b border-luxe-border text-[11px] tracking-wide">
                <template x-if="$store.bag.state.free_shipping_progress >= 100">
                    <p class="text-luxe-success font-medium">Complimentary Express Atelier Shipping Unlocked</p>
                </template>
                <template x-if="$store.bag.state.free_shipping_progress < 100">
                    <p class="text-luxe-muted">
                        Add <span class="font-medium text-luxe-ink tabular-nums" x-text="$store.bag.state.free_shipping_remaining_formatted"></span> more for complimentary express delivery.
                    </p>
                </template>
                <div class="mt-2 h-0.5 w-full bg-stone-300 overflow-hidden">
                    <div class="h-full bg-luxe-ink transition-all duration-500"
                         :style="`width: ${Math.min(100, $store.bag.state.free_shipping_progress || 0)}%`"></div>
                </div>
            </div>

            <!-- Items List -->
            <div class="flex-1 overflow-y-auto px-6 py-5 divide-y divide-luxe-border">
                <template x-if="!$store.bag.state.items || $store.bag.state.items.length === 0">
                    <div class="py-20 text-center space-y-5">
                        <p class="font-serif text-2xl font-light text-luxe-muted italic">Your shopping bag is empty.</p>
                        <a href="{{ route('shop.index') }}" @click="$store.bag.toggle(false)" class="btn-luxe-outline">
                            Explore Collection
                        </a>
                    </div>
                </template>

                <template x-for="item in $store.bag.state.items" :key="item.id">
                    <div class="py-5 first:pt-0 flex gap-4">
                        <a :href="item.url" class="w-20 h-28 bg-luxe-surface shrink-0 overflow-hidden block">
                            <img :src="item.image_url" :alt="item.name" class="w-full h-full object-cover">
                        </a>
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start gap-2">
                                    <a :href="item.url" class="text-xs font-medium leading-snug hover:underline" x-text="item.name"></a>
                                    <button type="button"
                                            @click="$store.bag.removeItem(item.id)"
                                            class="text-[11px] text-luxe-muted hover:text-luxe-danger cursor-pointer"
                                            aria-label="Remove item">
                                        Remove
                                    </button>
                                </div>
                                <p class="mt-1 text-[11px] text-luxe-muted tracking-wide">
                                    <span x-text="item.color_name"></span> · Size <span x-text="item.size"></span>
                                </p>
                            </div>

                            <div class="mt-3 flex items-center justify-between">
                                <div class="inline-flex items-center border border-luxe-border bg-white">
                                    <button type="button"
                                            @click="$store.bag.updateQuantity(item.id, item.quantity - 1)"
                                            class="w-7 h-7 text-xs hover:bg-luxe-surface cursor-pointer">−</button>
                                    <span class="w-8 text-center text-xs tabular-nums" x-text="item.quantity"></span>
                                    <button type="button"
                                            @click="$store.bag.updateQuantity(item.id, item.quantity + 1)"
                                            class="w-7 h-7 text-xs hover:bg-luxe-surface cursor-pointer">+</button>
                                </div>
                                <span class="text-xs font-medium tabular-nums" x-text="item.line_total_formatted"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Summary & Checkout Footer -->
            <div x-show="$store.bag.state.items && $store.bag.state.items.length > 0"
                 class="border-t border-luxe-border bg-white px-6 py-5 space-y-4">

                <!-- Coupon Form -->
                <div>
                    <template x-if="$store.bag.state.coupon_code">
                        <div class="flex items-center justify-between bg-luxe-surface px-3.5 py-2 text-xs">
                            <span>Privilege <strong x-text="$store.bag.state.coupon_code"></strong> applied</span>
                            <button type="button" @click="$store.bag.removeCoupon()" class="text-[11px] uppercase tracking-wider underline cursor-pointer">Remove</button>
                        </div>
                    </template>
                    <template x-if="!$store.bag.state.coupon_code">
                        <form @submit.prevent="$store.bag.applyCoupon()" class="flex gap-2">
                            <input type="text"
                                   x-model="$store.bag.couponInput"
                                   placeholder="Promo code (e.g. LUXE10)"
                                   class="flex-1 border border-luxe-border px-3 py-2 text-xs uppercase tracking-wider focus:border-luxe-ink focus:outline-none">
                            <button type="submit" class="px-4 py-2 border border-luxe-ink text-[10px] font-medium uppercase tracking-[0.18em] hover:bg-luxe-ink hover:text-luxe-bg transition-colors cursor-pointer">
                                Apply
                            </button>
                        </form>
                    </template>
                </div>

                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between text-luxe-muted">
                        <span>Subtotal</span>
                        <span class="tabular-nums text-luxe-ink" x-text="$store.bag.state.subtotal_formatted"></span>
                    </div>
                    <template x-if="$store.bag.state.discount_total > 0">
                        <div class="flex justify-between text-luxe-success">
                            <span>Privilege Reduction</span>
                            <span class="tabular-nums" x-text="'−' + $store.bag.state.discount_formatted"></span>
                        </div>
                    </template>
                    <div class="flex justify-between text-luxe-muted">
                        <span>Shipping</span>
                        <span class="tabular-nums text-luxe-ink" x-text="$store.bag.state.shipping_formatted"></span>
                    </div>
                    <div class="pt-2.5 border-t border-luxe-border flex justify-between text-sm font-medium">
                        <span>Estimated Total</span>
                        <span class="tabular-nums" x-text="$store.bag.state.grand_total_formatted"></span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <a href="{{ route('cart.index') }}" class="btn-luxe-outline px-3 py-3 text-center">
                        View Bag
                    </a>
                    <a href="{{ route('checkout.index') }}" class="btn-luxe px-3 py-3 text-center">
                        Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
