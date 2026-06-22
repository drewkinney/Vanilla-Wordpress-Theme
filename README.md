# Ice Dream by NXTWRKS

WordPress Full Site Editing block theme. 25 ice cream flavor style variations. Zero build step.

Built by [NXTWRKS](https://nxtwrks.com/) — AI consulting for creative entrepreneurs.

---

## Requirements

| | |
|---|---|
| WordPress | 6.2+ |
| PHP | 8.0+ |
| Build step | None |

---

## What It Is

Ice Dream is an FSE (Full Site Editing) block theme built on WordPress 6.2's `theme.json` v2 architecture. Design tokens, typography, color, and layout are all defined in `theme.json` — the Site Editor controls everything. No page builder, no custom post types, no build pipeline.

The theme ships in three tiers, separated by flavor variation access:

| Tier | Flavors included |
|---|---|
| Free | Vanilla, Chocolate, Strawberry |
| Pro | + 7 additional flavors (10 total) |
| Agency | All 25 flavors |

Each flavor is a complete, production-ready color system that swaps in via the Site Editor's Styles panel — one click, no code.

---

## Theme Structure

```
ice-dream/
├── style.css              # Theme header + nav/CSS overrides
├── functions.php          # Asset enqueue, theme support, widget areas
├── theme.json             # Design tokens — Vanilla base palette + type scale
├── styles/                # 24 flavor variations (each overrides 4 color tokens)
│   ├── chocolate.json
│   ├── strawberry.json
│   └── ... (22 more)
├── parts/
│   ├── header.html        # Fixed frosted-glass nav
│   └── footer.html        # 4-column dark footer
├── patterns/              # 9 auto-registered block patterns
│   ├── hero.php
│   ├── client-strip.php
│   ├── stats.php
│   ├── about.php
│   ├── services.php
│   ├── cta.php
│   ├── featured-posts.php
│   ├── gallery.php
│   └── sponsors.php
└── templates/             # 7 block templates
    ├── front-page.html
    ├── home.html
    ├── single.html
    ├── page.html
    ├── page-2-col-right.html
    ├── page-2-col-left.html
    └── 404.html
```

---

## Design System

### Color Tokens

Seven tokens define the full palette. Flavor variations override four of them; the rest inherit.

| Token | Vanilla default | Role |
|---|---|---|
| `dark` | `#0a0d12` | Primary dark backgrounds, hero overlays |
| `body-foreground` | `#1a1a1a` | Body text |
| `muted` | `#6b6b6b` | Secondary text, captions |
| `light` | `#f5f4f0` | Section backgrounds |
| `border` | `#e3e0da` | Dividers, card borders |
| `accent` | `#111111` | Interactive elements, CTAs |
| `white` | `#ffffff` | Pure white |

Flavor styles only override `dark`, `light`, `accent`, and `border` — the four tokens that shift the visual character of a palette. Typography and neutral tones stay consistent across all 25 flavors.

### Type Scale

Eight named sizes, all fluid via `clamp()`:

| Name | Size | Use |
|---|---|---|
| `micro` | 0.75rem | Labels, legal |
| `small` | 0.875rem | Captions, meta |
| `body` | 1.05rem | Body copy |
| `stat` | clamp(3.5rem → 6rem) | Statistics display |
| `display-md` | clamp(2.4rem → 5.5rem) | Page titles, single post titles |
| `display-lg` | clamp(3.2rem → 8rem) | Blog hero |
| `display-xl` | clamp(5.5rem → 12rem) | Homepage hero headline |
| `display-404` | clamp(8rem → 20rem) | 404 background numeral |

System fonts only — no external font loads, no FOUT, no extra DNS lookups.

### Layout

- Content width: 720px (prose, single posts, pages)
- Wide width: 1200px (patterns, query grids, multi-column sections)
- All spacing in `rem`/`vh` — fluid, no magic pixel numbers

---

## The 25 Flavors

### Free Tier
- **Vanilla** — `#0a0d12` dark / `#f5f4f0` light / `#111111` accent — the base
- **Chocolate** — `#180e09` / `#faf5ef` / `#7c4a2c`
- **Strawberry** — `#1a0008` / `#fff5f6` / `#c4294a`

### Pro Tier (adds 7)
- **Mint Chip** — deep forest / cream mint / `#2d7a4f`
- **Butter Pecan** — warm brown / warm cream / `#8b5e2a`
- **Cookie Dough** — deep espresso / vanilla cream / `#5a3e28`
- **Salted Caramel** — dark amber / golden cream / `#b5732a`
- **Coffee** — espresso black / off-white / `#4a3728`
- **Matcha** — dark forest / pale jade / `#3d6b4a`
- **Cookies and Cream** — near-black / pure cream / `#2a2a2a`

### Agency Tier (adds 15)
- **Mango** — deep orange / pale mango / `#d4621a`
- **Lemon** — deep lemon / pale lemon / `#b8960a`
- **Blueberry** — deep navy / lavender white / `#3a4fa0`
- **Peach** — warm dark / peach cream / `#c45e2a`
- **Coconut** — deep ocean / coconut white / `#1a5f5f`
- **Peanut Butter** — dark umber / light tan / `#8b5e35`
- **Rocky Road** — very dark / off-white / `#3a1a0a`
- **Rum Raisin** — deep burgundy / warm ivory / `#6b2d4a`
- **Pistachio** — dark teal / pale mint / `#4a7a5a`
- **Black Cherry** — very deep burgundy / rose white / `#8b1a3a`
- **Dulce de Leche** — dark caramel / warm cream / `#7a4f1a`
- **Banana** — deep warm / bright cream / `#7a6a1a`
- **Lavender** — deep purple / lavender tint / `#6b4a8b`
- **Birthday Cake** — deep indigo / near-white / `#4a3a8b`
- **Neapolitan** — tricolor dark / warm white / `#7a2a4a`

---

## Templates

### `front-page.html`
Full marketing homepage assembly. Block order:

1. Header (template part)
2. Hero — full-viewport cover, `display-xl` headline, dual CTAs
3. Client strip — 6 client name columns, subtle border rule
4. Stats — dark 4-column cover section, large fluid numerals
5. About — 2-column layout, pull-quote accent, photo column
6. Services — 5 numbered rows (01–05), flex layout with grow inner group
7. Featured posts — `wp:query` 3-column card grid, 3 posts
8. Gallery — 2-column image gallery
9. Sponsors — pill-style sponsor list, `OZIUM` first position
10. CTA — dark cover, large headline, dual CTAs
11. Footer (template part)

### `home.html`
Blog index. 60vh cover hero with "The Blog" headline, then `wp:query` inheriting URL parameters — 9 posts per page, 3-column card grid, full pagination controls.

### `single.html`
Post view. Featured image as `wp:cover` at 72vh with post title overlay, author, and date. 720px constrained prose via `wp:post-content`. Tag/category footer row. Related posts section (3-column query, `inherit:false`).

### `page.html`
Clean full-width page. Dark cover header with `wp:post-title`, then 720px constrained content.

### `page-2-col-right.html`
Two-column layout: 66% content / 34% right sidebar. `sidebar-right` widget area registered and available in Appearance → Widgets.

### `page-2-col-left.html`
Flipped two-column: 34% left sidebar / 66% content. `sidebar-left` widget area.

### `404.html`
Standalone — no footer template part. Full-screen `wp:cover` at 100vh. Oversized `404` numeral in 6% white opacity sits behind the headline. Inline nav block (not the header template part, so the page renders completely isolated). "Page not found." headline, subtext, Home + Contact buttons. Footer attribution line pinned to bottom.

---

## Template Parts

### `parts/header.html`
Fixed frosted-glass navigation. Implemented via CSS class `.site-nav` on the `wp:group` — `backdrop-filter: blur(18px)`, `position: fixed` on `.wp-block-template-part.site-header`. `body { padding-top: 64px }` compensates. Contains site title, `wp:navigation` with `overlayMenu:"mobile"` for hamburger on small screens, and a CTA button.

`backdrop-filter` cannot be expressed in `theme.json` or block attributes — this CSS-class approach is the correct FSE solution.

### `parts/footer.html`
Dark background, 4-column grid (35% / 20% / 20% / 25%). Column 1: site title + tagline + CTA. Columns 2–3: vertical nav blocks (assigned in Site Editor). Column 4: attribution. Tagline: "Digital that moves the needle."

---

## Patterns

All 9 patterns auto-register via PHP docblock headers (WordPress 6.0+). Available in the block inserter under the **Ice Dream by NXTWRKS** category.

| Pattern | Description |
|---|---|
| `hero` | Full-viewport cover, `display-xl` headline, dual CTAs, scroll hint |
| `client-strip` | 6 client name columns, white bg, border-bottom |
| `stats` | Dark cover, 4 stat columns with right-border dividers, fluid numerals |
| `about` | 2-column — pull-quote left, photo right |
| `services` | 5 numbered rows (01–05), `service-num` monospace labels |
| `cta` | Dark cover, large headline, dual CTAs |
| `featured-posts` | `wp:query` 3-column grid, featured image + terms + title + excerpt |
| `gallery` | 2-column `wp:gallery`, 4 images |
| `sponsors` | Pill-style sponsor row, light bg, `OZIUM` in position 1 |

---

## Bootstrap Integration

Bootstrap 5.3.3 loads via jsDelivr CDN — both CSS and JS bundle. No local copy, no build step. Enqueued in `functions.php` with the ice-dream stylesheet depending on bootstrap so load order is guaranteed.

Button border-radius is overridden to `4px` to match the design system (Bootstrap default is `0.375rem`).

---

## Sidebar Widget Areas

Two widget areas registered for the 2-column page templates:

- `sidebar-right` — Appearance → Widgets → Right Sidebar
- `sidebar-left` — Appearance → Widgets → Left Sidebar

---

## CSS Architecture

All custom CSS lives in `style.css`. Nothing in `theme.json` inline styles. Rules exist only where `theme.json` cannot express the behavior:

- `position: fixed` nav
- `backdrop-filter` frosted glass
- `.about-pull` left accent border (pull-quote styling)
- `.stat-col` right-border dividers
- `.service-num` monospace number styling
- Gallery hover state
- Bootstrap button radius override
- 767px mobile breakpoint for stat columns and service rows

---

## Switching Flavors

1. Appearance → Editor → Styles (the circle icon, top right)
2. Browse styles panel
3. Click any flavor — live preview updates immediately
4. Save

The active style variation overrides only the 4 color tokens (`dark`, `light`, `accent`, `border`). All other tokens — body text, muted text, white — inherit from the base Vanilla `theme.json`. Typography, spacing, and layout are unaffected.

---

## Installing

1. Upload the `ice-dream/` directory to `wp-content/themes/`
2. Activate via Appearance → Themes
3. Go to Appearance → Editor to assign templates, customize nav menus, and pick a flavor

No CLI, no npm, no composer.

---

## Repo Structure

This repository contains two themes:

```
/
├── ice-dream/        # FSE block theme — Ice Dream by NXTWRKS (active development)
└── [root files]      # Vanilla — classic Bootstrap theme (legacy, untouched)
```

---

Built by NXTWRKS · [nxtwrks.com](https://nxtwrks.com/)
