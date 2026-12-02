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

## Email, alerts, themes, artwork

- **Email** (`app/Services/Notices.php`, template `resources/views/emails/branded.blade.php`): booking received (customer + staff), confirmed/completed/cancelled, payment receipt, enquiry auto-reply + alert, artist assignment. Sent after the HTTP response so clients never wait; a mail failure is logged and never breaks the booking. SMTP settings live in `.env` (`MAIL_*`). Dev uses the QHuB Gmail SMTP — **use a dedicated mailbox / your host's SMTP for production**. Admin → Site settings → "Send test email" verifies delivery; "Email → Alerts go to" chooses who receives staff alerts.
- **Queue is `sync`** (`QUEUE_CONNECTION=sync`) because cPanel has no background worker. Do not switch to `database` unless you add a cron worker — admin bell notifications would silently stop.
- **Admin alerts:** bell notifications (polls every 10 s) + chime + `(n)` in the tab title + optional desktop pop-ups; sidebar badges for pending bookings and new enquiries; "Needs your attention" dashboard table.
- **Themes:** public site and admin both have light/dark. Public toggle is in the header (remembers choice, follows OS by default); admin switcher is in the top bar. Map tiles darken automatically.
- **Maps:** key-free OpenStreetMap tiles by default; paste a provider URL in Site settings → Maps to switch.
- **Sample artwork:** `database/sample-art/generate_art.py` → `svg/` → `render_png.ps1` → `png/` (seeded into the media library). Replace everything from the admin portal; re-seed with `php artisan migrate:fresh --seed` (dev only — wipes data).
- **Local dev server:** `PHP_CLI_SERVER_WORKERS=4 php artisan serve --port=8123` (PowerShell: `$env:PHP_CLI_SERVER_WORKERS='4'`) so one slow request can't block the rest.

## Accounts, privacy, errors

**Customer accounts** (`/login`, `/register`, `/account`): email + password, or Google. Staff sign in at `/admin/login`. Forms post via `fetch` (inline errors, no reload) and still work without JavaScript. Customers see their bookings, edit their profile, **download their data** and **delete their account** (bookings stay for accounting, unlinked).
Security rules worth knowing: earlier guest bookings are attached to an account **only after the email is verified** (otherwise anyone could register with someone else's email); a Google sign-in never takes over an unverified password account (its password is wiped); password-reset replies never reveal whether an email has an account; logins are rate-limited.

**Google sign-in** is always visible on /login and /register (above the email form). Until credentials exist it shows a friendly "coming soon" note. The manager switches it on in **Admin → Site settings → Sign-in** (Client ID + secret; the secret is stored encrypted; `.env` values still work as a fallback). Setup steps:
1. console.cloud.google.com → create/select a project → *APIs & Services → OAuth consent screen* (External, add app name + support email).
2. *Credentials → Create credentials → OAuth client ID → Web application*.
3. *Authorized redirect URIs*: `http://127.0.0.1:8123/auth/google/callback` (local) and `https://YOURDOMAIN/auth/google/callback` (live).
4. Put the Client ID / Secret in `.env`: `GOOGLE_CLIENT_ID=…`, `GOOGLE_CLIENT_SECRET=…` (and set `APP_URL` correctly), then `php artisan config:clear`.

**Privacy:** the Privacy Policy and Terms are seeded as normal pages (Admin → Pages → `privacy-policy`, `terms`) from `database/seeders/legal/*.html`. Every form requires consent and stores `consent_at` + `consent_version` (bump `genbeauty.privacy_version` in `config/genbeauty.php` when the policy changes materially). Analytics loads only after the visitor accepts cookies. **Have a lawyer review both documents** (cancellation rules, retention periods and the company's legal name/address are business decisions).

**Errors:** branded 404 / 403 / 419 / 429 / 500 / 502 / 503 pages (`resources/views/errors`, standalone — they work even if the database is down). Errors are logged to `storage/logs/laravel.log`.

**Speed:** admin runs as an SPA (no full reloads between screens, links prefetch on hover); public pages prefetch on hover and are cached privately for 30 s; the gallery filters in the browser; forms submit without reloading.

**Credit:** "Powered by Devs Team of Spota.rw" (config `genbeauty.powered_by`) appears in the site footer, sign-in screens, account area, error pages, admin and emails.

**In-place listings:** the blog's category chips and page links use the same pattern as the gallery (`Alpine.data('listing')` in `resources/js/app.js`): the server returns just the changed part for `?_partial=1`, the browser swaps it and updates the URL, and every URL still works as a normal page (SEO, sharing, no-JS). To reuse it elsewhere: render the swappable part as a partial, return it when `request()->boolean('_partial')`, and wrap the page in `x-data="listing({...})"`.

## Search, phone navigation & responsiveness

- **Site search** (`SearchController`, `partials/search.blade.php`): header button, `/` key or Ctrl/Cmd+K. Live results across services, packages, journal, gallery, shops, pages and quick links ("prices", "login", "whatsapp" jump to the right page). Only active/published public content is searched; wildcards in the query are escaped. `/search?q=` also works without JavaScript.
- **Admin search** (`app/Filament/Support/AdminSearchProvider.php`): Ctrl/Cmd+K, "Go to" any screen (with synonyms like *payments → Bookings*, *google login → Site settings*) plus records (bookings by reference/client/phone, enquiries, posts, staff…). Respects roles. New resources get searchable by adding `$recordTitleAttribute` + `getGloballySearchableAttributes()`.
- **Phone bottom bar:** public site (`partials/mobile-nav.blade.php`) and admin (`filament/mobile-nav.blade.php`): four key items + centre action + **⋯ More** sheet that opens/closes in place (swipe down to dismiss). Shown below 1024 px; desktop keeps the normal navigation. Admin note: Filament only ships its own CSS classes, so admin extras use plain CSS (`filament/brand-css.blade.php`).
- **Responsive audit:** every public, account and admin page was loaded at 320 / 390 / 768 / 1024 / 1440 px and checked for sideways overflow and tiny tap targets (0 overflow after fixes). Re-run after big UI changes — the script lives outside the repo (puppeteer driving Edge); the idea is `document.documentElement.scrollWidth > innerWidth`.
