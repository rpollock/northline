# Northline (Laravel)

Everyday vitamin and mineral storefront. The layout, checkout, and admin follow the Apex Pharma Laravel theme, with the research-peptide catalogue removed.

## Stack

- Laravel + Blade + Filament admin
- Checkout emails a payment link; Fena Open Banking (pay by bank) or Stripe on that link
- Stripe Checkout (optional cards)
- Royal Mail shipping labels / packing slips
- SQLite
- Tailwind CSS v4 + Vite

## Setup

```bash
cd northline
composer install
cp .env.example .env   # if needed
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Admin (Filament)

Panel: [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin)

| Email | Password |
|-------|----------|
| `admin@northline.test` | `password` |

On each order: **Print packing slip** and **Create Royal Mail label**.

## Payments (Fena pay-by-bank)

Checkout places the order unpaid and **emails a payment link immediately**. The customer pays from that link (UK Open Banking via Fena when keys are set). Shopify is not used for Fena.

From the Fena business portal (after director KYC) add:

```
FENA_INTEGRATION_ID=          # Terminal ID
FENA_INTEGRATION_SECRET=      # Terminal secret
FENA_BANK_ACCOUNT_ID=         # Receiving bank account ID in Fena
```

Public webhook: `POST /fena/webhook` (JWT `token`, HS512). After the customer approves in their bank app they return to `/checkout/fena/{order_number}`.

Without Fena keys, the emailed link still works in **local/dev** so you can test Royal Mail labels. There is no sort-code / bank-transfer step on checkout.

## Stripe (optional)

```
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

Webhook: `POST /stripe/webhook` (`checkout.session.completed`). Card processors often still decline this category; Fena pay-by-bank is the intended live path.

## Royal Mail / Special Delivery

Checkout offers **Special Delivery Guaranteed by 1pm** (£8.99, free over £200).

Admin (**Orders**): use **Create label** on the list, or open an order → **Create Royal Mail label** / **Print packing slip**.

```
ROYAL_MAIL_MODE=demo   # printable labels now (default)
# ROYAL_MAIL_MODE=live + CLIENT_ID / CLIENT_SECRET / ACCOUNT_NUMBER for API labels
ROYAL_MAIL_FREE_THRESHOLD=200
```

## Storefront routes

- `/` — homepage
- `/products` — catalogue
- `/products/{slug}` — product (add to basket)
- `/cart` — basket
- `/checkout` — address + Royal Mail service → emails payment link
- `/pay/{order}/{token}` — pay from the emailed link
- `/checkout/success` — confirmation
- `/admin` — Filament

## SEO / feeds

| URL | Purpose |
|-----|---------|
| `/robots.txt` | Crawl rules + sitemap pointer |
| `/llms.txt` | LLM-oriented site map of pages/products/news |
| `/sitemap.xml` | Sitemap index |
| `/sitemap-pages.xml` | Static pages |
| `/sitemap-products.xml` | Products (+ images) |
| `/sitemap-collections.xml` | Categories |
| `/sitemap-news.xml` | Articles (+ images) |
| `/feeds/google-merchant.xml` | Google Merchant / Shopping product feed |
| `/feeds/news.xml` | News RSS |

Storefront pages also emit canonical URLs, Open Graph / Twitter tags, and JSON-LD (`Organization`, `WebSite`, `Product`, `Article`, breadcrumbs). Cart/checkout are `noindex`.

Set production `APP_URL` before submitting sitemaps or product feeds.

## Google Analytics / Tags

Tags stay off until you add your own IDs:

```
GOOGLE_TAGS_ENABLED=false
GOOGLE_GA4_ID=
GOOGLE_ADS_ID=
GOOGLE_GT_ID=
GOOGLE_MC_ID=
GOOGLE_GTM_ID=
```

`gtag.js` loads sitewide. Checkout success also fires a GA4 `purchase` event with order line items.

## On-site analytics (Shopify-style)

Storefront page views are tracked first-party and shown in Filament admin:

- Dashboard widgets: live sessions, visitors today, 7-day views, top pages, recent views
- **Admin → Analytics → Page views** for the full log (device, browser, referrer, UTM)

Privacy-minded: visitor IDs are hashed; admin/cart APIs/bots are excluded. Open http://127.0.0.1:8000/admin after browsing the storefront.

## Notes

- Product data: `database/data/catalog.json`
- Discount `FIRST10` applies at checkout if the email is a newsletter subscriber
- Shopify theme remains in `../vitalean-theme`
