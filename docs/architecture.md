# Architecture

Dawistet Industrial — website and admin dashboard

---

## 1. Summary

One **Laravel 13** application serves both the public marketing website and the private admin dashboard. It's a classic server-rendered PHP application: Laravel routes each request to a controller, the controller reads or writes MySQL through Eloquent, and a Blade template returns finished HTML. Tailwind CSS and a little Alpine.js, compiled by Vite, add styling and interactivity in the browser.

There is no separate API or JavaScript framework, and no build step on the server. That keeps it simple to run on Hostinger shared PHP hosting.

```mermaid
flowchart TB
    subgraph Browser
        V[Visitor]:::actor
        A[Admin]:::actor
    end
    subgraph Hostinger["Hostinger — PHP 8.3 + MySQL"]
        direction TB
        R[routes/web.php] --> MW{Middleware<br/>CSRF · session · auth · throttle}
        MW --> PC[Public controllers<br/>Product · Enquiry]
        MW --> AC[Admin controllers<br/>Auth · Dashboard · Product · Enquiry]
        PC --> M[(Eloquent models<br/>Product · Enquiry · User)]
        AC --> M
        PC --> BV[Blade views + components]
        AC --> BV
        M --> DB[(MySQL)]
        AC --> FS[(storage/app/public<br/>product images)]
    end
    V -- HTTPS --> R
    A -- HTTPS --> R
    V -. "Send on WhatsApp" .-> WA[WhatsApp<br/>wa.me]
    classDef actor fill:#ff6a13,color:#07090c,stroke:none
```

## 2. Technology stack

| Layer | Technology | Role |
| --- | --- | --- |
| Markup & templates | HTML5 in **Blade** | Layouts, components and pages rendered on the server |
| Styling | **Tailwind CSS 4** (`@tailwindcss/vite`) | Utility classes plus brand tokens in `resources/css/theme.css`; rules in `docs/design.md` |
| Interactivity | **Alpine.js 3** + vanilla JS | Mobile menu, product tabs, admin drawer/modals, toasts, theme toggle |
| Asset build | **Vite 8** + `laravel-vite-plugin` | Compiles CSS/JS into `public/build` with hashed filenames |
| Language | **PHP 8.3+** | Composer platform pinned to 8.3 to match Hostinger |
| Framework | **Laravel 13** | Routing, validation, auth, sessions, CSRF, rate limiting, storage |
| ORM | **Eloquent** | Models, casts, scopes |
| Database | **MySQL 8+** | Products, enquiries, admin users, sessions, cache |
| File storage | Laravel `public` disk (local) | Uploaded product images; can switch to Cloudflare R2 later |
| Tooling | Composer, npm, Git, PHPUnit, Laravel Pint | Dependencies, version control, tests, code style |
| Hosting | **Hostinger** shared/cloud PHP hosting | Apache + PHP-FPM, MySQL, SSH, Composer |

## 3. Application areas

| Area | URLs | Who | Main features |
| --- | --- | --- | --- |
| **Public website** | `/`, `/about`, `/products`, `/services`, `/projects`, `/contact` | Everyone | Marketing pages, live product catalogue with category filter, quote form, WhatsApp hand-off, light/dark theme |
| **Admin dashboard** | `/admin/*` | Signed-in admins | Overview stats, product CRUD with image upload, publish/unpublish, enquiries inbox, orders (line items, VAT, status, payments, print) |
| **Backend core** | — | — | Routing, auth, validation, Eloquent models, storage, seeders, console commands |

### Orders

```mermaid
flowchart LR
    N[+ New order<br/>O-0001] --> O[pending → confirmed → in progress → completed]
    O -->|amount paid| P[unpaid · part-paid · paid]
    O -->|Print / PDF| C((Customer))
```

Orders store a snapshot of the customer and their own line items, so later edits to a product's price never change an issued order. Totals are always recalculated on the server: line totals → subtotal → discount → VAT % → total.

Old static URLs (`/about.html` etc.) permanently redirect (301) to the new ones, so existing links and search results keep working.

## 4. Request lifecycle

```mermaid
sequenceDiagram
    participant B as Browser
    participant L as Laravel (public/index.php)
    participant MW as Middleware
    participant C as Controller
    participant DB as MySQL
    participant V as Blade view
    B->>L: GET /products
    L->>MW: session, CSRF, (auth for /admin)
    MW->>C: ProductController@index
    C->>DB: Product::published()->ordered()->get()
    DB-->>C: rows
    C->>V: view('pages.products', …)
    V-->>B: HTML + /build/app-*.css + /build/app-*.js
    Note over B: Alpine.js wires up the tabs, menu and theme toggle
```

### Quote request flow

