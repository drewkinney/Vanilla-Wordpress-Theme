# Ice Dream by NXTWRKS — WordPress Block Theme Design Spec
**Date:** 2026-06-21
**Status:** Approved — ready for implementation

---

## Overview

Build a modern FSE (Full Site Editing) WordPress block theme called **Ice Dream by NXTWRKS** in a new `/ice-dream/` directory alongside the existing classic `Vanilla` theme — old files are untouched.

**Theme type:** Starter/product theme. Demo copy ("Northgate Digital") stays as placeholder content; end-users customize via the Site Editor.
**WP version target:** 6.2+
**Bootstrap version:** 5.3.3 via jsDelivr CDN (no build step)
**Canonical front page design:** v2 (`screens/front-page-v2.html`)
**Design source:** `#-Vanilla-NXTWRKS-—-WordPress-Block-Theme-Modernization/`

---

## Flavor Tiers

Style variations live in `styles/flavor.json`. Each file overrides only the 4 color tokens that change (`dark`, `light`, `accent`, `border`). The base `theme.json` is Vanilla — the Free tier default.

### Free (3 styles)

| # | Flavor | `--dark` | `--light` | Accent | `--border` |
|---|---|---|---|---|---|
| 1 | **Vanilla** *(base — `theme.json`)* | `#0a0d12` | `#f5f4f0` | `#111111` | `#e3e0da` |
| 2 | **Chocolate** | `#180e09` | `#faf5ef` | `#7c4a2c` | `#e0cfc0` |
| 3 | **Strawberry** | `#1a0d12` | `#fef2f4` | `#c93a52` | `#f5d5db` |

### Pro (10 styles — all Free + 7 more)

| # | Flavor | `--dark` | `--light` | Accent | `--border` |
|---|---|---|---|---|---|
| 4 | **Cookies & Cream** | `#111111` | `#f8f8f6` | `#222222` | `#dcdcd8` |
| 5 | **Mint Chip** | `#0a120e` | `#f0f9f4` | `#2d7a52` | `#c4e0d0` |
| 6 | **Cookie Dough** | `#100d07` | `#fdf8ee` | `#b87820` | `#e8d8b4` |
| 7 | **Rocky Road** | `#0e0a08` | `#f8f4f0` | `#4a2e1e` | `#ddd0c4` |
| 8 | **Butter Pecan** | `#110e06` | `#fef9e8` | `#c07820` | `#e8d890` |
| 9 | **Mango** | `#0f0a04` | `#fffbf0` | `#e8900a` | `#fce4a8` |
| 10 | **Pistachio** | `#0a0f0b` | `#f4f8f3` | `#5a7848` | `#c4d8bc` |

### Agency (25 styles — all Pro + 15 more)

| # | Flavor | `--dark` | `--light` | Accent | `--border` |
|---|---|---|---|---|---|
| 11 | **Lemon** | `#0f0f08` | `#ffffe8` | `#b8b000` | `#ecec80` |
| 12 | **Matcha** | `#080f0a` | `#f3f8f0` | `#4a7c3f` | `#b8d4b0` |
| 13 | **Salted Caramel** | `#120c04` | `#fef8e8` | `#d4880a` | `#f0d880` |
| 14 | **Dulce de Leche** | `#140e06` | `#fef6e0` | `#c87830` | `#e8cc98` |
| 15 | **Neapolitan** | `#160e0e` | `#fef8f8` | `#b84060` | `#f0d8dc` |
| 16 | **Black Cherry** | `#120810` | `#fdf0f5` | `#8c1a3a` | `#e0c0cc` |
| 17 | **Birthday Cake** | `#0f0a14` | `#faf0ff` | `#9060c8` | `#e0c8f0` |
| 18 | **Coffee** | `#100c08` | `#faf6f0` | `#6b4020` | `#d8c8b4` |
| 19 | **Peach** | `#140e08` | `#fff8f0` | `#e07040` | `#f8d8c0` |
| 20 | **Coconut** | `#0c100e` | `#f8fcf8` | `#4a6858` | `#d4e4d0` |
| 21 | **Blueberry** | `#08080f` | `#f4f0ff` | `#4840a0` | `#c8c0e8` |
| 22 | **Lavender** | `#0d0b12` | `#f8f4ff` | `#7860a8` | `#dcd4f0` |
| 23 | **Peanut Butter** | `#110d07` | `#fdf8ec` | `#a87030` | `#e8d4a8` |
| 24 | **Rum Raisin** | `#110a0c` | `#faf4f2` | `#7a3048` | `#e0c8cc` |
| 25 | **Banana** | `#0f0d06` | `#fffef2` | `#c89e00` | `#f0e4a0` |

