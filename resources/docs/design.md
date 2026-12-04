# Design System

Dawistet Technology Industrial Limited — website and admin dashboard

This guide defines how the site looks. Everything comes from the **company logo**: its orange gear, the brick furnace and steel ducting, the gold swoosh and the "Quality Solution, Better Tomorrow." tagline. When adding a page or component, follow these rules. If something isn't covered, pick the option that looks most like the logo.

Where the rules live in code:

| What | File |
| --- | --- |
| Colour and font tokens, logo wordmark styles | `resources/css/theme.css` |
| Public site styles and light/dark theme | `resources/css/app.css` |
| Admin styles | `resources/css/admin.css` |
| Logo lockup component | `resources/views/components/logo.blade.php` |
| Fonts, favicon, theme start-up | `resources/views/partials/theme-init.blade.php` |
| Logo files | `public/images/` |

---

## 1. Brand principles

1. **Orange leads, gold accents.** Dawistet Orange is the primary colour for buttons, bands, links and highlights. Gold appears only in small touches, as it does in the logo.
2. **Engineered and solid.** Strong uppercase headings, clean blocks of colour, sharp angled corners. No busy textures or grid patterns.
3. **Light first.** The logo is designed on white, so the site defaults to a light theme. Dark mode uses deep charcoal.
4. **Photography does the storytelling.** Real industrial work (furnaces, pipework, crews) under a charcoal overlay.

## 2. Logo

### Files (`public/images/`)

Source artwork: `resources/brand/DAWISTET_Company_Logo.pdf` (1536 × 1024 raster on white). The logo is drawn on white, so it is always shown on white; on dark surfaces it sits on a rounded white chip.

| File | Size | Use |
| --- | --- | --- |
| (full logo) | — | Generate from the source PDF if a page needs the tagline; none does today |
| `logo-emblem-240.webp`, `logo-emblem-480.webp` | 240 / 480 wide | Gear-and-furnace emblem: header, mobile menu, admin sidebar, admin login, printed documents, error pages |
| `logo-email.jpg` | 480 wide | Emails and the PDF guide (no WebP support there) |
| `favicon.ico`, `favicon-32.png` | 16–48 px | Browser tab |
| `apple-touch-icon.png` | 180 × 180 | Phone home screen |

### Lockup

The header lockup is the **emblem** with the **name** to its right, set as real text so it stays sharp at every size:

```
[emblem]  DAWISTET              ← Montserrat 900, orange gradient
          — TECHNOLOGY —        ← Montserrat 800, near-black, gold-orange dashes
          INDUSTRIAL LIMITED    ← Montserrat 600, wide tracking (.28em), orange
```

Use the component instead of rebuilding it:

```blade
<x-logo />                                        {{-- header, mobile menu --}}
<x-logo size="sm" :href="route('admin.dashboard')" />  {{-- compact --}}
```

On charcoal backgrounds the lockup switches automatically to light oranges and white text.

### Rules
- **Clear space:** at least the height of the word "TECHNOLOGY" on every side.
- **Minimum size:** emblem 32 px tall; full logo 200 px wide (the tagline must stay readable).
- **Don't:** recolour the mark, stretch it, add shadows or outlines, remove its white background, put it on busy photos without a charcoal overlay, or rewrite the name in another font.
- **Legal name:** "Dawistet Technology Industrial Limited" (`config('site.company')`).

## 3. Colour

