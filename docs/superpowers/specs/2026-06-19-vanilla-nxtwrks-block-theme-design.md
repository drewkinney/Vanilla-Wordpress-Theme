# Vanilla NXTWRKS — WordPress Block Theme Modernization
**Date:** 2026-06-19
**Author:** Drew Kinney / NXTWRKS
**Status:** Approved for implementation

---

## Overview

Modernize the Vanilla classic WordPress theme (Bootstrap 3, PHP templates, WP_Query blocks) into a full FSE block theme targeting WordPress 6.x+. Release as open-source boilerplate with a free/pro tier model. "Powered by NXTWRKS" footer attribution ships in free tier; disabled by default in pro.

**Target users:** Both developers/agencies and content creators / small businesses.
**CSS framework:** Bootstrap 5 via CDN (free), Vite build pipeline (pro).
**Approach:** Full block theme — no PHP templates, no navwalker, no classic widgets.

---

## Architecture

### File Structure

```
vanilla-nxtwrks/
├── theme.json
├── style.css                        # Theme header only
├── functions.php                    # Enqueue, pattern registration, pro gate
│
├── templates/
│   ├── index.html                   # Fallback
│   ├── front-page.html              # Static homepage
│   ├── home.html                    # Blog index
│   ├── single.html                  # Single post
│   ├── page.html                    # Default static page
│   ├── archive.html                 # Archive fallback
│   ├── category.html
│   ├── tag.html
│   ├── author.html
│   ├── search.html
│   ├── 404.html
│   ├── page-1-col.html              # Full width
│   ├── page-2-col-left.html         # Sidebar left
│   ├── page-2-col-right.html        # Sidebar right
│   ├── page-no-title.html           # Hides H1 page title
│   ├── page-blank.html              # No header/footer (landing pages) [FREE]
│   ├── page-landing.html            # [PRO] No nav, conversion-focused
│   ├── page-coming-soon.html        # [PRO]
│   ├── page-maintenance.html        # [PRO]
│   ├── single-event.html            # [PRO] CPT
│   ├── archive-event.html           # [PRO] CPT
│   ├── single-portfolio.html        # [PRO] CPT
│   ├── archive-portfolio.html       # [PRO] CPT
│   ├── single-product.html          # [PRO] WooCommerce
│   ├── archive-product.html         # [PRO] WooCommerce
│   ├── page-cart.html               # [PRO] WooCommerce
│   └── page-checkout.html           # [PRO] WooCommerce
│
├── parts/
│   ├── header.html
│   ├── footer.html
│   └── footer-attribution.html      # "Powered by NXTWRKS" markup
│
├── patterns/                        # Block patterns (PHP, comment-header registered)
│   ├── featured-posts.php           # Query Loop: category=featured, 4-col grid
│   ├── gallery-grid.php             # Query Loop: category=gallery, 12-item grid
│   ├── gallery-footer.php           # Query Loop: gallery, footer strip
│   ├── sponsor-block.php            # Query Loop: category=sponsors
│   ├── carousel.php                 # BS5 carousel via Custom HTML block
│   ├── front-info.php               # Static content section
│   ├── [pro-patterns registered conditionally via inc/patterns.php]
│   ├── hero-text-left.php
│       ├── hero-split-image.php
│       ├── hero-full-bleed.php
│       ├── hero-video-bg.php
│       ├── testimonials-grid.php
│       ├── testimonials-quote.php
│       ├── pricing-2col.php
│       ├── pricing-3col.php
│       ├── pricing-toggle.php
│       ├── cta-banner.php
│       ├── cta-split.php
│       ├── cta-countdown.php
│       ├── team-grid.php
│       ├── faq-accordion.php
│       ├── stats-row.php
│       ├── icon-features-grid.php
│       ├── newsletter-signup.php
│       └── timeline-steps.php
│
├── styles/                          # Style variations (pro)
│   ├── dark.json
│   ├── editorial.json
│   └── bold.json
│
├── assets/
│   ├── js/script.js                 # BS5 init, sticky nav, carousel init
│   └── css/editor.css               # Block editor overrides, navbar classes
│
└── inc/
    ├── patterns.php                 # Pattern registration (free + gated pro)
    ├── pro.php                      # vanilla_is_pro(), license validation
    └── attribution.php              # Footer attribution filter
```