**Notes:**
- Cookies & Cream is intentionally monochromatic — contrast comes from pure black vs warm white, no hue.
- Accent token drives: kicker text, active nav state, button hover, blockquote left border.
- Each `styles/*.json` overrides only `dark`, `light`, `accent`, `border`. All other tokens inherit from `theme.json`.

---

## File Architecture

```
ice-dream/
├── style.css                     ← Theme header + minimal overrides
├── functions.php                 ← CDN enqueue + theme support + pattern category
├── theme.json                    ← Design tokens (Vanilla = default)
├── styles/
│   ├── chocolate.json            ← Free
│   ├── strawberry.json           ← Free
│   ├── cookies-and-cream.json    ← Pro
│   ├── mint-chip.json            ← Pro
│   ├── cookie-dough.json         ← Pro
│   ├── rocky-road.json           ← Pro
│   ├── butter-pecan.json         ← Pro
│   ├── mango.json                ← Pro
│   ├── pistachio.json            ← Pro
│   ├── lemon.json                ← Agency
│   ├── matcha.json               ← Agency
│   ├── salted-caramel.json       ← Agency
│   ├── dulce-de-leche.json       ← Agency
│   ├── neapolitan.json           ← Agency
│   ├── black-cherry.json         ← Agency
│   ├── birthday-cake.json        ← Agency
│   ├── coffee.json               ← Agency
│   ├── peach.json                ← Agency
│   ├── coconut.json              ← Agency
│   ├── blueberry.json            ← Agency
│   ├── lavender.json             ← Agency
│   ├── peanut-butter.json        ← Agency
│   ├── rum-raisin.json           ← Agency
│   └── banana.json               ← Agency
├── templates/
│   ├── front-page.html           ← v2 front page design
│   ├── home.html                 ← Blog index
│   ├── single.html               ← Single post
│   ├── page.html                 ← Static page
│   ├── page-2-col-right.html     ← 2-column with right sidebar
│   ├── page-2-col-left.html      ← 2-column with left sidebar
│   └── 404.html                  ← Full-screen error page
├── parts/
│   ├── header.html               ← Frosted-glass nav (Navigation block)
│   └── footer.html               ← 4-col footer + Ice Dream attribution
└── patterns/
    ├── hero.php                  ← Full-viewport dark hero
    ├── client-strip.php          ← Client/sponsor name row
    ├── stats.php                 ← 4-stat dark overlay section
    ├── about.php                 ← 2-col image + text
    ├── services.php              ← 4-card service grid
    ├── featured-posts.php        ← Query Loop: category=featured
    ├── gallery.php               ← 4-col image grid
    ├── sponsors.php              ← Sponsor pill row
    └── cta.php                   ← Full-width dark CTA band
```

---

## Design Tokens (`theme.json`)

### Color Palette (Vanilla defaults)

| Token name        | Hex / value              | Use                                      |
|-------------------|--------------------------|------------------------------------------|
| `dark`            | `#0a0d12`                | Hero/footer backgrounds, overlays        |
| `body-foreground` | `#1a1a1a`                | Body text                                |
| `muted`           | `#6b6b6b`                | Secondary / caption text                 |
| `light`           | `#f5f4f0`                | Light section backgrounds                |
| `border`          | `#e3e0da`                | Dividers, card borders                   |
| `accent`          | `#111111`                | Kickers, active nav, blockquote border   |
| `white`           | `#ffffff`                | CTA button backgrounds, hero buttons     |

### Typography

- **Font family:** `system-ui, -apple-system, 'Segoe UI', sans-serif` (no external load)
- **Font sizes (named scale):**

| Name          | Value                            | Context                  |
|---------------|----------------------------------|--------------------------|
| `display-xl`  | `clamp(5.5rem, 11vw, 12rem)`     | Front page h1            |
| `display-lg`  | `clamp(3.2rem, 8vw, 8rem)`       | Page / blog h1           |
| `display-md`  | `clamp(2.4rem, 5.5vw, 5.5rem)`   | Single post h1           |
| `display-404` | `clamp(8rem, 22vw, 20rem)`       | 404 error number         |
| `stat`        | `clamp(3.5rem, 6.5vw, 6rem)`     | Stats section numbers    |
| `body`        | `1.05rem`                        | Prose content            |
| `small`       | `0.875rem`                       | Nav links, meta text     |
| `micro`       | `0.75rem`                        | Kickers, badges, labels  |

