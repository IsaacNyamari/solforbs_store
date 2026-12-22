# SEO, Product Image Migration & Kenya Discoverability: Runbook

Covers what was audited, what was built, and how to deploy and operate it.
**Implemented** means it's in the code and covered by tests. **Needs configuration** means it's built but waits on credentials or business input.

---

## 1. Audit summary (as found)

| Area | Finding |
|---|---|
| Stack | Laravel 13, Livewire 4 single-file components, Flux, Tailwind, Pest 4, PHP 8.3, MySQL (local XAMPP), database queue/cache/session |
| Catalogue | 6,872 products, 198 brands, 339 categories, imported from the rapidtech.co.ke WooCommerce Store API (`products:import`) |
| Images | `products.image_url` (main) and `product_images.url` (gallery, usually duplicates the main image). All hot-linked from rapidtech.co.ke |
| URLs | `/product/{slug}`, `/category/{slug}`. No brand pages. No redirects when a slug changes |
| Titles | **Server HTML always said "Product - Store" / "Products - Store"**. The real title was only set later by JavaScript (`document.title`) |
| Canonical / robots | Canonical existed. Every page, including cart, checkout, login and search results, was `index, follow`. No staging protection |
| Structured data | Basic Product JSON-LD: price as a float, no seller, no shipping, no breadcrumbs, no Organization. Not HTML-escaped (`</script>` injection possible) |
| Listing pages | Infinite scroll only, so products past the first 24 weren't reachable through crawlable links. Random order per session |
| Sitemap | Present (index + chunks). Included categories whose products were inactive. No brands. Pointed `image:loc` at the external host |
| Delivery copy | Product page said **"Free delivery in Nairobi"**, but checkout charges KES 300 under KES 5,000. The claim didn't match what checkout charges |
| Security | **Livewire update requests from admin pages did not re-run the `admin` middleware** (only the first page load did) |
| Analytics | None |

---

## 2. What was implemented

### Technical SEO
- `App\Support\Seo` (request-scoped) + `<x-seo.meta>`: the **title, description, canonical, robots, Open Graph/Twitter cards and JSON-LD are now in the initial server HTML**. The JavaScript title hacks are gone.
- Product titles use the real brand/model, adding "Price in Kenya" only when it fits in ~60 characters. Meta descriptions combine the real price, stock state and the product's own summary.
- **Indexing policy:**
  - Indexed: home, product, category, brand, delivery, contact, and town pages that have their own content.
  - Noindex: internal search (`?q=`), cart, checkout, orders, account, auth and admin pages, town pages without content, and empty listings.
  - Filter and sort variants (`?sort=`, `?on_sale=`, tracking parameters) canonicalize to the plain listing URL.
  - Paginated pages (`?page=N`) canonicalize to themselves. Pages past the end return 404.
- `SEO_INDEXABLE` (defaults to true only when `APP_ENV=production`). When false, every page is `noindex, nofollow` and robots.txt has `Disallow: /`, so staging can't be indexed.
- **301 redirects for changed product slugs** (`product_redirects` table, filled automatically when a slug changes, including during re-imports). Unknown or inactive products return a real 404 and are never redirected to the home page.
- Optional canonical-host 301 (http→https, www→apex) via `SEO_REDIRECT_TO_CANONICAL_HOST`. In production, URLs are forced to https when `APP_URL` is https.

### Structured data (JSON-LD, all HTML-escaped)
- **Product**: name, description, url, images (local copies once migrated), sku, brand, category, and `aggregateRating` (only when real reviews exist).
- **Offer**:
  - `price` as a decimal string (`"4000.00"`), matching the displayed price.
  - `priceCurrency: KES` and `availability` from stock.
  - `seller` pointing to the store's OnlineStore entity.
  - `shippingDetails` publishes the KES 300 rate that applies anywhere in Kenya (destination KE). Free delivery only covers Nairobi orders of KES 5,000 or more, so the schema never claims free shipping nationwide.
  - `StrikethroughPrice` only for genuine discounts that are shown on the page.
  - `itemCondition` and delivery times appear only when configured.
