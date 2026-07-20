# Ice Dream — Phase 1: Foundation

> **Part of:** [Ice Dream Block Theme Plan](2026-06-21-ice-dream-block-theme.md)
> **Produces:** `ice-dream/` directory scaffold, `style.css`, `functions.php`, `theme.json`, all 24 `styles/*.json` flavor variations

---

### Task 1: Scaffold

**Files:**
- Create: `ice-dream/style.css`
- Create: `ice-dream/functions.php`
- Create dirs: `ice-dream/styles/`, `ice-dream/templates/`, `ice-dream/parts/`, `ice-dream/patterns/`

- [ ] **Step 1: Create directory tree**

```bash
mkdir -p ice-dream/{styles,templates,parts,patterns}
```

Expected: no output, no error.

- [ ] **Step 2: Write `ice-dream/style.css`**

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

/* ── Fixed frosted-glass nav ─────────────────────────────────── */
.wp-block-template-part.site-header {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 200;
}
.site-nav {
  background: rgba(10,13,18,.88);
  backdrop-filter: blur(18px);
  -webkit-backdrop-filter: blur(18px);
  border-bottom: 1px solid rgba(255,255,255,.06);
  height: 64px;
  padding: 0 40px;
  display: flex;
  align-items: center;
}

/* ── Push body below fixed nav ───────────────────────────────── */
body { padding-top: 64px; }

/* ── Nav brand ───────────────────────────────────────────────── */
.site-nav .wp-block-site-title a {
  font-size: 1rem;
  font-weight: 800;
  letter-spacing: -.025em;
  color: #fff !important;
  text-decoration: none;
}
.site-nav .wp-block-navigation a {
  font-size: .875rem;
  font-weight: 500;
  color: rgba(255,255,255,.6);
  text-decoration: none;
  padding: 6px 14px;
  border-radius: 5px;
  transition: color .15s, background .15s;
}
.site-nav .wp-block-navigation a:hover {
  color: #fff;
  background: rgba(255,255,255,.07);
}

/* ── About section pull-quote left border ────────────────────── */
.about-pull {
  border-left: 3px solid var(--wp--preset--color--accent);
  padding-left: 24px;
}

/* ── Stats columns right-border dividers ─────────────────────── */
.stat-col {
  padding: 0 48px;
  border-right: 1px solid rgba(255,255,255,.08);
}
.stat-col:first-child { padding-left: 0; }
.stat-col--last,
.stat-col:last-child { border-right: none; }

/* ── Services numbered rows ──────────────────────────────────── */
.service-num {
  font-family: ui-monospace, 'SF Mono', Menlo, monospace;
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: .1em;
  color: #c0bdb7;
  min-width: 64px;
  flex-shrink: 0;
}
.service-row { gap: 32px; }

/* ── Client strip label divider ──────────────────────────────── */
.client-strip-label {
  flex-shrink: 0;
  padding-right: 32px;
  border-right: 1px solid var(--wp--preset--color--border);
  margin-right: 32px;
}
.client-logo {
  padding: 0 28px;
  border-right: 1px solid var(--wp--preset--color--border);
  line-height: 1;
  white-space: nowrap;
}
.client-logo:last-child { border-right: none; }

/* ── Section kicker label ────────────────────────────────────── */
.section-kicker {
  display: block;
  font-size: .68rem;
  font-weight: 700;
  letter-spacing: .18em;
  text-transform: uppercase;
  color: #888;
  margin-bottom: 20px;
}

/* ── Gallery / work grid hover ───────────────────────────────── */
.wp-block-gallery .wp-block-image img,
.work-item img {
  transition: transform .6s cubic-bezier(.25,.46,.45,.94);
}
.wp-block-gallery .wp-block-image:hover img,
.work-item:hover img { transform: scale(1.05); }

/* ── Work grid overlay ───────────────────────────────────────── */
.work-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(10,13,18,.85) 0%, rgba(10,13,18,.2) 55%, transparent 100%);
  opacity: 0;
  transition: opacity .3s;
}
.work-item:hover .work-overlay { opacity: 1; }

/* ── Sponsor pills ───────────────────────────────────────────── */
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

/* ── Bootstrap button radius override ───────────────────────── */
.btn { border-radius: 6px !important; }

