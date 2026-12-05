# Local development

How to run Dawistet Industrial on a developer machine and work on features safely.

## Requirements

| Tool | Notes |
| --- | --- |
| PHP 8.3+ | Match production (Hostinger uses 8.3) |
| Composer | PHP dependencies |
| Node.js 20+ & npm | Vite + Tailwind build |
| MySQL 8+ | Local database |
| Git | Version control |

## First-time setup

```bash
git clone <repo-url>
cd "Dawistet Industrial"
composer install
copy .env.example .env   # Windows; use cp on macOS/Linux
php artisan key:generate
```

Create a MySQL database (e.g. `dawistet`), then set `DB_*` in `.env`.

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
npm install
npm run build
```

Create an admin (or use the seeder account if one exists):

```bash
php artisan admin:password
```

## Day-to-day

Run the PHP app and Vite together (see `composer.json` `dev` script), or separately:

```bash
php artisan serve --port=3000
npm run dev
```

Open `http://localhost:3000` for the public site and `http://localhost:3000/admin/login` for the admin.

## Useful paths

| Path | Purpose |
| --- | --- |
| `routes/web.php` | Public + admin routes |
| `app/Http/Controllers` | Request handlers |
| `app/Models` | Eloquent models |
| `resources/views` | Blade templates |
| `resources/css` | Tailwind / theme |
| `documentation/` | This handbook (source of truth) |
| `tests/Feature` | Feature tests |

## Branching

- Develop on a feature branch or `features`
- Merge to `main` when ready to deploy
- A push to `main` runs tests and deploys via GitHub Actions (see **Deployment**)

## Documentation while developing

After signing in as admin, open **Settings → How to → Open documentation** (new tab), or visit `/documentation` directly. Edits under `documentation/` show up on refresh — no separate build step for markdown.