- **BreadcrumbList** on product, category, brand and delivery pages. **ItemList** on listings. **OnlineStore + WebSite** on the home page.
- Not emitted because no real data exists: GTIN, MPN, return policy, LocalBusiness/addresses.

### Sitemaps
- `/sitemap.xml` is an index of static, categories, **brands**, and products in chunks of 1,000. Each part is cached for 1 hour.
- Only active products are listed, plus categories and brands that have active products. `lastmod` comes from real `updated_at` values. Image entries use the local copy once it's verified.
- robots.txt references the absolute sitemap URL and doesn't block CSS, JS or images.

### Kenya discoverability
- **Brand landing pages** `/brand/{slug}` (198 brands), with an intro built from real counts.
- Subcategory links, "Shop more" category/brand links, and stable related products (same category, closest price) instead of random ones.
- Search now also matches **SKU** and **brand name**.
- **Delivery page** `/delivery` shows the fee rule read from the same config checkout uses.
- Optional town pages `/delivery/{town}` come from `config/shop.php` → `service_areas` (**empty by default, so no doorway pages**). A town is indexed and added to the sitemap only when it has its own written `intro`.
- The incorrect "Free delivery in Nairobi" line was replaced with the accurate rule plus a link to `/delivery`.

### Image migration (built, safe, resumable)
- **`media_assets` table**: one row per distinct source URL (sha256 hash). The same file is downloaded once even though product and gallery rows both reference it.
  - Tracks: status (`pending/processing/completed/failed/missing`), attempts, permanent flag, error, checksum, MIME type, dimensions, sizes, and timestamps for the last attempt, download and verification.
- `products.image_asset_id` and `product_images.media_asset_id` link rows to their asset. **The original URL columns are never modified.**
- **Downloader (SSRF-hardened):**
  - https only, default ports, no credentials, optional host allowlist.
  - Rejects private, loopback, link-local, CGNAT, metadata (169.254.169.254), multicast, ULA and IPv4-mapped addresses.
  - Pins the connection to the vetted IP (prevents DNS rebinding).
  - Follows at most 3 redirects, re-vetting each one.
  - Connect timeout 5 s, total timeout 30 s, 10 MB limit enforced during the transfer, 40 MP pixel limit.
  - Detects the MIME type from the actual bytes and fully decodes the image with GD. HTML and other non-image content is rejected.
- **Processor:**
  - Atomic claim, so two workers never process the same image.
  - Files are written to a temporary name and then moved, so a failed attempt never replaces a good file.
  - Generates WebP variants (320/640/1024) and never upscales. AVIF is optional.
  - Storage paths are content-addressed: `products/ab/cd/<hash>/w640.webp`.
- **Retries:** transient failures (timeouts, 5xx, 429) are retried with exponential backoff up to `MEDIA_MAX_ATTEMPTS`. Permanent failures (404, not an image, blocked URL) are never retried automatically.
- **Storefront:** serves the local WebP with `srcset`/`sizes`/`width`/`height` once verified, and the main image gets `fetchpriority=high`. Anything not yet migrated falls back to the original URL. `MEDIA_USE_LOCAL_IMAGES=false` reverts every image to its original URL in one step.
- **Admin dashboard** at `/admin/images`:
  - Shows progress and totals for pending, downloaded, failed, permanent and missing images, plus storage used, recent failures and image sources (non-trusted hosts are flagged for an **image-rights review**).
  - Queue batch and retry buttons, with confirmation and rate limiting (5 per minute). These only queue background jobs.
  - Pause/resume.
- Daily scheduled integrity check: `products:images-audit --verify`. Missing files are re-queued and served from the original URL in the meantime.

