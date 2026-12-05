# Getting started

How to use the Dawistet admin for day-to-day work.

## What the admin is for

The admin dashboard is where your team manages:

- **Products** and categories shown on the website
- **Services** and **projects** on the public site
- **Orders** placed from product pages
- **Enquiries** and quote requests from Contact
- **Settings** (notification emails, categories, admin accounts, documentation)

The public website and the admin are one Laravel application. Changes you publish in the admin appear on the live site after save (and deploy, if you edit code or docs on the server).

## Sign in

1. Open `/admin/login` on the live site (or your local URL when developing).
2. Enter your email and password.
3. Unless this is your first sign-in with a temporary password, you will receive a one-time code by email — enter that code to finish signing in.

If your account is suspended, ask a super admin to restore it.

## Main navigation

Use the left sidebar (or the menu on mobile):

| Section | Purpose |
| --- | --- |
| Overview | Counts and quick links |
| Products | Catalogue CRUD and import |
| Services | Installation services mosaic |
| Projects | Portfolio items |
| Enquiries | Quote requests and replies |
| Orders | Website and manual orders |
| Settings | Emails, categories, admins, docs |

## Full documentation

Open **Settings → How to → Open documentation** (new tab), or go to `/documentation` while signed in. That site covers the admin handbook plus developer topics (architecture, data model, deployment).

## Need more detail?

Use the topic list on the left: Sign in & email codes, Change & reset password, Products & categories, Orders & enquiries, Services & projects, and Settings.
