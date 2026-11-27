# Dawistet Industrial

Static website for Dawistet Technology Industrial Company — industrial insulation, refractory and acoustic materials, plus installation services in Kenya.

Built with plain HTML, Tailwind CSS (Play CDN) and vanilla JavaScript. No build step.

## Run locally

```bash
python -m http.server 5510
```

Then open http://localhost:5510 (site) and http://localhost:5510/admin/ (admin demo).

## Structure

```
index.html, about.html, products.html, services.html, projects.html, contact.html
css/styles.css        custom styles + light-theme overrides
js/tw-config.js       Tailwind theme + dark/light theme init
js/main.js            shared header/footer, menu, animations, quote form → WhatsApp
js/catalog.js         product catalogue store (shared by site + admin)
admin/                demo admin: login + products dashboard
```

## Admin (demo only)

- `/admin/` — login screen. **Any email/password is accepted** — for client demos only.
- `/admin/products.html` — add, edit, publish/unpublish and delete products, with image upload.
- Data is stored in the browser's `localStorage`, so changes are only visible on the same browser/device.
  A real backend and authentication are required before production use.
