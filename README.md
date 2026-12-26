# LUXE — Architectural Luxury Fashion E-Commerce Platform

**LUXE** is a full-stack, production-grade luxury fashion e-commerce application engineered with **PHP 8.3+, Laravel 12, MySQL 8.0, Tailwind CSS, Alpine.js, and Razorpay**.

Designed with an editorial, quiet-luxury aesthetic inspired by **Zara Studio, COS, Massimo Dutti, and Aesop**, LUXE pairs a bespoke responsive storefront with a normalized 20-table relational database, dual-currency (`INR ₹` / `USD $`) pricing with checkout currency locking, cryptographically verified **Razorpay** test-mode payments, a 7-stage customer parcel tracking timeline, and a 10-module **Atelier Admin Console**.

---

## Project Screenshots

### Editorial Homepage & Campaign Hero
![LUXE Editorial Homepage](docs/screenshots/01-homepage.png)

### Filterable Collections & Multi-Currency (`INR ₹` / `USD $`) Catalogue
![LUXE Shop Catalogue](docs/screenshots/02-shop-catalog.png)

### Garment Detail, Multi-Image Gallery & Live Variant Stock Matrix
![LUXE Product Detail](docs/screenshots/03-product-detail.png)

### Reactive Slide-Over Shopping Bag Drawer & Privilege Codes
![LUXE Shopping Bag Drawer](docs/screenshots/04-bag-drawer.png)

### Verified Order Confirmation & Razorpay Settlement
![LUXE Order Confirmation](docs/screenshots/06-order-confirmation.png)

### Client Portal & 7-Stage Parcel Fulfillment Tracking
![LUXE Order Tracking](docs/screenshots/05-order-tracking.png)

### Atelier Admin Console & Multi-Currency Revenue Analytics
![LUXE Admin Analytics Console](docs/screenshots/07-admin-dashboard.png)

---

## Key Features

### Customer-Facing Storefront
- **Editorial Design System**: Warm alabaster (`#F7F5F0`) and obsidian (`#0F0F0E`) palette, *Cormorant Garamond* display typography paired with *Plus Jakarta Sans* interface micro-labels, `0px` architectural corners, `3:4` portrait product cards with secondary hover crossfades, and `tabular-nums` financial formatting.
- **Homepage Merchandising**: Admin-managed campaign hero, atelier signature pillars, New Arrivals, Featured Collections, mid-season promotional banners, Best Sellers, Brand Story (*The LUXE Atelier*), and Private Journal newsletter capture.
- **Advanced Catalogue Filtering**: Filter by collection hierarchy, currency-aware min/max price bounds, garment size (`XS`–`XL`, `One Size`), in-stock availability, curated edits (*New Season*, *Best Sellers*, *Archive Reductions*), full-text keyword search, and sorting.
- **Reactive Product Detail Page**: Multi-angle WebP gallery with click-to-zoom lightbox, colour hex swatches, live per-SKU stock status (*In Stock*, *Low Stock · Only X Left*, *Sold Out*), quantity bounds, AJAX Add-to-Bag, Wishlist bookmarking, composition/care accordions, and verified-purchase client reviews.
- **Hybrid Shopping Bag**: Persistent across guest sessions and authenticated accounts with automatic **guest-to-user cart merge on login/registration**, live AJAX slide-over drawer, complimentary express shipping progress bar, and percentage/fixed promotional codes.
- **Client Account & 7-Stage Order Tracking**: Profile & password security, multiple saved shipping/billing addresses, wishlist management, order history, and a timestamped visual fulfillment timeline (`Pending` → `Confirmed` → `Processing` → `Shipped` → `Out for delivery` → `Delivered` / `Cancelled`) with courier AWB tracking.

### Dual-Currency Engine (`INR ₹` & `USD $`)
- Switch seamlessly between **INR (`₹`)** and **USD (`$`)** from the utility header.
- Resolves prices in strict priority order: **Variant Currency Override** → **Explicit Product USD/INR Price** → **Base INR × Configurable Admin Exchange Rate**.
- **Checkout Currency Lock**: Active currency and exchange rate are snapshotted onto the Cart and Order upon entering `/checkout`; currency switching is locked during active checkout so totals never silently mutate mid-payment.