- **Font weights:** 400 (body), 500 (nav links), 600 (CTAs), 700 (kickers/badges), 800 (all headings)
- **Heading letter-spacing:** `-0.025em` to `-0.058em` (tighter at larger sizes)
- **Body line-height:** `1.78`
- **Heading line-height:** `0.93–0.96`

### Spacing

| Name   | Value  | Use                          |
|--------|--------|------------------------------|
| `xs`   | `4px`  | Badge padding                |
| `sm`   | `8px`  | Gap between inline elements  |
| `md`   | `16px` | Nav padding, card gaps       |
| `lg`   | `40px` | Horizontal section padding   |
| `xl`   | `64px` | Nav height                   |
| `2xl`  | `96px` | Section vertical padding     |

- **Container max-width:** `1200px`

### Border Radius

| Token     | Value  | Use                      |
|-----------|--------|--------------------------|
| `btn`     | `6px`  | All buttons              |
| `card`    | `6px`  | Cards (8px on hover)     |
| `pill`    | `5px`  | Nav hover, sponsor pills |
| `badge`   | `4px`  | Category badges          |

### Motion / Transitions

| Context         | Duration | Easing   |
|-----------------|----------|----------|
| Nav links       | `0.15s`  | ease     |
| Buttons         | `0.15s`  | ease     |
| Cards (hover)   | `0.20s`  | ease     |

### Effects (non-`theme.json` — handled in `style.css`)

- **Nav frosted glass:** `background: rgba(10,13,18,.88); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);`
- **Hero overlay:** `linear-gradient(to top, rgba(10,13,18,.97) 0%, rgba(10,13,18,.72) 42%, rgba(10,13,18,.35) 100%)`
- **Error page overlay:** `linear-gradient(to bottom, rgba(13,17,23,.82) 0%, rgba(13,17,23,.72) 50%, rgba(13,17,23,.88) 100%)`
- **Stats section overlay:** `rgba(10,13,18,.91)` flat

---

## Template Breakdown

### `front-page.html`
Sequence of block patterns + template parts:

1. Header part (`parts/header.html`)
2. Hero pattern — full-viewport, bg image (Cover block), dark overlay gradient, eyebrow kicker line, h1 `display-xl`, lead paragraph, two buttons (primary white + ghost outline), scroll hint text
3. Client strip pattern — white bg, border-bottom, label + client name columns
4. Stats pattern — bg image Cover block, `rgba(10,13,18,.91)` overlay, 4-column grid, each col has `display stat` number + label, right-border dividers between cols
5. About pattern — 2-col (50/50): left = text (kicker, h2, two paragraphs, button), right = image placeholder
6. Services pattern — `--light` bg, 4-col card grid, each card has icon placeholder + h5 + paragraph, hover box-shadow + translateY(-2px)
7. Featured posts pattern — Query Loop (category=featured, 3 posts), card layout with 16/9 thumbnail, category label, title, excerpt, "Read more" button
8. Gallery pattern — 4-col image grid (2-col mobile), aspect-ratio 1:1, hover scale(1.02)
9. Sponsors pattern — `--light` bg, border-top/bottom, pill row (2-col mobile → 6-col desktop)
10. CTA pattern — dark bg, centered heading + paragraph + button
11. Footer part (`parts/footer.html`)

### `home.html` (Blog index)
1. Header part
2. Page hero pattern — 60vh min-height 480px, bg image, overlay gradient (bottom-heavy), breadcrumb row, h1 `display-lg`, subtitle
3. Query Loop — all posts, 3-col card grid, pagination
4. Footer part

### `single.html`
1. Header part
2. Post hero pattern — 72vh min-height 520px, bg image, overlay, breadcrumb row, category badge (rounded pill, semi-transparent white), h1 `display-md`, post meta (date · author · read time)
3. Post content — max-width prose column (~720px), `body` size, `line-height 1.78`, h2 with `clamp(1.5rem, 2.8vw, 2.2rem)`, blockquote with 3px left border + left padding
4. Related posts — Query Loop (same category, 3 posts), same card layout as featured
5. Footer part

