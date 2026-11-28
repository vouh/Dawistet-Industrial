# Data Model & Database Design

Dawistet Industrial — website and admin dashboard
Database: **MySQL 8+** (production on Hostinger; SQLite works for quick local runs)
Schema source of truth: `database/migrations/`

---

## 1. Overview

The database holds everything the site needs to change without a code deploy: the **product catalogue**, the **quote requests** (enquiries) sent from the contact page, and the **admin accounts** that manage them. Laravel's framework tables for sessions, cache and the job queue sit next to these.

Page copy (services, projects, contact details) lives in `config/site.php`, not in the database. It changes rarely, and keeping it in code means it is version-controlled.

Product images are **not** stored in the database. An uploaded image is saved on disk (`storage/app/public/products/…`), and `products.image` holds either that relative path or an external image URL.

| Group | Tables | Written by |
| --- | --- | --- |
| Business data | `products`, `enquiries` | Admin dashboard, public contact form |
| Sales documents | `quotes`, `quote_items`, `orders`, `order_items` | Admin dashboard |
| Identity & access | `users`, `sessions`, `password_reset_tokens` | Admin login |
| Framework | `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations` | Laravel itself |

## 2. Entity-relationship diagram

```mermaid
erDiagram
    users ||--o{ sessions : "signed-in sessions"
    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password "bcrypt hash"
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }
    sessions {
        varchar id PK
        bigint user_id FK "nullable: guests too"
        varchar ip_address
        text user_agent
        longtext payload
        int last_activity
    }
    password_reset_tokens {
        varchar email PK
        varchar token
        timestamp created_at
    }
    products {
        bigint id PK
        varchar category "thermal|refractory|acoustic|accessories"
        varchar name
        varchar spec
        text description
        varchar uses
        int price "KES, null = on request"
        varchar status "published|draft"
        boolean is_hot
        varchar image "URL or storage path"
        int sort_order
        timestamp created_at
        timestamp updated_at
    }
    enquiries {
        bigint id PK
        varchar name
        varchar company
        varchar phone
        varchar email
        varchar interest
        text message
        varchar status "new|contacted|quoted|closed"
        timestamp created_at
        timestamp updated_at
    }
```

`products` and `enquiries` have no foreign keys. An enquiry is free text from a visitor; it isn't tied to a product row, so deleting or renaming a product never breaks an enquiry. The product name a visitor asked about is kept inside `enquiries.message`.

`sessions.user_id` links a session to the signed-in admin. Laravel indexes it but doesn't add a database-level foreign key, because guests have sessions too (`user_id` is null for them).

## 3. Business tables

### `products` — the catalogue

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| `id` | bigint unsigned, PK, auto-increment | no | |
| `category` | varchar(32), indexed | no | `ProductCategory` enum: `thermal`, `refractory`, `acoustic`, `accessories` |
| `name` | varchar(255) | no | |
| `spec` | varchar(255) | yes | Badge on the card, e.g. `1750°C`, `Mineral wool` |
| `description` | text | no | |
| `uses` | varchar(255) | yes | "Typical applications", separated by `·` |
| `price` | int unsigned | yes | Whole Kenyan shillings. `null` shows "Price on request" |
| `status` | varchar(16), indexed | no | `published` (on the site) or `draft` (admin only). Default `published` |
| `is_hot` | boolean | no | Shows the spec badge in molten orange. Default `false` |
| `image` | varchar(255) | yes | `https://…` external URL, or a path on the `public` disk such as `products/abc.jpg` |
| `sort_order` | int unsigned | no | Display order; new products go to the end |
| `created_at`, `updated_at` | timestamp | yes | |

- **Model:** `App\Models\Product`. Casts `category` → `ProductCategory`, `is_hot` → bool, `price` → int.
- **Scopes:** `published()` and `ordered()` (by `sort_order`, then `id`).
- **Derived values:** `image_url` (resolves a storage path to a public URL), `price_label` (`KES 4,500`), `peakTemperature()` (reads the °C figure out of `spec` for the admin stat).
- **Seeded by:** `ProductSeeder`, 20 starter products.

### `enquiries` — quote requests from the contact page

| Column | Type | Null | Notes |
| --- | --- | --- | --- |
| `id` | bigint unsigned, PK | no | |
| `name` | varchar(255) | no | Max 120 characters (validation) |
| `company` | varchar(255) | yes | |
| `phone` | varchar(40) | no | |
| `email` | varchar(255) | yes | Validated as an email address |
| `interest` | varchar(100) | no | Must be one of the options in `config('site.interests')` |
| `message` | text | no | Max 5,000 characters |
| `status` | varchar(16), indexed | no | `EnquiryStatus` enum: `new` → `contacted` → `quoted` → `closed`. Default `new` |
| `created_at`, `updated_at` | timestamp | yes | `created_at` is when the request arrived |

- **Model:** `App\Models\Enquiry`.
- **Helpers:** `whatsappUrl()` builds the pre-filled message to Dawistet's WhatsApp. `replyUrl()` turns the customer's number (e.g. `0712…`) into a `wa.me/254712…` reply link for staff.

### `quotes` and `orders` — sales documents

