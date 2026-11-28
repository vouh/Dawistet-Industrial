# Dawistet Industrial

Website and admin dashboard for Dawistet Technology Industrial Company — industrial insulation, refractory and acoustic materials, plus installation services in Kenya.

## Stack

| Layer | Tools |
| --- | --- |
| Frontend | HTML5 in Blade templates, Tailwind CSS 4, Alpine.js, vanilla JS |
| Backend | PHP 8.3+, Laravel 13, Eloquent ORM |
| Database | MySQL (SQLite works for quick local runs) |
| Tooling | Composer, npm, Vite, Laravel migrations, PHPUnit |

## Project layout

```
routes/web.php                      all URLs (public site + /admin)
config/site.php                     phone, email, nav, services, projects, quote-form options
app/Models/Product.php, Enquiry.php Eloquent models
app/Enums/                          product categories, enquiry statuses
app/Http/Controllers/               public pages + Admin/ (auth, dashboard, products, enquiries)
database/migrations/                schema;  database/seeders/ starter catalogue + first admin
resources/views/
  components/layouts/site.blade.php   public layout (header, footer, WhatsApp button)
  components/layouts/admin.blade.php  admin layout (sidebar, toast)
  components/                         logo, page hero, CTA band
  partials/                           header, footer, theme script
  pages/                              home, about, products, services, projects, contact
  admin/                              login, dashboard, products, enquiries
resources/css/app.css, admin.css    Tailwind entry points (shared tokens in theme.css)
resources/js/app.js, admin.js       Alpine components and small interactions
tests/Feature/                      public site + admin tests
```

## Local setup

Requirements: PHP 8.3+ (with `pdo_mysql` or `pdo_sqlite`), Composer, Node 20+.

```bash
composer install
npm install
```

Create `.env` (it is never committed). Start from Laravel's defaults and set at least:

```ini
APP_NAME="Dawistet Industrial"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dawistet
DB_USERNAME=root
DB_PASSWORD=

# For a quick run without MySQL use instead:
# DB_CONNECTION=sqlite   (and remove the other DB_* lines)

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# First admin account, created by db:seed
ADMIN_EMAIL=admin@dawistet.co.ke
ADMIN_PASSWORD=choose-a-strong-password
```

Then:

```bash
php artisan key:generate
php artisan migrate --seed      # tables + 20 starter products + admin account
php artisan storage:link        # serves uploaded product images
npm run dev                     # Vite (keep running)
php artisan serve               # http://localhost:8000
```

If `ADMIN_PASSWORD` is empty, the seeder generates one and prints it once.

- Site: `/`, `/about`, `/products`, `/services`, `/projects`, `/contact`. The old `*.html` URLs redirect.
- Admin: `/admin`, which needs a login.

Run the tests with `php artisan test`.

## How data flows

- **Products**: managed in `/admin/products` (add, edit, publish/unpublish, delete, image upload or URL). Only published products appear on `/products`. Uploaded images are stored in `storage/app/public/products`.
- **Quote requests**: the contact form saves an enquiry to the database, then offers a one-tap “Send on WhatsApp” with the details pre-filled. Staff track them in `/admin/enquiries` (New → Contacted → Quoted → Closed).
- To reload the original catalogue (this **replaces all products**): `php artisan db:seed --class=ProductSeeder`.

## Deploying to Hostinger

1. In hPanel, create a MySQL database and user. Set PHP to 8.3 or newer.
2. Build assets locally with `npm run build`, then upload the project, including `public/build`, or deploy it with Git.
3. Point the domain's document root at the project's `public/` folder. If hPanel can't change it, put the app outside `public_html` and make `public_html` the contents of `public/`.
4. Over SSH, in the project folder:
   ```bash
   composer install --no-dev --optimize-autoloader
   nano .env   # as in Local setup, but APP_ENV=production, APP_DEBUG=false, the real APP_URL and Hostinger DB_* values
   php artisan key:generate
   php artisan migrate --force --seed
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
5. Sign in at `/admin` and change the seeded password.

## Quotes & orders

- **Quotes** (`/admin/quotes`): start one from an enquiry ("Create quote") or from scratch. Add line items (typing a catalogue product name fills in its price), an optional discount and VAT %, and a validity date. Statuses: draft → sent → accepted / declined. From the quote you can print or save a PDF, or send a summary on WhatsApp.
- **Orders** (`/admin/orders`): "Accept & create order" on a quote copies its customer and items into an order (O-0001…). Track status (pending → confirmed → in progress → completed / cancelled), amount paid, balance and due date. Orders print too.