### `page.html`
1. Header part
2. Page hero pattern — 60vh min-height 440px, bg image, overlay, breadcrumb row, h1 `display-lg`, optional subtitle paragraph
3. Page content — full-width prose, h2 `clamp(1.5rem, 3vw, 2.2rem)` weight 800
4. Footer part

### `page-2-col-right.html`
1. Header part
2. Page hero pattern (same as `page.html`)
3. Two-column body: col-md-8 (main content) + col-md-4 (sidebar widget area, right)
4. Footer part

### `page-2-col-left.html`
1. Header part
2. Page hero pattern (same as `page.html`)
3. Two-column body: col-md-4 (sidebar widget area, left) + col-md-8 (main content)
4. Footer part

### `404.html`
**Special layout — no footer, no scroll, full-screen:**
- Fixed full-bleed bg image (position: fixed, inset: 0)
- Full-screen overlay gradient (top-to-bottom dark)
- Inline nav (not the `header` part — position: relative within the stacked layout)
- Error body centered: label micro text → `display-404` "404" number → h2 headline → paragraph → two buttons (home + contact)

---

## Template Parts

### `parts/header.html`
- Fixed position, full-width
- `rgba(10,13,18,.88)` bg + `backdrop-filter: blur(18px)`
- `border-bottom: 1px solid rgba(255,255,255,.06)`
- Height: `64px`
- Left: site title/logo (Navigation block Site Title element)
- Right: Navigation block (primary menu) + "Start a project" CTA button (white, `6px` radius)
- Mobile: hamburger collapse (Bootstrap `navbar-toggler` behavior via BS5 JS)

### `parts/footer.html`
- Dark bg (`--dark` token), white text
- 4-column grid (stacks on mobile):
  - Col 1 (wide): site name + tagline + social links
  - Col 2: "Work" nav links list
  - Col 3: "Company" nav links list
  - Col 4: Contact address block
- `<hr>` divider
- Bottom row: copyright paragraph (left) + attribution (right): `Theme: Ice Dream by NXTWRKS — Powered by NXTWRKS`
- Attribution removed in Pro/Agency (white-label)

---

## Block Patterns Detail

### `hero.php`
- **Registration:** category `ice-dream`, title "Hero — Full Viewport"
- **Block:** `wp:cover` with placeholder image, custom overlay color `rgba(10,13,18,.88)`, min-height 100vh, align full
- **Inner:** `wp:group` max-width 1200px, padding 120px 40px 108px
  - `wp:paragraph` (kicker: service list, micro weight 700 uppercase tracking)
  - `wp:heading` h1 `display-xl`
  - `wp:paragraph` (lead, max-width 460px)
  - `wp:buttons` (primary white btn + ghost outline btn)
  - `wp:paragraph` (scroll hint micro text)

### `client-strip.php`
- **Block:** `wp:group` white bg, border-bottom `--border`, padding 28px 40px
- **Inner:** flex row — `wp:paragraph` label + `wp:columns` (6 cols, client name placeholders)

### `stats.php`
- **Block:** `wp:cover` with placeholder image, overlay `rgba(10,13,18,.91)`, align full
- **Inner:** `wp:group` max-width 1200px, padding 96px 40px
  - `wp:columns` (4 cols, each with right-border class)
    - Each col: `wp:heading` `display stat` number + `wp:paragraph` label

### `about.php`
- **Block:** `wp:group` white bg, border-bottom `--border`
- **Inner:** `wp:columns` (50/50, min-height 600px)
  - Left col: `wp:group` with padding 96px 80px 96px 40px — kicker + h2 + 2 paragraphs + button
  - Right col: `wp:image` full-height placeholder

### `services.php`
- **Block:** `wp:group` bg `--light`
- **Inner:** `wp:columns` (4-col, gap 24px)
  - Each col: `wp:group` (card styles: white bg, border `--border`, radius 8px, padding 28px 24px) — icon placeholder + h5 + paragraph

### `featured-posts.php`
- **Block:** `wp:query` (query: posts_per_page=3, category_name=featured)
  - Template: `wp:post-featured-image` (16/9, radius 6px top) + `wp:post-terms` + `wp:post-title` h5 + `wp:post-excerpt` + `wp:read-more` button