```mermaid
flowchart LR
    F[Contact form] -->|POST /contact<br/>throttle 5/min| H{Honeypot<br/>filled?}
    H -- yes --> X[Drop silently]
    H -- no --> VAL{Validate}
    VAL -- errors --> F
    VAL -- ok --> S[(enquiries<br/>status = new)]
    S --> T[Thank-you panel]
    T -->|optional| W[Send on WhatsApp<br/>pre-filled message]
    S --> AD[Admin › Enquiries<br/>new → contacted → quoted → closed]
```

## 5. Security

| Concern | How it's handled |
| --- | --- |
| Admin authentication | Laravel session auth (`Auth::attempt`). Passwords hashed with bcrypt. Session ID regenerated on login and invalidated on logout. |
| Access control | All `/admin` routes except login sit behind the `auth` middleware. Guests are redirected to `/admin/login`. |
| Brute force | Login throttled to 6 attempts/minute; contact form throttled to 5/minute. |
| CSRF | Every form includes `@csrf`; Laravel rejects requests without a valid token. |
| Spam | Hidden honeypot field on the quote form. |
| XSS | Blade `{{ }}` escapes all output. User text is never rendered as raw HTML. |
| Input validation | Server-side rules on every write: enum/`in` checks, lengths, email, image type, 4 MB upload limit. |
| Secrets | `.env` (and `env.local`) are git-ignored. No credentials in the repository. |
| Search engines | Admin pages send `noindex, nofollow`. |

Admin accounts are managed from the command line (`php artisan admin:password`), so there's no public sign-up page to attack.

## 6. Codebase structure

```
app/
  Enums/                 ProductCategory, EnquiryStatus
  Http/Controllers/
    ProductController.php        public catalogue
    EnquiryController.php        contact page + quote form
    Admin/                       AuthController, DashboardController,
                                 ProductController, EnquiryController
  Models/                Product, Enquiry, User
bootstrap/app.php        middleware config (guest/auth redirects)
config/site.php          business details, nav, services, projects, form options
database/
  migrations/            schema (see docs/data-model.md)
  seeders/               DatabaseSeeder (admin), ProductSeeder (catalogue)
public/                  web root — index.php, .htaccess, build/ (Vite output)
resources/
  css/                   app.css (site), admin.css (dashboard), theme.css (shared tokens)
  js/                    app.js, admin.js (Alpine components), theme.js
  views/
    components/layouts/  site, admin
    components/          logo, page-hero, cta, cta-button, admin/theme-toggle
    partials/            header, footer, theme-init
    pages/               home, about, products, services, projects, contact
    admin/               login, dashboard, products, enquiries
routes/
  web.php                every URL
  console.php            admin:password command
storage/app/public/      uploaded product images (linked to public/storage)
tests/Feature/           PublicSiteTest, AdminTest
docs/                    this documentation
```

## 7. Design principles

- **Server-rendered first.** Pages work without JavaScript. Alpine.js only adds behaviour such as menus, tabs, drawers and toasts.
- **One source for shared UI.** Header, footer, hero, CTA band and logo are Blade components or partials, so each change is made once.
- **Content in config, data in the database.** Rarely-changing copy lives in `config/site.php`; things the admin edits live in MySQL.
- **Friendly errors, inline validation.** Form mistakes (422) are shown next to the fields. Anything that stops a whole page (401, 403, 404, 419, 429, 5xx, database unreachable) renders `resources/views/errors/layout.blade.php`, a self-contained pop-up page with no database, session or Vite dependency. Wording lives in `App\Support\FriendlyError`; JSON requests get the same wording, and `resources/js/error-modal.js` shows it in a pop-up for live-search failures and when the device goes offline.
- **Dark-first theme with a light override.** Markup is written dark, and `html.light` rules remap the colours. The choice is saved in `localStorage` and applied before first paint to avoid a flash.

## 8. Environments & deployment

| | Local | Hostinger (production) |
| --- | --- | --- |
| PHP | Herd Lite (PHP 8.5) | PHP 8.3 (`/opt/alt/php83`) |
| Database | Local MySQL `dawistet` | Hostinger MySQL (`u614137255_…`) |
| Assets | `npm run dev` (hot reload) | `npm run build` locally, upload `public/build` |
| Web root | `php artisan serve` | `public_html` → symlink to `laravel/public` |
| Config | `.env` with `APP_ENV=local`, `APP_DEBUG=true` | `.env` with `APP_ENV=production`, `APP_DEBUG=false`, cached config |

Deployment steps are in the main `README.md`. In short:

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## 9. Branching

- `features` is where work happens.
- `main` is the deployable branch. `features` is merged into `main` with a merge commit, then `main` is pushed.

## 10. Planned extensions

- **Email notifications.** Alert staff when an enquiry arrives (Laravel Mail, sent via the `jobs` queue).
- **Cloudflare R2.** Move product images off local disk if the media library grows. Needs a new storage disk plus a small change in `Admin\ProductController`.