### Razorpay Payment Gateway Integration (Test Mode)
- **Backend Order Creation**: Server creates Razorpay orders (`amount_minor` in paise/cents + `currency`) using backend-only environment credentials (`RAZORPAY_KEY_SECRET` is never exposed to frontend code).
- **Cryptographic Verification & Idempotency**:
  - Executes inside a `DB::transaction()` with MySQL `SELECT ... FOR UPDATE` row-level locks.
  - Verifies `hash_equals(hash_hmac('sha256', "$razorpayOrderId|$razorpayPaymentId", $secret), $signature)`.
  - Validates exact `amount_minor` and `currency_code` against the locked order.
  - Prevents replay/duplicate charges via unique `razorpay_payment_id` constraints and idempotent state checks.
  - Atomically decrements SKU inventory and transitions order status to `Confirmed` **only** after verification succeeds.
- **Zero-Key Sandbox Simulator**: When `RAZORPAY_KEY_ID` is left blank in local/testing environments (`RAZORPAY_DEMO_FALLBACK=true`), LUXE activates a non-production Razorpay Test Simulator modal that exercises the exact same server-side HMAC-SHA256 verification, failure, and cancellation endpoints.

### 10-Module Atelier Admin Console (`/admin`)
1. **Executive Analytics**: Normalized INR + native INR/USD revenue KPIs, 14-day revenue velocity chart, low-stock SKU watch, top-performing garments, and recent orders.
2. **Product Management**: Create/edit garments, dual-currency pricing, SEO metadata, multi-image uploader with automatic **GD WebP conversion & EXIF stripping**, primary image selector, and SKU variant builder.
3. **Collection Categories**: Hierarchical categories, slugs, cover imagery, featured flags, and SEO fields.
4. **SKU Inventory Ledger**: Centralized stock matrix with low-stock/sold-out filtering and inline stock & threshold updates.
5. **Orders & Dispatch**: Filterable order ledger, payment gateway audit log, carrier/tracking assignment, and status workflow engine (with **automatic inventory restoration** when a stock-deducted order is cancelled).
6. **Client Directory**: Customer profiles, order histories, saved addresses, and account suspension/reactivation controls.
7. **Coupons & Privileges**: Percentage and fixed-amount promo codes with INR/USD minimums, caps, usage limits, and expiry windows.
8. **Homepage Banners**: Manage Hero, Promotional Strip, and Atelier Story banners with WebP uploads.
9. **Currencies & Shipping**: Configure live `INR` → `USD` exchange rates, flat shipping fees, and complimentary shipping thresholds with instant cache invalidation.
10. **Sales Reports & CSV Export**: Date-range revenue reporting, collection volume breakdown, and streaming **CSV ledger export**.

