# Dawistet Industrial

Website and admin dashboard for Dawistet Technology Industrial Company — industrial insulation, refractory and acoustic materials, plus installation services in Kenya.

## Stack

| Layer | Tools |
| --- | --- |
| Frontend | HTML5 in Blade templates, Tailwind CSS 4, Alpine.js, vanilla JS |
| Backend | PHP 8.3+, Laravel 13, Eloquent ORM |
| Database | MySQL |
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

Requirements: PHP 8.3+ (with `pdo_mysql`), MySQL 8+, Composer, Node 20+.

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

Automated deploys over SSH with GitHub Actions are set up as described in [docs/deployment.md](docs/deployment.md). The manual steps below still work for a one-off deploy.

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

## Orders

- **Orders** (`/admin/orders`): add an order with "+ New order" (O-0001…). Line items can be typed freely or picked from the catalogue (typing a product name fills in its price), with an optional discount and VAT %. Track status (pending → confirmed → in progress → completed / cancelled), amount paid, balance and due date. Orders print too.