---

## theme.json — Design Token System

Maps Bootstrap 5's design tokens into WordPress's global style system. Site Editor and BS5 stay synchronized.

### Color Palette (BS5 semantic colors)
```json
"palette": [
  { "slug": "primary",   "color": "#0d6efd", "name": "Primary" },
  { "slug": "secondary", "color": "#6c757d", "name": "Secondary" },
  { "slug": "success",   "color": "#198754", "name": "Success" },
  { "slug": "danger",    "color": "#dc3545", "name": "Danger" },
  { "slug": "warning",   "color": "#ffc107", "name": "Warning" },
  { "slug": "info",      "color": "#0dcaf0", "name": "Info" },
  { "slug": "dark",      "color": "#212529", "name": "Dark" },
  { "slug": "light",     "color": "#f8f9fa", "name": "Light" },
  { "slug": "white",     "color": "#ffffff", "name": "White" }
]
```

### Typography
- Default stack: `system-ui, -apple-system, sans-serif` (zero external dependency)
- Brand stack: `Open Sans, sans-serif` (Google Fonts, loaded on demand)
- Font sizes: sm (0.875rem), base (1rem), lg (1.25rem), xl (1.5rem), 2xl (2rem), 3xl (3rem)

### Spacing (matches BS5 $spacer scale)
- 1 = 0.25rem, 2 = 0.5rem, 3 = 1rem, 4 = 1.5rem, 5 = 3rem

### Layout
- `contentSize`: 720px
- `wideSize`: 1140px (BS5 container-lg breakpoint)

---

## Bootstrap 5 Integration

### Free Tier — CDN
```php
wp_enqueue_style('bs5',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
    [], '5.3.3'
);
wp_enqueue_script('bs5',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
    [], '5.3.3', true
);
```
Zero build step. Works out of the box.

### Pro Tier — Local Vite Build
```php
if (vanilla_is_pro()) {
    wp_dequeue_style('bs5');
    wp_enqueue_style('bs5-custom',
        get_template_directory_uri() . '/dist/css/bootstrap.min.css',
        [], VANILLA_VERSION
    );
}
```
Pro ships with `package.json` + `vite.config.js` + `scss/bootstrap.scss` entry point.
Developers customize `$primary`, `$font-size-base`, grid breakpoints, etc. before building.

### Navigation
Navigation block replaces Bootstrap navwalker entirely. `editor.css` applies BS5 navbar classes to block output. Sticky header behavior: 5-line `IntersectionObserver` in `script.js`. No PHP required.

---

## Posts-as-Blocks Pattern System

The core paradigm is preserved. Editors create posts, assign them to named categories, and Query Loop block patterns pull those posts into page sections.

### How it works (modern)
Each `patterns/*.php` file contains a pre-configured Query Loop block with:
- `query.categorySlug` set to the target category (e.g., `featured`, `gallery`, `sponsors`)
- `postsPerPage` set to match the intended grid count
- Layout, image size, and excerpt length pre-configured

Editors never touch the pattern markup. They manage content by managing posts in categories — identical workflow to the classic theme.

### Example: featured-posts pattern
- Queries category: `featured`
- Shows: 4 posts
- Layout: BS5 `row` + `col-sm-6 col-md-3` grid via Group/Columns blocks
- Each post: thumbnail, title, excerpt, permalink button

### Category slugs (establish at install)
| Slug | Pattern | Count |
|---|---|---|
| `featured` | featured-posts | 4 |
| `gallery` | gallery-grid | 12 |
| `gallery` | gallery-footer | 6 |
| `sponsors` | sponsor-block | variable |

---

## Footer Attribution

### Logic
```php
// inc/attribution.php
function vanilla_show_attribution(): bool {
    return (bool) apply_filters('vanilla_nxtwrks_attribution', !vanilla_is_pro());
}
```

- Free tier: attribution on by default
- Pro tier: attribution off by default (disabled on license activation)
- Any tier: override with `add_filter('vanilla_nxtwrks_attribution', '__return_false')`

`footer-attribution.html` is a template part conditionally included in `footer.html` via a PHP block (or conditional comment approach compatible with block themes).

---

## Pro License Gate