### SEO, Security & Performance
- **Technical SEO**: Clean slug URLs (`/shop/{category:slug}`, `/product/{product:slug}`), dynamic meta titles/descriptions, `<link rel="canonical">`, Open Graph & product price tags, Schema.org JSON-LD (`Product`, `AggregateRating`, `BreadcrumbList`, `Organization`), dynamic `/sitemap.xml`, and `/robots.txt`.
- **Security**: CSRF protection, dedicated validation rules, parameterized Eloquent queries, Blade XSS escaping, `bcrypt` password hashing, `EnsureUserIsAdmin` middleware + `OrderPolicy`/`AddressPolicy` tenant isolation, GD image re-encoding against polyglot uploads, endpoint rate limiting, and hardened HTTP headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`).
- **Performance**: `Model::preventLazyLoading()` enforced across development & test suites (zero N+1 queries), cached navigation/currency/banner/sitemap layers with Eloquent observer invalidation, and lightweight WebP assets.

---

## Technology Stack

- **Backend**: PHP 8.3, Laravel 12
- **Database**: MySQL 8.0
- **Frontend**: HTML5, Tailwind CSS v4 (Vite), Alpine.js 3, Vanilla Fetch API
- **Payments**: Razorpay Orders REST API & `checkout.js` (Test Mode)
- **Image Processing**: PHP GD (`ImageOptimizationService` → WebP)
- **Testing**: PHPUnit 11 (Unit & Feature test suites on MySQL 8.0)
- **Containerization**: Docker & Docker Compose (Nginx 1.27 + PHP 8.3-FPM + MySQL 8.0)

---

## Architecture Overview

```mermaid
flowchart TD
    Client["Browser (Blade + Tailwind CSS v4 + Alpine.js 3)"]
    Nginx["Nginx 1.27 (Gzip, Asset Caching)"]
    MW["Middleware (SecurityHeaders, CSRF, Auth, EnsureUserIsAdmin, SetCurrencyContext, Throttle)"]

    subgraph HTTP["Controllers"]
        Store["Storefront (Home, Shop, Product, Cart, Checkout, Payment, Currency, SEO)"]
        Acct["Client Portal (Account, Address, CustomerOrder, Wishlist)"]
        Admin["Admin Console (Dashboard, Product, Category, Inventory, Order, Customer, Coupon, Banner, Currency, Report)"]
    end

    subgraph Domain["Service Layer"]
        CurrSvc["CurrencyService"]
        CartSvc["CartService"]
        CheckSvc["CheckoutService"]
        RzpSvc["RazorpayService"]
        ImgSvc["ImageOptimizationService"]
        AnaSvc["AnalyticsService"]
    end

    DB[("MySQL 8.0 (20 Domain Tables)")]
    Rzp["Razorpay Orders & Payments API"]

    Client --> Nginx --> MW --> Store & Acct & Admin
    Store --> CurrSvc & CartSvc & CheckSvc & RzpSvc
    Acct --> CurrSvc & CartSvc
    Admin --> ImgSvc & AnaSvc & CurrSvc
    CurrSvc & CartSvc & CheckSvc & RzpSvc & AnaSvc --> DB
    RzpSvc <--> Rzp
