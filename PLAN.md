# LUXE — Architectural & Implementation Plan

**LUXE** is a production-grade, portfolio-ready luxury fashion e-commerce platform inspired by contemporary editorial fashion houses (**Zara, COS, Massimo Dutti, Aesop**). Built with **PHP 8.3+, Laravel 12, MySQL 8.0, Tailwind CSS, Alpine.js, and Razorpay**.

---

## 1. Product Vision & Design Direction

- **Brand Positioning**: Minimalist architectural luxury — quiet confidence, generous negative space, crisp `0px` edges, warm alabaster (`#F7F5F0`) and obsidian (`#0F0F0E`) contrast, and `3:4` editorial fashion photography.
- **Typography**:
  - **Display Serif**: *Cormorant Garamond* for hero statements, collection titles, and product headings.
  - **UI Grotesque**: *Plus Jakarta Sans* with tracked uppercase micro-labels (`0.18em`) and `tabular-nums` for prices, inventory, and financial reporting.
- **Responsive Experience**: Mobile-first editorial layouts, slide-over shopping bag drawer, touch-friendly variant selectors, and accessible keyboard navigation.

---

## 2. Technology Stack

| Layer | Technology | Purpose |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 12 (PHP 8.3+) | Routing, MVC, Eloquent ORM, Policies, FormRequests, Caching, Queues |
| **Database** | MySQL 8.0 | Normalized 20-table relational schema with row-level transaction locks |
| **Frontend Styling** | Tailwind CSS (Vite) | Bespoke LUXE editorial design tokens & utility system |
| **Frontend Interactivity** | Alpine.js 3 + Fetch API | Reactive cart drawer, variant matrix, gallery zoom, search overlay |
| **Payments** | Razorpay Orders API & Checkout.js | Server-side order creation & HMAC-SHA256 cryptographic signature verification |
| **Media Pipeline** | PHP GD (`ImageOptimizationService`) | Secure upload re-encoding, EXIF stripping, and automatic WebP conversion |
| **Infrastructure** | Docker Compose (Nginx + PHP-FPM + MySQL) | Reproducible local & CI runtime bound safely to `127.0.0.1` |

---

## 3. Domain Architecture

```
app/
├── Enums/                     # OrderStatus, PaymentStatus, PaymentMethod, CouponType
├── Http/
│   ├── Controllers/
│   │   ├── Auth/              # Registration, Session Login/Logout, Password Security
│   │   ├── Account/           # Dashboard, Profile, Addresses, Orders & Tracking, Wishlist, Reviews
│   │   ├── Admin/             # Analytics, Products, Categories, Inventory, Orders, Customers, Coupons, Banners, Currencies, Reports
│   │   └── Storefront/        # Home, Shop, Product, Cart, Checkout, Payment (Razorpay), Currency, Newsletter, SEO
│   ├── Middleware/            # SetCurrencyContext, EnsureUserIsAdmin, SecurityHeaders
│   └── Requests/              # Dedicated FormRequest validation classes per write endpoint
├── Models/                    # 20 Eloquent models with strict typing, scopes, and relationships
├── Policies/                  # OrderPolicy, AddressPolicy (strict tenant isolation)
└── Services/
    ├── AnalyticsService.php           # Admin KPIs, 30-day revenue series, CSV report builder
    ├── CartService.php                # Session/DB hybrid persistence, guest-to-user merge, coupon engine
    ├── CheckoutService.php            # Atomic order creation, stock lock/deduction, status history
    ├── CurrencyService.php            # INR (₹) / USD ($) conversion, explicit price overrides, checkout lock
    ├── ImageOptimizationService.php   # Validated upload sanitization, resizing & WebP generation
    └── RazorpayService.php            # Server-side Razorpay Order creation & HMAC-SHA256 verification
```

---

## 4. Normalized Database Schema (20 Domain Tables)

