# Design System

Dawistet Technology Industrial Limited — website and admin dashboard

This guide defines how the site looks. Everything comes from the **company logo**: its blue "D", the gear and globe, the circuit lines, and the gold-to-orange swoosh. When adding a page or component, follow these rules. If something isn't covered, pick the option that looks most like the logo.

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

1. **Blue leads, gold accents.** Dawistet Blue is the primary colour for buttons, bands, links and highlights. Gold appears only in small touches, as it does in the logo.
2. **Engineered and solid.** Strong uppercase headings, clean blocks of colour, sharp angled corners. No busy textures or grid patterns.
3. **Light first.** The logo is designed on white, so the site defaults to a light theme. Dark mode uses deep navy, never black.
4. **Photography does the storytelling.** Real industrial work (furnaces, pipework, crews) under a navy overlay.

## 2. Logo

### Files (`public/images/`)

| File | Size | Use |
| --- | --- | --- |
| `logo.png` | 1672 × 941, transparent | Master artwork. Don't load directly on pages (≈950 KB) |
| `logo-mark-200.png` | 200 × 107 | Header, mobile menu, admin sidebar, printed documents |
| `logo-mark-420.png` | 420 × 225 | Admin login, large placements |
| `favicon.ico`, `favicon-32.png` | 16–48 px | Browser tab |
| `apple-touch-icon.png` | 180 × 180, white background | Phone home screen |

### Lockup

The full logo is the **mark** with the **name** to its right, set as real text so it stays sharp at every size:

```
[D mark]  DAWISTET              ← Montserrat 900, blue gradient
          — TECHNOLOGY —        ← Montserrat 800, near-black, gold-orange dashes
          INDUSTRIAL LIMITED    ← Montserrat 600, wide tracking (.28em), blue
```

Use the component instead of rebuilding it:

```blade
<x-logo />                                        {{-- header, mobile menu --}}
<x-logo size="sm" :href="route('admin.dashboard')" />  {{-- compact --}}
```

On navy backgrounds the lockup switches automatically to light blues and white text.

### Rules
- **Clear space:** at least the height of the word "TECHNOLOGY" on every side.
- **Minimum size:** mark 32 px tall on screen.
- **Don't:** recolour the mark, stretch it, add shadows or outlines, put it on busy photos without a navy overlay, or rewrite the name in another font.
- **Legal name:** "Dawistet Technology Industrial Limited" (`config('site.company')`).

## 3. Colour

All colours were sampled from the logo artwork.

### Dawistet Blue — primary

| Token | Hex | Use |
| --- | --- | --- |
| `brand-50` | `#EEF5FF` | Tints, hover on white buttons |
| `brand-100` | `#D9E9FF` | Light fills |
| `brand-200` | `#B3D3FF` | |
| `brand-300` | `#7CB6FF` | Accent text on navy |
| `brand-400` | `#3D93F5` | Accent text and links on navy |
| `brand-500` | `#0F74EA` | Bright azure (top of the "D") |
| **`brand-600`** | **`#0A5CD6`** | **Primary**: buttons, active tabs, links on white |
| `brand-700` | `#0A46B8` | Hover / pressed |
| `brand-800` | `#0A3394` | Text on white buttons |
| `brand-900` | `#0A2272` | Deep navy (bottom of the "D") |
| `brand-950` | `#061547` | Text on gold |
| `brand-cyan` | `#12B5F5` | Circuit-line highlight (use sparingly) |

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

### Navy surfaces — dark mode and photo sections

| Token | Hex | Use |
| --- | --- | --- |
| `ink-950` | `#040B24` | Page background (dark), footer |
| `ink-900` | `#071434` | Alternate section, inputs |
| `ink-800` | `#0C1D48` | Cards |
| `ink-700` | `#13285C` | Raised surfaces |
| `ink-600` | `#1E3772` | Borders on navy |
| `steel-200/300/400` | `#D5DEEE` / `#B3C2DD` / `#8FA3C7` | Body and muted text on navy |
| `charcoal` | `#2A2C36` | Gear grey (icons, if needed) |

### Light theme (default) surfaces

| Role | Hex |
| --- | --- |
| Page | `#F5F8FE` |
| Alternate section | `#EAF1FC` |
| Card / raised | `#DCE7F8` (site), `#FFFFFF` (admin panels) |
| Heading text | `#0A1F4D` |
| Body text | `#22324F` / `#33446A` |
| Muted text | `#56688C` |
| Borders | `rgba(10, 34, 114, .12)` – `.24` |

### Status colours (admin)

| Meaning | Light | Dark |
| --- | --- | --- |
| Success (published, paid, completed) | `#15803D` | `#4ADE80` |
| Waiting (new, pending, sent) | `#B45309` | `#FFB23F` |
| In progress (contacted, confirmed, part-paid) | `#B45309` | `#FBBF24` |
| Danger (declined, delete) | `#DC2626` | `#F87171` |

