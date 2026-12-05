# Overview

This is the documentation for **Dawistet Technology Industrial Limited** — the public marketing website and the private admin dashboard.

Use the **left sidebar** to open a topic. Content opens in this dedicated docs window (outside the admin chrome) so you can keep the dashboard open in another tab.

## Who this is for

| Audience | Start here |
| --- | --- |
| Staff using the admin | **Admin handbook** → Getting started |
| Super admins | Settings, passwords, share links |
| Developers / maintainers | **Developer** → Architecture, data model, deployment |

## What the product is

One **Laravel** application serves:

- The **public site** — Home, About, Products, Services (with detail pages), Projects, Contact
- The **admin** — catalogue, services, projects, enquiries, orders, settings

Changes you publish in the admin appear on the live site after you save. Code and documentation changes go live when they are deployed.

## How docs are stored

All topics live in the project’s `documentation/` folder:

- `catalog.json` — groups and topic list
- Markdown files under `handbook/` and `developer/`

Edit those files in Git when you need to update the handbook or technical notes. The docs UI loads them at request time.

## Opening docs (admins)

From **Admin → Settings → Documentation**, use **Open documentation**. That creates a fresh session-bound URL (different every time). It only works in the browser session that opened it.

## Share links

From the same settings panel, create a **share link** with an access code and optional expiry (hours, days, or unlimited until deleted). Guests open that URL, enter the code once, and keep reading in that browser session.