The primary colour is Dawistet Orange (the site's original "molten" orange, `#FF6A13`), on charcoal in dark mode and warm off-white in light mode. The logo artwork uses the same orange.

### Dawistet Orange — primary

| Token | Hex | Use |
| --- | --- | --- |
| `brand-50` | `#FFF4EC` | Tints, hover on white buttons |
| `brand-100` | `#FFE5D2` | Light fills |
| `brand-200` | `#FFC9A3` | |
| `brand-300` | `#FFB07A` | Accent text on charcoal |
| `brand-400` | `#FF8A3D` | Accent text and links on charcoal |
| `brand-500` | `#FF6A13` | Bright molten orange (glows, highlights) |
| **`brand-600`** | **`#CC4A0B`** | **Primary**: buttons, active tabs, links on white (white text 4.5 : 1) |
| `brand-700` | `#A83C0B` | Hover / pressed |
| `brand-800` | `#85300C` | Text on white buttons |
| `brand-900` | `#6B280D` | Deep ember (band gradients) |
| `brand-950` | `#3D1405` | Text on gold |
| `brand-cyan` | `#FF9A3C` | Light highlight (name kept for compatibility; use sparingly) |

### Swoosh Gold — accent only

| Token | Hex | Use |
| --- | --- | --- |
| `gold-300` | `#FFD27A` | Soft glows |
| **`gold-400`** | **`#FFB23F`** | **Main accent**: rules, underlines, small badges |
| `gold-500` | `#FA8C1E` | Small icons and arrows |
| `gold-600` | `#FA6400` | Swoosh orange: the wordmark dashes |

**Gold rules:**
- **Allowed:** the thin line before section labels; link and nav underlines; the 3 px bottom edge on primary buttons; the "high-temperature" spec badge; small value badges (A/B/C); outlined step numbers; background glows.
- **Not allowed:** buttons, bands, large tiles or body text. On white, gold fails contrast as text.

### Charcoal surfaces — dark mode and photo sections

| Token | Hex | Use |
| --- | --- | --- |
| `ink-950` | `#07090C` | Page background (dark), footer |
| `ink-900` | `#0B0F14` | Alternate section, inputs |
| `ink-800` | `#121821` | Cards |
| `ink-700` | `#1A2230` | Raised surfaces |
| `ink-600` | `#27313F` | Borders on charcoal |
| `steel-200/300/400` | `#CFD6E0` / `#AAB4C3` / `#8A96A8` | Body and muted text on charcoal |
| `charcoal` | `#2A2C36` | Gear grey (icons, if needed) |

### Light theme (default) surfaces

| Role | Hex |
| --- | --- |
| Page | `#FBF8F5` |
| Alternate section | `#F6EDE5` |
| Card / raised | `#F3E2D4` (site), `#FFFFFF` (admin panels) |
| Heading text | `#1F1A17` |
| Body text | `#2E2925` / `#3D3833` |
| Muted text | `#5F5A55` |
| Borders | `rgba(60, 45, 35, .12)` – `.24` |

### Status colours (admin)

| Meaning | Light | Dark |
| --- | --- | --- |
| Success (published, paid, completed) | `#15803D` | `#4ADE80` |
| Waiting (new, pending, sent) | `#B45309` | `#FFB23F` |
| In progress (contacted, confirmed, part-paid) | `#B45309` | `#FBBF24` |
| Danger (declined, delete) | `#DC2626` | `#F87171` |

### Signature effects
- **Brand stripe:** `.brand-bar`, the industrial hazard stripe in Dawistet orange on charcoal (`repeating-linear-gradient(-45deg, #CC4A0B 0 14px, #07090C 14px 28px)`). Used as a thin strip (6–8 px) at the top of the footer, forms, order cards, the admin sidebar and printed documents.
- **Orange band:** `.band-brand`, an orange gradient (`#6B280D → #A83C0B → #FF6A13`) with a soft gold glow in the corner. Used for the call-to-action section at the end of each page.
- **Hero glow:** `.heat-glow`, a soft orange glow with a hint of gold behind hero headlines.
- **Photo overlay:** a charcoal gradient (`from-ink-950`) over every photo so white text stays readable.
- **No grid or "Excel" patterns.** Backgrounds are solid colours or the soft glows above.

## 4. Typography

| Role | Font | Weights | Where |
| --- | --- | --- | --- |
| **Display**: headings, wordmark, buttons, stats | **Montserrat** | 600, 700, 800, 900 | `font-display` |
| **Body**: paragraphs, forms, tables | **Inter** | 400, 500, 600, 700 | `font-sans` (default) |
| **Technical**: labels, references, spec badges | **JetBrains Mono** | 400, 600 | `font-mono` |

Loaded from Google Fonts in `partials/theme-init.blade.php`.

**Why Montserrat:** the logo's "DAWISTET / TECHNOLOGY" lettering is a heavy, geometric, wide sans, and Montserrat at 800–900 matches it closely. **Inter** is highly readable at small sizes and sits quietly next to it. **JetBrains Mono** gives labels and reference numbers (Q-0001, 1750°C) a technical, spec-sheet feel.

### Type scale

| Element | Classes | Notes |
| --- | --- | --- |
| Home hero h1 | `font-display font-extrabold uppercase text-[11vw] sm:text-[8vw] lg:text-[6.5rem] leading-[.95]` | |
| Page hero h1 | `… text-[10vw] sm:text-[7.5vw] lg:text-[6rem]` | `<x-page-hero>` default |
| Section h2 | `font-display font-extrabold uppercase text-4xl sm:text-6xl leading-[1]` | |
| Card title | `font-display font-extrabold uppercase text-2xl`–`text-3xl` | |
| Section label | `font-mono text-xs uppercase tracking-mega` + gold rule | e.g. "— SUPPLY · ENGINEER · INSTALL" |
| Body | `text-lg leading-relaxed` (intro), `text-base` (default) | Inter |
| Buttons | `font-bold uppercase tracking-wider text-sm` | |

**Rules:**
- Headings are uppercase. Body text is sentence case.
- Montserrat is wide. Don't push display sizes above the scale, or long words ("INSTALLATION", "REFRACTORY") will overflow on phones.
- One highlighted phrase per heading, in orange (e.g. "BUILT TO **TAKE THE** HEAT."). An outlined word (`.text-outline`) may follow it.

## 5. Components

### Buttons

| Type | Look | Code |
| --- | --- | --- |
| **Primary** | Orange fill, white text, 3 px gold bottom edge; dark sweep on hover | `.btn-primary` (site, admin) |
| **Secondary** | Outline (`border-white/25` on charcoal, warm grey on light) | Utility classes |
| **On the orange band** | White fill with dark orange text, or white outline | `<x-cta-button>` / `<x-cta-button outline>` |
| **Danger** (admin) | Red fill | `.btn-danger` |

Arrows (→) follow the label. Angled corner (`.cut-corner-sm`) on primary site buttons.

### Cards
- Product and service cards use a flat surface (`bg-ink-900` → light `#F6EDE5`), a 1 px border, and an **orange border on hover**.
- Images sit in a fixed aspect ratio with zoom on hover (`.zoom`).
- Category badge: charcoal chip, mono uppercase. Spec badge: translucent, or **gold** when `is_hot`.

### Sections
- Vertical rhythm: `py-28 sm:py-36` for main sections, `max-w-7xl mx-auto px-4 sm:px-6` container.
- Alternate between page and alternate-section backgrounds; separate with angled cuts (`.cut-top`, `.cut-bottom`).
- Each page ends with the **orange band** (`<x-cta>`).
- The footer is always charcoal (`keep-dark`), starts with the orange brand stripe, and has no logo (the giant outlined "DAWISTET" closes the page instead).

### Header
- White and translucent (light theme) with a blur when scrolling. Logo lockup on the left, nav in the centre, theme toggle and primary "Request quote" button on the right.
- The active nav link gets a **gold underline**.

### Forms
- `.field` (site) and `.a-field` (admin): solid surface, 1 px border, **orange focus ring** (`0 0 0 3px rgba(255,106,19,.22)`).
- Labels: mono, uppercase, small. Errors in red under the field.

### Admin
- Light: `#FBF8F5` page with white panels. Dark: charcoal (`#07090C` page, `#0B0F14` panels).
- Active sidebar item: orange left border. Active filter chip: orange fill, white text.
- Top bar: side-panel toggle, greeting ("Good afternoon, Peter"), search, theme toggle.
- Stat tiles: neutral panels; the one "needs attention" tile is orange.

## 6. Light & dark themes

- **Light is the default.** Visitors can switch with the moon/sun button, and the choice is remembered (`localStorage: dawistet_theme`).
- **How it works:** markup is written for charcoal surfaces, and `html.light` rules in `app.css` remap those classes to the light palette. Anything inside `.keep-dark` (photo heroes, image cards, the orange band, the footer) keeps dark styling in both themes.
- When adding markup, write it for charcoal (`text-white`, `text-steel-300`, `bg-ink-900`, `text-brand-400`) and check it in both themes.

## 7. Imagery

- Real industrial photography: furnaces, pipework, insulation work, crews in PPE, finished installations. Replace the current placeholder stock photos with Dawistet's own project photos as they become available.
- Always under a charcoal gradient overlay (`bg-linear-to-t from-ink-950 …`) so text is readable.
- Product photos: 4:3, at least 900 px wide, subject centred.
- If an image fails to load, the charcoal-to-ember fallback surface (`.img-fallback`) shows instead.

## 8. Accessibility

- **Contrast.** Text meets WCAG AA (4.5:1). Measured ratios:

  | Pair | Ratio |
  | --- | --- |
  | Heading `#1F1A17` on white | 17.1 : 1 |
  | Orange `#CC4A0B` on white (and white on that orange) | 4.6 : 1 |
  | Muted `#56688C` on `#F5F8FE` | 5.3 : 1 |
  | `brand-400` on charcoal `#07090C` | 8.5 : 1 |
  | `brand-950` `#3D1405` on gold `#FFB23F` | 9.0 : 1 |
  | Gold on white | 1.8 : 1, which is why gold is never text on white |
- **Focus.** Every interactive element has a visible orange focus ring.
- **Motion.** Scroll reveals, the marquee and counters are disabled for visitors who prefer reduced motion.
- **Alt text.** Meaningful images get descriptive `alt`. Decorative images and the logo mark next to the text name use `alt=""`.

## 9. Checklist for new pages

- [ ] Uses `<x-layouts.site>` (or `<x-layouts.admin>`) and `<x-logo>`. Never a hand-made logo.
- [ ] Primary action is `.btn-primary` (orange). No gold buttons.
- [ ] Gold only on thin accents.
- [ ] Headings in Montserrat uppercase within the type scale; body in Inter.
- [ ] Solid backgrounds or the approved glows. No grid patterns.
- [ ] Looks right in light and dark themes, and at 390 px wide.
- [ ] Ends with the orange CTA band (public pages).