```php
// inc/pro.php
function vanilla_is_pro(): bool {
    $key = get_option('vanilla_nxtwrks_license_key', '');
    if (empty($key)) return false;
    // Validate against license API (cached in transient, 24hr TTL)
    $cached = get_transient('vanilla_nxtwrks_pro_valid_' . md5($key));
    if ($cached !== false) return (bool) $cached;
    $valid = vanilla_validate_license_remote($key); // hits license endpoint
    set_transient('vanilla_nxtwrks_pro_valid_' . md5($key), $valid, DAY_IN_SECONDS);
    return $valid;
}
```

**License API dependency:** `vanilla_validate_license_remote()` calls a NXTWRKS-hosted endpoint (or third-party service — Freemius or Easy Digital Downloads are drop-in options). This endpoint must exist before pro sales open. Recommend Freemius for first version — handles key generation, renewals, and the wp-admin license UI. Implementation spec for the license server is out of scope here.

**Pro template gating:** WordPress auto-discovers all `.html` files in `templates/`. Pro templates live flat in `templates/` (same directory as free templates) but are hidden from the Site Editor UI via the `get_block_templates` filter until a valid pro license is active:

```php
add_filter('get_block_templates', function($templates) {
    if (vanilla_is_pro()) return $templates;
    $pro_slugs = ['page-landing', 'page-coming-soon', 'page-maintenance', ...];
    return array_filter($templates, fn($t) => !in_array($t->slug, $pro_slugs));
});
```

Pattern registration checks `vanilla_is_pro()` before calling `register_block_pattern()` for pro patterns.

---

## Free vs Pro Feature Matrix

### Free
- 11 core templates + 5 layout templates
- header, footer, footer-attribution template parts
- 6 foundational patterns (featured-posts, gallery-grid, gallery-footer, sponsor-block, carousel, front-info)
- BS5 5.3.x CDN
- theme.json design token system
- "Powered by NXTWRKS" attribution (filter-removable by developers)
- GitHub issues / community support

### Pro Personal (1 site)
- White-label: attribution auto-disabled
- Expanded pattern library (18 pro patterns)
- 3 style variations (dark, editorial, bold)
- Pro page templates (landing, coming-soon, maintenance)

### Pro Agency (unlimited sites)
- Everything in Pro Personal
- Block Locking — lock structural elements from client editors; "Client Mode" wp-admin toggle
- CPT Scaffolding — Events, Portfolio, Team, Testimonials, Sponsors (registered + templates + patterns)
- WooCommerce templates (activates when WooCommerce detected)
- Vite build pipeline (npm package)
- Demo content XML (one-click import)
- Multi-site compatible
- Priority support

### Lifetime
- Everything in Pro Agency
- All future updates

---

## Style Variations (Pro)

Each variation is a `styles/[name].json` file — switchable in Site Editor with zero code.

| Variation | Character |
|---|---|
| Default | Light, clean, neutral |
| Dark | Dark bg, light text, high contrast |
| Editorial | Newspaper-style, serif accents, dense typography |
| Bold | Heavy type, saturated color, large spacing |

---

## Error Handling & Edge Cases

- **No featured image on post**: Carousel and gallery patterns fall back to a placeholder via `has_post_thumbnail()` conditional in pattern markup
- **Empty category**: Query Loop block shows no output (no error state needed — block handles it natively)
- **WooCommerce not active**: Pro WooCommerce templates registered only when `class_exists('WooCommerce')`
- **Pro license invalid/expired**: `vanilla_is_pro()` returns false, pro patterns deregister, pro templates become inaccessible, attribution re-enables
- **CDN unreachable**: Standard browser fallback behavior; no local fallback shipped in free tier (pro build pipeline handles this)

---

## Open Source Considerations

- License: GPL v2 or later (required for WordPress theme repo compatibility)
- Repo: public GitHub under NXTWRKS org
- Pro files: distributed separately (not in public repo)
- `readme.txt`: WordPress.org-compatible format
- Theme check: must pass `Theme Check` plugin before first release
- Minimum WP version: 6.2 (FSE stable)
- Minimum PHP version: 8.0

---

## What Does Not Change

The core editorial workflow is identical to the classic theme:

1. Editor creates a post
2. Editor assigns it to a category (`featured`, `gallery`, etc.)
3. The corresponding block pattern automatically displays it

No retraining. No new CMS concepts. The block theme is invisible to content editors.