/* ── Footer ──────────────────────────────────────────────────── */
.wp-block-template-part footer .col-head {
  font-size: .62rem;
  font-weight: 700;
  letter-spacing: .16em;
  text-transform: uppercase;
  color: rgba(255,255,255,.28);
  margin-bottom: 18px;
}
.wp-block-template-part footer a { transition: color .15s; }
.wp-block-template-part footer a:hover { color: #e6edf3; }

/* ── Responsive ──────────────────────────────────────────────── */
@media (max-width: 767px) {
  .site-nav { padding: 0 20px; }
  .stats-inner,
  .hero-inner { padding-left: 20px; padding-right: 20px; }
  .about-text { padding: 48px 20px; }
  .stat-col { padding: 0 20px; border-right: none; border-bottom: 1px solid rgba(255,255,255,.08); padding-bottom: 32px; margin-bottom: 32px; }
}
```

- [ ] **Step 3: Write `ice-dream/functions.php`**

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
        [ 'bootstrap' ],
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

- [ ] **Step 4: Verify scaffold**

```bash
ls ice-dream/
ls ice-dream/styles/ ice-dream/templates/ ice-dream/parts/ ice-dream/patterns/
```

Expected: `style.css  functions.php  styles/  templates/  parts/  patterns/` — 4 empty subdirs.

- [ ] **Step 5: Commit**

```bash
git add ice-dream/style.css ice-dream/functions.php
git commit -m "feat(ice-dream): scaffold theme — style.css, functions.php, directory structure"
```

---

### Task 2: `theme.json`

**Files:**
- Create: `ice-dream/theme.json`

- [ ] **Step 1: Write `ice-dream/theme.json`**

```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "settings": {
    "appearanceTools": true,
    "color": {
      "custom": true,
      "customDuotone": false,
      "defaultDuotone": false,
      "defaultGradients": false,
      "defaultPalette": false,
      "palette": [
        { "slug": "dark",            "name": "Dark",   "color": "#0a0d12" },
        { "slug": "body-foreground", "name": "Body",   "color": "#1a1a1a" },
        { "slug": "muted",           "name": "Muted",  "color": "#6b6b6b" },
        { "slug": "light",           "name": "Light",  "color": "#f5f4f0" },
        { "slug": "border",          "name": "Border", "color": "#e3e0da" },
        { "slug": "accent",          "name": "Accent", "color": "#111111" },
        { "slug": "white",           "name": "White",  "color": "#ffffff" }
      ]
    },
    "layout": {
      "contentSize": "720px",
      "wideSize": "1200px"
    },
    "spacing": {
      "units": ["px", "em", "rem", "vh", "vw"]
    },
    "typography": {
      "customFontSize": true,
      "defaultFontSizes": false,
      "fontSizes": [
        { "slug": "micro",       "name": "Micro",       "size": "0.75rem" },
        { "slug": "small",       "name": "Small",       "size": "0.875rem" },
        { "slug": "body",        "name": "Body",        "size": "1.05rem" },
        { "slug": "stat",        "name": "Stat",        "size": "clamp(3.5rem, 6.5vw, 6rem)" },
        { "slug": "display-md",  "name": "Display MD",  "size": "clamp(2.4rem, 5.5vw, 5.5rem)" },
        { "slug": "display-lg",  "name": "Display LG",  "size": "clamp(3.2rem, 8vw, 8rem)" },
        { "slug": "display-xl",  "name": "Display XL",  "size": "clamp(5.5rem, 11vw, 12rem)" },
        { "slug": "display-404", "name": "Display 404", "size": "clamp(8rem, 22vw, 20rem)" }
      ],
      "fontFamilies": [
        {
          "slug": "system",
          "name": "System UI",
          "fontFamily": "system-ui, -apple-system, 'Segoe UI', sans-serif"
        }
      ]
    }
  },
  "styles": {
    "color": {
      "background": "#ffffff",
      "text": "#1a1a1a"
    },
    "typography": {
      "fontFamily": "var(--wp--preset--font-family--system)",
      "fontSize":   "var(--wp--preset--font-size--body)",
      "lineHeight": "1.78"
    },
    "elements": {
      "heading": {
        "typography": {
          "fontWeight": "800",
          "lineHeight": "0.93"
        }
      },
      "link": {
        "color": {
          "text": "var(--wp--preset--color--accent)"
        }
      }
    }
  }
}
```

- [ ] **Step 2: Verify JSON parses**

```bash
python3 -c "import json; json.load(open('ice-dream/theme.json')); print('valid')"
```

Expected: `valid`

- [ ] **Step 3: Commit**

```bash
git add ice-dream/theme.json
git commit -m "feat(ice-dream): add theme.json design tokens — Vanilla default palette"
```

---

### Task 3: Flavor Style Variations (24 files)

**Files:**
- Create: `ice-dream/styles/*.json` — 24 files, one per flavor (Vanilla is the base in `theme.json`)

Each file overrides only 4 color tokens: `dark`, `light`, `accent`, `border`. All other tokens inherit.

- [ ] **Step 1: Write all 24 style variation files**

**`ice-dream/styles/chocolate.json`** (Free)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Chocolate",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#180e09" },
        { "slug": "light",  "name": "Light",  "color": "#faf5ef" },
        { "slug": "accent", "name": "Accent", "color": "#7c4a2c" },
        { "slug": "border", "name": "Border", "color": "#e0cfc0" }
      ]
    }
  }
}
```

**`ice-dream/styles/strawberry.json`** (Free)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Strawberry",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#1a0d12" },
        { "slug": "light",  "name": "Light",  "color": "#fef2f4" },
        { "slug": "accent", "name": "Accent", "color": "#c93a52" },
        { "slug": "border", "name": "Border", "color": "#f5d5db" }
      ]
    }
  }
}
```

**`ice-dream/styles/cookies-and-cream.json`** (Pro)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Cookies and Cream",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#111111" },
        { "slug": "light",  "name": "Light",  "color": "#f8f8f6" },
        { "slug": "accent", "name": "Accent", "color": "#222222" },
        { "slug": "border", "name": "Border", "color": "#dcdcd8" }
      ]
    }
  }
}
```

**`ice-dream/styles/mint-chip.json`** (Pro)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Mint Chip",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0a120e" },
        { "slug": "light",  "name": "Light",  "color": "#f0f9f4" },
        { "slug": "accent", "name": "Accent", "color": "#2d7a52" },
        { "slug": "border", "name": "Border", "color": "#c4e0d0" }
      ]
    }
  }
}
```

**`ice-dream/styles/cookie-dough.json`** (Pro)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Cookie Dough",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#100d07" },
        { "slug": "light",  "name": "Light",  "color": "#fdf8ee" },
        { "slug": "accent", "name": "Accent", "color": "#b87820" },
        { "slug": "border", "name": "Border", "color": "#e8d8b4" }
      ]
    }
  }
}
```

**`ice-dream/styles/rocky-road.json`** (Pro)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Rocky Road",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0e0a08" },
        { "slug": "light",  "name": "Light",  "color": "#f8f4f0" },
        { "slug": "accent", "name": "Accent", "color": "#4a2e1e" },
        { "slug": "border", "name": "Border", "color": "#ddd0c4" }
      ]
    }
  }
}
```

**`ice-dream/styles/butter-pecan.json`** (Pro)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Butter Pecan",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#110e06" },
        { "slug": "light",  "name": "Light",  "color": "#fef9e8" },
        { "slug": "accent", "name": "Accent", "color": "#c07820" },
        { "slug": "border", "name": "Border", "color": "#e8d890" }
      ]
    }
  }
}
```

**`ice-dream/styles/mango.json`** (Pro)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Mango",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0f0a04" },
        { "slug": "light",  "name": "Light",  "color": "#fffbf0" },
        { "slug": "accent", "name": "Accent", "color": "#e8900a" },
        { "slug": "border", "name": "Border", "color": "#fce4a8" }
      ]
    }
  }
}
```

**`ice-dream/styles/pistachio.json`** (Pro)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Pistachio",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0a0f0b" },
        { "slug": "light",  "name": "Light",  "color": "#f4f8f3" },
        { "slug": "accent", "name": "Accent", "color": "#5a7848" },
        { "slug": "border", "name": "Border", "color": "#c4d8bc" }
      ]
    }
  }
}
```

**`ice-dream/styles/lemon.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Lemon",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0f0f08" },
        { "slug": "light",  "name": "Light",  "color": "#ffffe8" },
        { "slug": "accent", "name": "Accent", "color": "#b8b000" },
        { "slug": "border", "name": "Border", "color": "#ecec80" }
      ]
    }
  }
}
```

**`ice-dream/styles/matcha.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Matcha",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#080f0a" },
        { "slug": "light",  "name": "Light",  "color": "#f3f8f0" },
        { "slug": "accent", "name": "Accent", "color": "#4a7c3f" },
        { "slug": "border", "name": "Border", "color": "#b8d4b0" }
      ]
    }
  }
}
```

**`ice-dream/styles/salted-caramel.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Salted Caramel",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#120c04" },
        { "slug": "light",  "name": "Light",  "color": "#fef8e8" },
        { "slug": "accent", "name": "Accent", "color": "#d4880a" },
        { "slug": "border", "name": "Border", "color": "#f0d880" }
      ]
    }
  }
}
```

**`ice-dream/styles/dulce-de-leche.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Dulce de Leche",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#140e06" },
        { "slug": "light",  "name": "Light",  "color": "#fef6e0" },
        { "slug": "accent", "name": "Accent", "color": "#c87830" },
        { "slug": "border", "name": "Border", "color": "#e8cc98" }
      ]
    }
  }
}
```

**`ice-dream/styles/neapolitan.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Neapolitan",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#160e0e" },
        { "slug": "light",  "name": "Light",  "color": "#fef8f8" },
        { "slug": "accent", "name": "Accent", "color": "#b84060" },
        { "slug": "border", "name": "Border", "color": "#f0d8dc" }
      ]
    }
  }
}
```

**`ice-dream/styles/black-cherry.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Black Cherry",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#120810" },
        { "slug": "light",  "name": "Light",  "color": "#fdf0f5" },
        { "slug": "accent", "name": "Accent", "color": "#8c1a3a" },
        { "slug": "border", "name": "Border", "color": "#e0c0cc" }
      ]
    }
  }
}
```

**`ice-dream/styles/birthday-cake.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Birthday Cake",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0f0a14" },
        { "slug": "light",  "name": "Light",  "color": "#faf0ff" },
        { "slug": "accent", "name": "Accent", "color": "#9060c8" },
        { "slug": "border", "name": "Border", "color": "#e0c8f0" }
      ]
    }
  }
}
```

**`ice-dream/styles/coffee.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Coffee",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#100c08" },
        { "slug": "light",  "name": "Light",  "color": "#faf6f0" },
        { "slug": "accent", "name": "Accent", "color": "#6b4020" },
        { "slug": "border", "name": "Border", "color": "#d8c8b4" }
      ]
    }
  }
}
```

**`ice-dream/styles/peach.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Peach",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#140e08" },
        { "slug": "light",  "name": "Light",  "color": "#fff8f0" },
        { "slug": "accent", "name": "Accent", "color": "#e07040" },
        { "slug": "border", "name": "Border", "color": "#f8d8c0" }
      ]
    }
  }
}
```

**`ice-dream/styles/coconut.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Coconut",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0c100e" },
        { "slug": "light",  "name": "Light",  "color": "#f8fcf8" },
        { "slug": "accent", "name": "Accent", "color": "#4a6858" },
        { "slug": "border", "name": "Border", "color": "#d4e4d0" }
      ]
    }
  }
}
```

**`ice-dream/styles/blueberry.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Blueberry",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#08080f" },
        { "slug": "light",  "name": "Light",  "color": "#f4f0ff" },
        { "slug": "accent", "name": "Accent", "color": "#4840a0" },
        { "slug": "border", "name": "Border", "color": "#c8c0e8" }
      ]
    }
  }
}
```

**`ice-dream/styles/lavender.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Lavender",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0d0b12" },
        { "slug": "light",  "name": "Light",  "color": "#f8f4ff" },
        { "slug": "accent", "name": "Accent", "color": "#7860a8" },
        { "slug": "border", "name": "Border", "color": "#dcd4f0" }
      ]
    }
  }
}
```

**`ice-dream/styles/peanut-butter.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Peanut Butter",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#110d07" },
        { "slug": "light",  "name": "Light",  "color": "#fdf8ec" },
        { "slug": "accent", "name": "Accent", "color": "#a87030" },
        { "slug": "border", "name": "Border", "color": "#e8d4a8" }
      ]
    }
  }
}
```

**`ice-dream/styles/rum-raisin.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Rum Raisin",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#110a0c" },
        { "slug": "light",  "name": "Light",  "color": "#faf4f2" },
        { "slug": "accent", "name": "Accent", "color": "#7a3048" },
        { "slug": "border", "name": "Border", "color": "#e0c8cc" }
      ]
    }
  }
}
```

**`ice-dream/styles/banana.json`** (Agency)
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 2,
  "title": "Banana",
  "settings": {
    "color": {
      "palette": [
        { "slug": "dark",   "name": "Dark",   "color": "#0f0d06" },
        { "slug": "light",  "name": "Light",  "color": "#fffef2" },
        { "slug": "accent", "name": "Accent", "color": "#c89e00" },
        { "slug": "border", "name": "Border", "color": "#f0e4a0" }
      ]
    }
  }
}
```

- [ ] **Step 2: Validate all 24 files parse as JSON**

```bash
python3 -c "
import json, os, sys
d = 'ice-dream/styles'
files = os.listdir(d)
errors = []
for f in files:
    try:
        json.load(open(os.path.join(d, f)))
    except Exception as e:
        errors.append(f'{f}: {e}')
print(f'{len(files)} files checked')
if errors:
    print('ERRORS:', errors); sys.exit(1)
else:
    print('all valid')
"
```

Expected: `24 files checked` / `all valid`

- [ ] **Step 3: Commit**

```bash
git add ice-dream/styles/
git commit -m "feat(ice-dream): add 24 flavor style variations — Free/Pro/Agency tiers"
```
