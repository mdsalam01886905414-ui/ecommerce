# Shopora — Online Shopping

**Shopora** is a professional, mobile-first e-commerce storefront built with Laravel + Blade. Bengali UI, Cash on Delivery, bKash & Nagad payments, wishlist, cart, checkout and order tracking — all in one clean design system.

> Shop Smart. Live Better.

## Features

- **Storefront** — hero banner, category grid, featured & latest products, promo banner
- **Shop** — search, category filter, price sorting, pagination, desktop sidebar filters
- **Product page** — breadcrumbs, discount badge, stock indicator, quantity stepper, sticky buy bar (mobile), trust badges
- **Cart** — quantity controls, free-shipping progress bar, order summary
- **Checkout** — delivery zone selection, COD / bKash / Nagad with TrxID, live total calculation
- **Account** — register/login, dashboard with order stats, address book, printable invoice, reorder, product reviews & ratings, profile & password management
- **Design** — indigo–violet gradient theme, Hind Siliguri + Plus Jakarta Sans, bottom tab bar on mobile, drawer menu, toast notifications, fully responsive

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Test user (from seeder): `test@example.com` / `password`

## Configuration

All shop settings live in `config/shop.php` and can be overridden via `.env`:

```
SHOP_NAME=Shopora
SHOP_PHONE=09638-000000
SHOP_EMAIL=support@shopora.com.bd
SHOP_BKASH=01XXXXXXXXX
SHOP_NAGAD=01XXXXXXXXX
```

Delivery charges: `inside` (৳60), `outside` (৳120), `free_over` (৳3000+ free).

## Notes

- The storefront CSS is a single hand-written file at `public/css/app.css` — **no npm/Vite build needed**.
- Product images: put files in `storage/app/public`, run `php artisan storage:link`, and set `products.image` to the path.
- The design system uses CSS custom properties at the top of `public/css/app.css` — change `--brand` / `--brand-2` to re-theme the whole store instantly.
