# GenBeauty

Make-up artistry website + admin portal. Laravel 12 · Filament 5 (admin) · MySQL · Tailwind 4 · GSAP · Alpine.

## Run locally (XAMPP)

```bash
cd app
composer install && npm install
cp .env.example .env && php artisan key:generate   # then set DB_* (MySQL, DB name: genbeauty)
php artisan migrate --seed
php artisan storage:link
npm run dev            # in one terminal (hot reload)
php artisan serve --port=8123   # in another → http://127.0.0.1:8123
```

Admin portal: `/admin` — default login is created by the seeder from `ADMIN_EMAIL` / `ADMIN_PASSWORD`
(defaults `admin@genbeauty.test` / `ChangeMe!123`). **Set real values in `.env` before seeding on a server.**

Tests: `php artisan test`

## Where things live

| Need | File |
|---|---|
| Admin screens (forms/tables) | `app/Filament/Resources/*` |
| Site-wide editable settings | `app/Filament/Pages/SiteSettings.php` (add a field + `setting('key')` in a view) |
| Page-builder block types | `Pages/Schemas/PageForm.php` + `resources/views/partials/blocks.blade.php` |
| Public pages | `routes/web.php`, `app/Http/Controllers/SiteController.php`, `resources/views/*` |
| SEO (meta, JSON-LD, sitemap, robots) | `layouts/app.blade.php`, `SeoController`, `jsonld()` helper |
| Animations | `resources/js/app.js` — use `data-reveal`, `data-stagger`, `data-parallax`, `data-split`, `data-magnetic`, `data-count` attributes in Blade |
| Mobile-app API (read-only, versioned) | `routes/api.php` → `Api/V1Controller` |
| Database tables | `database/migrations/*_create_genbeauty_tables.php` |

## Deploy to cPanel

Requirements: PHP ≥ 8.2 (select in cPanel → *MultiPHP Manager*), MySQL, extensions `intl, gd, zip, mbstring, exif, fileinfo, pdo_mysql`.

1. **Build assets locally** (the server does not need Node): `npm run build`, and `composer install --no-dev --optimize-autoloader`.
2. **Upload the whole `app/` folder** (zip → File Manager → extract) to a folder *outside* `public_html`, e.g. `/home/USER/genbeauty/`.
3. **Point the domain at `public/`**: either set the domain's *Document Root* to `/home/USER/genbeauty/public` (cPanel → Domains), or copy the contents of `public/` into `public_html/` and edit its `index.php` so the two `__DIR__.'/../…'` paths point to `/home/USER/genbeauty/`.
4. **Database**: cPanel → *MySQL Databases* → create DB + user, then put the values in `.env` on the server.
5. **`.env` on the server**: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain.com`, `DB_*`, `MAIL_*` (use the host's SMTP), `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `SESSION_SECURE_COOKIE=true`.
6. **Run once** (cPanel *Terminal*, or *Cron Jobs* → run-once): `php artisan key:generate --force && php artisan migrate --seed --force && php artisan storage:link && php artisan optimize`.
   - No terminal? Create the symlink with a one-time cron `ln -s /home/USER/genbeauty/storage/app/public /home/USER/genbeauty/public/storage`.
7. **Queue/scheduler** (only needed later for emails/reminders): cron every minute → `php /home/USER/genbeauty/artisan schedule:run`.
8. Enable **free SSL** (cPanel → *SSL/TLS Status* → AutoSSL), then submit `https://yourdomain.com/sitemap.xml` in Google Search Console.

## Roadmap hooks (already designed for)

- **Mobile app (React Native/Expo):** consume `/api/v1/*`. Auth/bookings/payments go in the same versioned group; Sanctum is installed.
- **Payments:** add a `payments` module behind an interface (Stripe / Flutterwave / M-Pesa implementations), attach to a future `Booking` model.
- **Bookings, reviews, Instagram feed, multi-language:** see the feature list agreed in chat.

## Booking module

| Piece | Where |
|---|---|
| Wizard (Where → Price → Details → Review) | `resources/views/book.blade.php`, `resources/js/maps.js` (Alpine `booking`) |
| Price rules (single source of truth) | `app/Services/PriceCalculator.php` — package price (+ extra people) or custom: `level price × role multiplier + surcharge`, group discount, travel fee |
| Kigali check / distance | `app/Services/Geo.php` (**approximate** polygon — refine via setting `geo.kigali_polygon` if edge cases matter) |
| Create booking + notify team | `app/Services/BookingService.php` |
| Cashier payments | Admin → Bookings → "Record payment" (`BookingsTable::recordPayment`); `Payment` model keeps `paid_amount`/`payment_status` in sync |
| Online payments (later) | add a provider that creates `Payment` rows with `provider`, `provider_ref`, `status=pending→completed`; the sync already handles the rest |

Money = whole RWF integers. USD (`usd_rate` in Site settings) is a display-only reference — never charged.

Roles: `admin` (everything) · `manager` · `editor` (website content) · `artist` (only bookings assigned to them) · `accountant` (bookings + payments).

**Maps providers (free, no API key):** tiles = OpenStreetMap via CARTO, routing = OSRM public demo server, search = Nominatim. These are fair-use services for low traffic. Before heavy traffic, switch to a paid/self-hosted provider (MapTiler/Stadia tiles, OpenRouteService or Mapbox routing) — all calls are isolated at the top of `resources/js/maps.js`.