### Signature effects
- **Brand stripe:** `.brand-bar`, the industrial hazard stripe in Dawistet blue on navy (`repeating-linear-gradient(-45deg, #0A5CD6 0 14px, #040B24 14px 28px)`). Used as a thin strip (6–8 px) at the top of the footer, forms, order cards, the admin sidebar and printed documents.
- **Blue band:** `.band-brand`, a blue gradient (`#0A2272 → #0A46B8 → #0F74EA`) with a soft gold glow in the corner. Used for the call-to-action section at the end of each page.
- **Hero glow:** `.heat-glow`, a soft blue glow with a hint of gold behind hero headlines.
- **Photo overlay:** a navy gradient (`from-ink-950`) over every photo so white text stays readable.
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
- One highlighted phrase per heading, in blue (e.g. "BUILT TO **TAKE THE** HEAT."). An outlined word (`.text-outline`) may follow it.

## 5. Components

### Buttons

| Type | Look | Code |
| --- | --- | --- |
| **Primary** | Blue fill, white text, 3 px gold bottom edge; navy sweep on hover | `.btn-primary` (site, admin) |
| **Secondary** | Outline (`border-white/25` on navy, blue-grey on light) | Utility classes |
| **On the blue band** | White fill with navy-blue text, or white outline | `<x-cta-button>` / `<x-cta-button outline>` |
| **Danger** (admin) | Red fill | `.btn-danger` |

Arrows (→) follow the label. Angled corner (`.cut-corner-sm`) on primary site buttons.

### Cards
- Product and service cards use a flat surface (`bg-ink-900` → light `#EAF1FC`), a 1 px border, and a **blue border on hover**.
- Images sit in a fixed aspect ratio with zoom on hover (`.zoom`).
- Category badge: navy chip, mono uppercase. Spec badge: translucent, or **gold** when `is_hot`.

### Sections
- Vertical rhythm: `py-28 sm:py-36` for main sections, `max-w-7xl mx-auto px-4 sm:px-6` container.
- Alternate between page and alternate-section backgrounds; separate with angled cuts (`.cut-top`, `.cut-bottom`).
- Each page ends with the **blue band** (`<x-cta>`).
- The footer is always navy (`keep-dark`), starts with the blue brand stripe, and has no logo (the giant outlined "DAWISTET" closes the page instead).

### Header
- White and translucent (light theme) with a blur when scrolling. Logo lockup on the left, nav in the centre, theme toggle and primary "Request quote" button on the right.
- The active nav link gets a **gold underline**.

### Forms
- `.field` (site) and `.a-field` (admin): solid surface, 1 px border, **blue focus ring** (`0 0 0 3px rgba(15,116,234,.22)`).
- Labels: mono, uppercase, small. Errors in red under the field.

### Admin
- Light: `#F5F8FE` page with white panels. Dark: navy (`#040B24` page, `#071434` panels).
- Active sidebar item: blue left border. Active filter chip: blue fill, white text.
- Top bar: side-panel toggle, greeting ("Good afternoon, Peter"), search, theme toggle.
- Stat tiles: neutral panels; the one "needs attention" tile is blue.

## 6. Light & dark themes

- **Light is the default.** Visitors can switch with the moon/sun button, and the choice is remembered (`localStorage: dawistet_theme`).
- **How it works:** markup is written for navy surfaces, and `html.light` rules in `app.css` remap those classes to the light palette. Anything inside `.keep-dark` (photo heroes, image cards, the blue band, the footer) keeps navy styling in both themes.
- When adding markup, write it for navy (`text-white`, `text-steel-300`, `bg-ink-900`, `text-brand-400`) and check it in both themes.

## 7. Imagery

- Real industrial photography: furnaces, pipework, insulation work, crews in PPE, finished installations. Replace the current placeholder stock photos with Dawistet's own project photos as they become available.
- Always under a navy gradient overlay (`bg-linear-to-t from-ink-950 …`) so text is readable.
- Product photos: 4:3, at least 900 px wide, subject centred.
- If an image fails to load, the navy-to-blue fallback surface (`.img-fallback`) shows instead.

## 8. Accessibility

- **Contrast.** Text meets WCAG AA (4.5:1). Measured ratios:

  | Pair | Ratio |
  | --- | --- |
  | Navy `#0A1F4D` on white | 16.0 : 1 |
  | Blue `#0A5CD6` on white (and white on that blue) | 6.0 : 1 |
  | Muted `#56688C` on `#F5F8FE` | 5.3 : 1 |
  | `brand-400` on navy `#040B24` | 6.2 : 1 |
  | Navy `#061547` on gold `#FFB23F` | 9.7 : 1 |
  | Gold on white | 1.8 : 1, which is why gold is never text on white |
- **Focus.** Every interactive element has a visible blue focus ring.
- **Motion.** Scroll reveals, the marquee and counters are disabled for visitors who prefer reduced motion.
- **Alt text.** Meaningful images get descriptive `alt`. Decorative images and the logo mark next to the text name use `alt=""`.

## 9. Checklist for new pages

- [ ] Uses `<x-layouts.site>` (or `<x-layouts.admin>`) and `<x-logo>`. Never a hand-made logo.
- [ ] Primary action is `.btn-primary` (blue). No orange or gold buttons.
- [ ] Gold only on thin accents.
- [ ] Headings in Montserrat uppercase within the type scale; body in Inter.
- [ ] Solid backgrounds or the approved glows. No grid patterns.
- [ ] Looks right in light and dark themes, and at 390 px wide.
- [ ] Ends with the blue CTA band (public pages).