```mermaid
erDiagram
    enquiries ||--o{ quotes : "Create quote"
    quotes ||--o| orders : "Accept & create order"
    quotes ||--|{ quote_items : contains
    orders ||--|{ order_items : contains
    products |o--o{ quote_items : "optional link"
    products |o--o{ order_items : "optional link"
```

Both tables share these columns:

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `reference` | varchar(20), unique | `Q-0001` / `O-0001`, assigned right after insert |
| `customer_name` | varchar(255) | Required. Customer details are a **snapshot**, not a link |
| `company`, `phone`, `email` | varchar, nullable | |
| `notes` | text, nullable | Printed on the document |
| `subtotal` | int unsigned | Sum of line totals (KES) |
| `discount` | int unsigned | KES, capped at the subtotal |
| `vat_rate` | tinyint unsigned | Percent, e.g. `0` or `16` |
| `vat_amount` | int unsigned | `round((subtotal − discount) × vat_rate / 100)` |
| `total` | int unsigned | `subtotal − discount + vat_amount` |
| `created_at`, `updated_at` | timestamp | |

| Table | Extra columns |
| --- | --- |
| `quotes` | `enquiry_id` → enquiries (nullable, set null on delete); `status` = `QuoteStatus` (draft · sent · accepted · declined); `valid_until` date |
| `orders` | `quote_id` → quotes (nullable, set null on delete); `status` = `OrderStatus` (pending · confirmed · in_progress · completed · cancelled); `amount_paid` int (KES); `due_date` date |

Payment status is derived, not stored: `unpaid` when nothing is paid, `partial` when some is, `paid` when `amount_paid ≥ total`.

### `quote_items` and `order_items` — line items

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `quote_id` / `order_id` | FK, cascade on delete | Items are deleted with their document |
| `product_id` | FK → products, nullable, set null on delete | Set when the line matches a catalogue product |
| `description` | varchar(255) | What is printed |
| `quantity` | decimal(10,2) | Allows e.g. 2.5 rolls or 12.75 m² |
| `unit` | varchar(20), nullable | roll, bag, pc, m² … |
| `unit_price` | int unsigned | KES |
| `line_total` | int unsigned | `round(quantity × unit_price)` |
| `position` | smallint | Display order |

**Rules:**
- On save, the server deletes and recreates a document's items, then recalculates its totals. Totals shown in the browser are only a preview.
- Deleting a quote keeps any order made from it (`quote_id` becomes null).
- Deleting a product keeps the line text on quotes and orders.

## 4. Identity & access tables

| Table | Purpose in this project |
| --- | --- |
| `users` | Admin accounts. Passwords are stored as bcrypt hashes (the `hashed` cast). Created with `php artisan admin:password` or the seeder. Every user is an admin; there are no public accounts. |
| `sessions` | One row per browser session (`SESSION_DRIVER=database`). Keeps admins signed in and carries the CSRF token and flash messages. |
| `password_reset_tokens` | Part of Laravel's standard auth schema. **Not used yet**: there is no "forgot password" screen, and resets are done with `admin:password`. Kept so a reset flow can be added without a migration. |

## 5. Framework tables (created by Laravel)

These are the "extra" tables you'll see in MySQL Workbench. They come from Laravel's default migrations, not from Dawistet features.

| Table | What it does | Used now? |
| --- | --- | --- |
| `migrations` | Records which migration files have run, so `php artisan migrate` only applies new ones. | Yes |
| `cache` | Key/value cache (`CACHE_STORE=database`). Laravel stores the login rate-limit counters here. | Yes |
| `cache_locks` | Atomic locks for the cache. | Rarely |
| `jobs` | Queue of background tasks (`QUEUE_CONNECTION=database`). | Not yet (e.g. future email notifications) |
| `job_batches` | Groups of queued jobs. | Not yet |
| `failed_jobs` | Queued jobs that errored, kept for retry/inspection. | Not yet |

They are small, cost nothing when empty, and are standard on Laravel hosting. Leave them in place.

## 6. Design decisions

1. **Enums in PHP, strings in MySQL.** `category` and `status` are `varchar` columns backed by PHP enums (`app/Enums`). Adding a category is a one-line code change with no `ALTER TABLE`, and an invalid value is rejected by validation before it reaches the database.
2. **Money as whole shillings.** `price` is an integer in KES. There are no fractional amounts, so no floating-point rounding issues.
3. **Images outside the database.** Only a path or URL is stored. Files live on the `public` disk now, and the same column can point at Cloudflare R2 later.
4. **No hard deletes of history needed.** Enquiries move through statuses instead of being deleted. Deleting is allowed but deliberate, behind a confirmation in the admin.
5. **Indexes match the filters.** `products.category`, `products.status` and `enquiries.status` are indexed because the admin lists filter on them.
6. **Content that rarely changes stays in code.** Services, projects and contact details are in `config/site.php`, so they're version-controlled and need no admin UI.

## 7. Working with the database

```bash
php artisan migrate                              # create / update tables
php artisan db:seed --class=ProductSeeder        # (re)load the 20 starter products — replaces all products
php artisan admin:password                       # create an admin or reset its password
php artisan db:show                              # connection + table summary
```

**Moving local data to Hostinger:**
1. Run `php artisan migrate` on the server to create the tables.
2. Export the local data with `mysqldump -u root -p dawistet products enquiries > data.sql` and import it in phpMyAdmin.
3. Copy `storage/app/public/products/` to the same folder on the server.