### Analytics (needs `GOOGLE_ANALYTICS_ID`)
- GA4 page_view on every Livewire navigation, plus `view_item`, `add_to_cart` and `purchase` events.
- `purchase` fires once per paid order per session and uses the order's real currency and total.
- Search Console and Bing verification meta tags are driven by env variables.

### Security fix
- `EnsureUserIsAdmin` is registered as Livewire persistent middleware, so **every admin component action re-checks the admin role**, not just the first page load.

---

## 3. Files

**New**
- `config/seo.php`, `config/shop.php`, `config/media.php`
- `app/Support/Seo.php`, `app/Support/StructuredData.php`, `app/Support/Shipping.php`
- `app/Models/MediaAsset.php`, `app/Models/ProductRedirect.php`
- `app/Services/Media/{RemoteImageDownloader, MediaAssetProcessor, ProductImageLinker, MediaMigration, DownloadedImage, ImageDownloadException}.php`
- `app/Jobs/DownloadMediaAsset.php`
- `app/Console/Commands/{ImagesAudit, ImagesMigrate, ImagesRetryFailed}.php`
- `app/Http/Middleware/RedirectToCanonicalHost.php`
- `resources/views/components/shop/product-image.blade.php`
- `resources/views/pages/shop/⚡delivery.blade.php`, `resources/views/pages/admin/⚡images.blade.php`
- `resources/views/sitemap/brands.blade.php`
- `database/factories/MediaAssetFactory.php`
- Three migrations (see §4)
- Tests:
  - `tests/Feature/Seo/{ProductSeoTest, ListingSeoTest}.php`
  - `tests/Feature/Media/{RemoteImageDownloaderTest, ImageMigrationTest}.php`
  - `tests/Feature/Shop/DeliveryPageTest.php`
  - `tests/Feature/Admin/ImageMigrationDashboardTest.php`

**Changed**
- `app/Models/{Product, ProductImage}.php`
- `app/Providers/AppServiceProvider.php`
- `app/Http/Controllers/SitemapController.php`
- `app/Livewire/Concerns/AddsToCart.php`
- `bootstrap/app.php`
- `routes/{shop, admin, sitemap, console}.php`
- `resources/views/partials/{head, shop-footer}.blade.php`
- `resources/views/components/seo/meta.blade.php`, `resources/views/components/shop/product-card.blade.php`
- Shop pages: home, product, products, cart, checkout, order-success
- `resources/views/layouts/admin.blade.php`
- Sitemap views
- `public/.htaccess`, `.env.example`
- `tests/Pest.php`, `tests/Feature/SitemapTest.php`

---

## 4. Database migrations (additive, reversible)

1. `2026_11_03_173051_create_media_assets_table`
2. `2026_11_03_173052_create_product_redirects_table`
3. `2026_11_03_173053_add_media_asset_columns_to_product_tables`: nullable `products.image_asset_id`, `product_images.media_asset_id`, and an index on `products.sku`

No existing column is altered or dropped. Rollback: `php artisan migrate:rollback --step=3` (local images stay on disk; the storefront reverts to the original URLs).

---

## 5. Image migration commands

```bash
php artisan products:images-audit                 # readiness + progress + failures + image sources
php artisan products:images-audit --verify        # confirm files exist (add --checksums to re-hash)
php artisan products:images-migrate --dry-run     # what would be registered/queued; changes nothing
php artisan products:images-migrate --limit=200   # queue the first controlled batch
php artisan products:images-migrate --batch=100   # queue everything remaining, in batches of 100
php artisan products:images-migrate --product=123 --product=456   # specific products
php artisan products:images-migrate --limit=20 --sync              # no queue worker: process inline
php artisan products:images-retry-failed          # retry transient failures
php artisan products:images-retry-failed --include-permanent
```

Running any command twice is safe: healthy images are never downloaded again, and newly imported URLs are picked up automatically.

---

## 6. Production deployment procedure