1. `roles` — Role definitions (`admin`, `customer`)
2. `users` — Accounts with role FK, contact info, active flag, login audit
3. `currency_settings` — `INR` & `USD` configuration, exchange rates, shipping flat rates & free-shipping thresholds
4. `categories` — Hierarchical fashion collections with slugs & SEO metadata
5. `products` — Core catalog items with INR base/sale prices, optional explicit USD base/sale overrides, editorial descriptions, fabric/care notes, and SEO metadata
6. `product_images` — Multi-angle product photography with primary/hover ordering, color association, and WebP paths
7. `product_variants` — SKU-level size & color combinations with optional variant price overrides
8. `inventories` — 1:1 normalized stock ledger per variant (`quantity`, `reserved_quantity`, `low_stock_threshold`)
9. `coupons` — Percentage & fixed-amount promotions with currency-aware minimums, caps, usage limits, and validity windows
10. `carts` — Persistent customer & guest shopping bags with active currency & applied coupon
11. `cart_items` — Line items referencing exact `product_variant_id`
12. `addresses` — Customer saved shipping & billing addresses
13. `orders` — Immutable financial & currency snapshots, 7-stage fulfillment status, carrier tracking, and address JSON snapshots
14. `order_items` — Purchased SKU/size/color/price snapshots
15. `order_status_histories` — Timestamped audit trail powering customer parcel tracking
16. `payments` — Razorpay & COD payment ledger with unique `razorpay_payment_id`, `idempotency_key`, `amount_minor` (paise/cents), and gateway audit payload
17. `wishlists` — Saved luxury pieces per authenticated customer
18. `reviews` — Verified-purchase customer ratings and moderated reviews
19. `banners` — Admin-managed homepage hero & editorial promotional banners
20. `newsletter_subscribers` — Brand journal & private sale subscriber list

---

## 5. Multi-Currency & Razorpay Security Guarantees

### Multi-Currency (`INR ₹` & `USD $`)
- Prices resolve in priority order: **Variant Currency Override** → **Product Explicit Currency Price** → **Base INR × Configurable Exchange Rate**.
- **Checkout Currency Lock**: Active currency is snapshotted onto the Cart and Order upon entering checkout; the currency switcher locks on checkout routes so totals never silently change mid-payment.

### Razorpay Payment Verification
- Secret key (`RAZORPAY_KEY_SECRET`) resides strictly in backend environment variables.
- Backend creates the Razorpay Order (`amount_minor` in paise/cents + `currency`) and stores the expected `razorpay_order_id` and `amount_minor`.
- Verification runs inside a `DB::transaction()` with `SELECT ... FOR UPDATE` row locking:
  1. Rejects replay/duplicate attempts (`payment_status === 'paid'` or existing `razorpay_payment_id`).
  2. Verifies cryptographic signature via `hash_equals(hash_hmac('sha256', "$orderId|$paymentId", $secret), $signature)`.
  3. Confirms exact order & amount match before marking `Confirmed`, deducting variant inventory, and clearing the cart.

---

## 6. Phased Delivery Roadmap

- [x] **Phase 1**: Project inspection, `PLAN.md`, Dockerized PHP 8.3 + MySQL 8.0 + Nginx runtime, Laravel 12 + Tailwind + Alpine.js scaffolding.
- [ ] **Phase 2**: Normalized 20-table MySQL migrations, Eloquent models, relationships, and realistic luxury catalog & editorial imagery seeders.
- [ ] **Phase 3**: Editorial UI design system, reusable Blade components, responsive storefront templates (Home, Shop, Product Detail).
- [ ] **Phase 4**: Domain services (`CurrencyService`, `CartService`, `ImageOptimizationService`) and catalog filtering/sorting/search controllers.
- [ ] **Phase 5**: Authentication, Customer Account & 7-stage Order Tracking, Cart Drawer, Checkout, and Razorpay Test Mode integration.
- [ ] **Phase 6**: Complete 10-module Admin Dashboard (Analytics, Products, Categories, Inventory, Orders, Customers, Coupons, Banners, Currencies, CSV Sales Reports).
- [ ] **Phase 7**: Technical SEO (JSON-LD, Open Graph, Canonical, Sitemap, Robots), Security hardening (Headers, Policies, Rate Limiting), and N+1/Cache optimization.
- [ ] **Phase 8**: Automated Unit & Feature test suite + live end-to-end browser verification.
- [ ] **Phase 9**: High-resolution UI screenshots, comprehensive `README.md`, `.env.example`, `LICENSE` (MIT), and final GitHub readiness audit.