- Wrapped in `wp:group` with section heading + "View all" link

### `gallery.php`
- **Block:** `wp:gallery` (columns=4, imageCrop=true, linkTo=none)
  - Placeholder images with aspect-ratio 1:1, radius 6px, hover handled via `style.css`

### `sponsors.php`
- **Block:** `wp:group` bg `--light`, border-top/bottom `--border`, padding 28px 40px
- **Inner:** kicker label + `wp:columns` (6-col, each col a pill-styled paragraph)

### `cta.php`
- **Block:** `wp:cover` no image, bg color `--dark`, align full, text-align center
- **Inner:** `wp:heading` h2 + `wp:paragraph` + `wp:buttons` (single white button)

---

## `functions.php`

```php
<?php
function ice_dream_enqueue() {
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );
    wp_enqueue_style(
        'ice-dream',
        get_stylesheet_uri(),
        ['bootstrap'],
        '1.0.0'
    );
    wp_enqueue_script(
        'bootstrap-bundle',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.3',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'ice_dream_enqueue' );

function ice_dream_setup() {
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'ice_dream_setup' );

function ice_dream_pattern_category( $categories ) {
    $categories[] = [
        'slug'  => 'ice-dream',
        'label' => __( 'Ice Dream by NXTWRKS', 'ice-dream' ),
    ];
    return $categories;
}
add_filter( 'block_categories_all', 'ice_dream_pattern_category' );
```

---

## `style.css` (non-`theme.json` overrides)

```css
/*
Theme Name: Ice Dream by NXTWRKS
Theme URI: https://nxtwrks.com/
Author: NXTWRKS
Author URI: https://nxtwrks.com/
Description: FSE block theme. 25 ice cream flavor style variations. Bootstrap 5.3. Zero build step. GPL v2.
Version: 1.0.0
Requires at least: 6.2
Tested up to: 6.7
Requires PHP: 8.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: ice-dream
*/

/* Nav frosted glass — not expressible in theme.json */
.wp-block-template-part.site-header .site-nav,
.site-nav {
  backdrop-filter: blur(18px);
  -webkit-backdrop-filter: blur(18px);
}

/* Hero overlay gradient */
.wp-block-cover.hero-cover .wp-block-cover__image-background + .wp-block-cover__gradient-background {
  background: linear-gradient(to top, rgba(10,13,18,.97) 0%, rgba(10,13,18,.72) 42%, rgba(10,13,18,.35) 100%) !important;
}

/* Gallery hover */
.wp-block-gallery .wp-block-image img {
  transition: transform .2s ease;
}
.wp-block-gallery .wp-block-image:hover img {
  transform: scale(1.02);
}

/* Service card hover */
.pattern-service-card {
  transition: box-shadow .2s ease, transform .2s ease;
}
.pattern-service-card:hover {
  box-shadow: 0 8px 24px rgba(0,0,0,.08);
  transform: translateY(-2px);
}

/* Bootstrap button radius override */
.btn { border-radius: 6px !important; }

/* Sponsor pills */
.sponsor-pill {
  background: var(--wp--preset--color--light);
  border: 1px solid var(--wp--preset--color--border);
  border-radius: 6px;
  padding: 12px 24px;
  font-weight: 600;
  font-size: .85rem;
  color: var(--wp--preset--color--muted);
  text-align: center;
}
```

---

## Responsive Behavior

All breakpoints use Bootstrap 5's system. No custom breakpoints needed — the design's grid columns (`col-sm-*`, `col-md-*`) map directly. Mobile-specific overrides:

| Breakpoint | Nav behavior | Grid |
|---|---|---|
| < 768px | Hamburger collapse (BS5 JS) | Single column |
| 768–1024px | Full nav | 2-col grids |
| 1024px+ | Full nav | 3–4-col grids |

---

## Attribution

Free tier includes in `parts/footer.html`:
```
Theme: Ice Dream by NXTWRKS — Powered by NXTWRKS
```
Attribution is removed in Pro/Agency tier (white-label).

---

## Out of Scope (this spec)

- Pro/Agency templates (Landing Page, Coming Soon, Maintenance, Events CPT, Portfolio CPT, WooCommerce)
- Tier enforcement / license gating (Pro/Agency flavor unlock mechanism)
- Vite/SCSS build pipeline (Pro tier)
- Demo content XML
- Block locking / Client Mode (Pro tier)