```

---

## Database Schema Documentation

```mermaid
erDiagram
    ROLES ||--o{ USERS : assigns
    USERS ||--o{ ADDRESSES : saves
    USERS ||--o{ WISHLISTS : curates
    USERS ||--o{ REVIEWS : authors
    USERS ||--o{ ORDERS : places
    USERS ||--o| CARTS : owns
    CATEGORIES ||--o{ PRODUCTS : classifies
    PRODUCTS ||--o{ PRODUCT_IMAGES : galleries
    PRODUCTS ||--o{ PRODUCT_VARIANTS : options
    PRODUCT_VARIANTS ||--|| INVENTORIES : stock_ledger
    COUPONS ||--o{ CARTS : applies_to
    COUPONS ||--o{ ORDERS : redeemed_on
    CARTS ||--o{ CART_ITEMS : contains
    ORDERS ||--o{ ORDER_ITEMS : snapshots
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : audit_trail
    ORDERS ||--o{ PAYMENTS : settled_by
```

| Table | Responsibility |
| :--- | :--- |
| `roles` | System access roles (`admin`, `customer`) |
| `users` | Client and administrator credentials, contact details, active status, login timestamps |
| `currency_settings` | `INR` & `USD` symbols, exchange rates from INR, flat shipping, and free-shipping thresholds |
| `categories` | Hierarchical fashion collections with slugs, imagery, and SEO metadata |
| `products` | Master catalogue items with INR & optional explicit USD pricing, fabric/care notes, soft deletes |
| `product_images` | Ordered product photography with WebP paths, primary flags, and colour associations |
| `product_variants` | Purchasable SKUs (`size`, `color_name`, `color_hex`, optional price overrides) |
| `inventories` | Normalized 1:1 stock ledger per SKU (`quantity`, `reserved_quantity`, `low_stock_threshold`) |
| `coupons` | Percentage & fixed promotional codes with currency-specific minimums, caps, and validity windows |
| `carts` & `cart_items` | Persistent guest and authenticated shopping bags with locked currency & applied coupon |
| `addresses` | Customer address book entries (`shipping` / `billing`, default flag) |
| `orders` & `order_items` | Immutable financial, currency, exchange-rate, SKU, and JSON address snapshots |
| `order_status_histories` | Timestamped 7-stage fulfillment log powering customer parcel tracking |
| `payments` | Razorpay & COD payment ledger (`razorpay_order_id`, unique `razorpay_payment_id`, `amount_minor`, `idempotency_key`) |
| `wishlists` | Authenticated client saved products |
| `reviews` | Verified-purchase ratings and moderated client impressions |
| `banners` | Admin-managed homepage hero, promotional, and brand-story banners |
| `newsletter_subscribers` | Private journal email subscribers |

---

## Installation & Setup

### Option A: Docker Compose Quickstart (Recommended)

Requires **Docker**, **Docker Compose**, and **Node.js 20+**.

```bash
# 1. Clone the repository
git clone https://github.com/your-username/luxe.git
cd luxe

# 2. Create your environment file
cp .env.example .env

# 3. Install frontend dependencies & build production Vite assets
npm install
npm run build

# 4. Build and start PHP 8.3-FPM, Nginx, and MySQL 8.0 containers
docker compose up -d --build

# 5. Install Composer dependencies, generate app key, link storage, and seed MySQL
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan storage:link
docker compose exec app php artisan migrate --seed
```

Visit **`http://localhost:8080`** in your browser.

### Option B: Native PHP 8.2+ & MySQL 8.0 Setup

Requires **PHP 8.2+** (`pdo_mysql`, `gd` with WebP support, `bcmath`, `intl`, `mbstring`, `xml`, `zip`), **Composer 2**, **MySQL 8.0+**, and **Node.js 20+**.

```bash
cp .env.example .env
# Update DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env

composer install
php artisan key:generate
php artisan storage:link
npm install && npm run build

php artisan migrate --seed
php artisan serve --port=8080
```

---

## Razorpay Test Configuration

Configure your Razorpay **Test Mode** credentials in `.env`:

```dotenv
RAZORPAY_KEY_ID=rzp_test_your_key_id
RAZORPAY_KEY_SECRET=your_test_key_secret
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret
RAZORPAY_DEMO_FALLBACK=false
```

- When `RAZORPAY_KEY_ID` (`rzp_test_...`) and `RAZORPAY_KEY_SECRET` are set, LUXE creates live test orders against `https://api.razorpay.com/v1/orders` and launches official `checkout.razorpay.com/v1/checkout.js`.
- When `RAZORPAY_KEY_ID` is left empty in local development (`RAZORPAY_DEMO_FALLBACK=true`), LUXE automatically provides an interactive **Razorpay Test Mode Sandbox Modal** so you can test successful HMAC-verified authorizations, failed card declines, and user cancellations immediately without external API keys.

---

## Demo Credentials & Promo Codes

Seeded automatically via `php artisan migrate --seed`:

| Role | Portal URL | Email | Password |
| :--- | :--- | :--- | :--- |
| **Administrator** | `http://localhost:8080/admin` | `admin@luxe-atelier.test` | `LuxeAdmin@2026` |
| **Client (INR Orders)** | `http://localhost:8080/login` | `aria.mehta@example.com` | `LuxeClient@2026` |
| **Client (USD Orders)** | `http://localhost:8080/login` | `julien.laurent@example.com` | `LuxeClient@2026` |

**Active Promotional Privilege Codes:**
- `LUXE10` — 10% off orders above ₹8,000 / $100
- `ATELIER1500` — ₹1,500 / $20 fixed reduction on orders above ₹15,000 / $200
- `PRIVATE20` — 20% off orders above ₹25,000 / $300

---

## Running Automated Tests

The test suite runs against a dedicated `luxe_testing` MySQL 8.0 database with `Model::preventLazyLoading()` active:

```bash
# Via Docker Compose
docker compose exec app php artisan test

# Or natively
php artisan test
```

---

## License

Released under the [MIT License](LICENSE).