1. **Back up** the database (`mysqldump`) and the `storage/app/public` directory.
2. Deploy the code. **Don't** ship `storage/app/public/products` (it's gitignored). `storage/` must be a persistent directory shared between releases (Forge/Envoyer: shared `storage`). On ephemeral containers, use a persistent volume or set `MEDIA_DISK=s3` with a bucket/CDN.
3. Set environment variables (§7), then run `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
4. `php artisan migrate --force`
5. `php artisan storage:link`, then make `storage/` and `bootstrap/cache` writable by the web user (e.g. `chown -R www-data: storage`).
6. Start a queue worker under Supervisor or systemd:
   `php artisan queue:work --queue=default --tries=6 --timeout=120 --sleep=3`
   Add the scheduler cron: `* * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1`.
7. `php artisan products:images-audit`: fix anything it flags (writability, storage link, queue driver).
8. `php artisan products:images-migrate --dry-run`, then `--limit=200`. Check `/admin/images` and spot-check product pages.
9. Queue the rest: `php artisan products:images-migrate --batch=100`. Watch failures and storage usage on `/admin/images`.
10. `php artisan products:images-retry-failed` for transient failures. Review permanent failures by hand (they keep using the external URL).
11. `php artisan products:images-audit --verify`, then redeploy once and confirm the images survive the deploy.
12. Set `SEO_INDEXABLE=true` (or rely on `APP_ENV=production`) and submit the sitemap (§9).

**Rollback options**
- `MEDIA_USE_LOCAL_IMAGES=false` then `php artisan config:cache`: every image is served from its original URL again.
- To redo one image, set its asset back to `pending` (or delete its files and run `--verify`).
- Database: `migrate:rollback --step=3`.

**Apache:** `public/.htaccess` sends `Cache-Control: max-age=31536000, immutable` and `nosniff` for `/storage/products/*` (requires `mod_headers`). For **nginx**, add:

```nginx
location ^~ /storage/products/ { add_header Cache-Control "public, max-age=31536000, immutable"; add_header X-Content-Type-Options nosniff; try_files $uri =404; }
```

Also enable gzip/brotli for HTML, CSS and JS, and make sure PHP never executes inside `/storage`.

---

## 7. Environment variables

| Variable | Purpose / default |
|---|---|
| `APP_URL` | Must be the final https production URL (used for canonicals and sitemaps) |
| `SEO_INDEXABLE` | Defaults to true only when `APP_ENV=production`. **Set `false` on staging** |
| `SEO_REDIRECT_TO_CANONICAL_HOST` | `true` once DNS/TLS is final (301 http→https, www→apex). Behind a load balancer, also configure trusted proxies |
| `SEO_ITEM_CONDITION` | e.g. `NewCondition`, only if true for every product |
| `SEO_ORGANIZATION_LOGO`, `SEO_SAME_AS` | Logo URL and official social profile URLs |
| `GOOGLE_SITE_VERIFICATION`, `BING_SITE_VERIFICATION` | Webmaster verification tokens |
| `GOOGLE_ANALYTICS_ID` | GA4 `G-…` ID. Analytics are off when empty |
| `SHOP_FREE_SHIPPING_THRESHOLD`, `SHOP_NAIROBI_DELIVERY_FEE`, `SHOP_OUTSIDE_NAIROBI_DELIVERY_FEE` | 5000 / 300 / 300. Customers pick "Within Nairobi" or "Outside Nairobi" at checkout; Nairobi is free once the subtotal reaches the threshold. Checkout, the delivery page, the product page and the schema all read these |
| `SHOP_HANDLING_DAYS`, `SHOP_TRANSIT_DAYS` | e.g. `0-1` and `1-3`. Published only when set |
| `MEDIA_DISK`, `MEDIA_USE_LOCAL_IMAGES`, `MEDIA_QUEUE`, `MEDIA_TRUSTED_SOURCE_HOSTS`, `MEDIA_ALLOWED_HOSTS`, `MEDIA_MAX_BYTES`, `MEDIA_MAX_ATTEMPTS`, `MEDIA_GENERATE_AVIF` | Image migration settings (see `config/media.php`) |
| `MAIL_FROM_ADDRESS` | Used as the store email in the schema, unless it's `@example.com` |

---

## 8. Outstanding items (need credentials or business decisions)

- **Business details:** the contact phone is `+254 711 777 992` (`SHOP_CONTACT_PHONE`, overridable in Admin → Customize). It's shown as a tap-to-call link in the footer and published as the store's `telephone` in the structured data. Still to set: a real logo, social profiles, and `MAIL_FROM_ADDRESS`.
- **Delivery data:** real delivery times, and the list of towns you actually serve, each with its own intro (`config/shop.php`). Currently none are published, by design.
- **Policies:** there are no returns, refunds or warranty pages yet. The product page still shows the existing "Easy Returns" and "100% Genuine Product" badges. Confirm they're accurate or remove them, and add policy pages (then `hasMerchantReturnPolicy` can be added to the schema).
- **Stock:** every imported product has a hard-coded stock of 100, so the schema says `InStock` for all of them. Sync real stock or availability before relying on merchant listings.
- **Product identifiers:** GTIN and MPN aren't in the source data. Add them where available.
- **Image rights:** images come from rapidtech.co.ke (marked trusted). Any other host shows "Rights review" on `/admin/images`.
- **GA4, Search Console and Bing IDs** (§7).
- **Pre-existing, not changed:** the order confirmation page `/order/confirmation/{order_number}` is reachable by anyone who has the order number. It's noindex now, but consider requiring a signed URL or a session check.
- **Core Web Vitals:** image delivery and LCP hints are improved, but **nothing has been measured yet**. Check PageSpeed Insights and Search Console CWV after launch (targets: LCP ≤ 2.5 s, INP ≤ 200 ms, CLS ≤ 0.1 at p75).
- Rebuild frontend assets (`npm run build`) on deploy. New Tailwind utility classes were used.

---

## 9. Search Console & Bing launch checklist

1. Confirm production returns `index, follow` on a product page and robots.txt has no `Disallow: /`.
2. Search Console: add a **Domain property**, verify it (DNS, or `GOOGLE_SITE_VERIFICATION`), then go to **Sitemaps** and submit `https://<domain>/sitemap.xml`.
3. Bing Webmaster Tools: import from Search Console (or verify with `BING_SITE_VERIFICATION`) and submit the same sitemap.
4. Test 5–10 representative products in the **Rich Results Test** (https://search.google.com/test/rich-results) and the **Schema Markup Validator** (https://validator.schema.org): Product, Offer, shipping, breadcrumbs, with no errors.
5. **URL Inspection**, then "Request indexing", for the home page, top categories and best-selling products.
6. After a few days, review: Pages (indexing), Shopping → Product snippets and Merchant listings, Breadcrumbs, Core Web Vitals, and HTTPS.
7. Optional: connect Google Merchant Center for free product listings.
8. Recheck weekly: crawl errors, structured-data errors, `products:images-audit` output, and failed downloads.

Submitting a sitemap and having valid markup makes pages *eligible*. Google decides whether, and when, to index them and show prices or rich results.

---

## 10. Verification status

| Item | Status |
|---|---|
| Full test suite (`php artisan test`) | **168 passed, 440 assertions** (existing suite plus new SEO, media, delivery and admin tests) |
| Larastan on new/changed app code | **0 errors** |
| Pint | Passed |
| Real image download (local, product #1 from rapidtech.co.ke) | **Verified**: 500×500 WebP stored with 320/500 variants and linked. The page served the local `srcset` with `fetchpriority=high` |
| Rendered product page (local) | Verified title, description, Product/Offer/Breadcrumb JSON-LD (`price "4000.00"`, KES, InStock, shipping 300) |
| Full catalogue migration | **Not run.** It's meant to run on the production server |
| Rich results / indexing / Core Web Vitals | **Not verified.** Needs the live domain and Google tools |
