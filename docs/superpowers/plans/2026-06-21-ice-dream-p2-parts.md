# Ice Dream — Phase 2: Template Parts

> **Part of:** [Ice Dream Block Theme Plan](2026-06-21-ice-dream-block-theme.md)
> **Prerequisite:** Phase 1 complete (`style.css`, `functions.php`, `theme.json` exist)
> **Produces:** `parts/header.html`, `parts/footer.html`

**Key constraints:**
- Header uses `position: fixed` via CSS (`.wp-block-template-part.site-header`) — not a block attribute
- Footer attribution line is Free-tier only — Pro/Agency white-label by removing the last `wp:paragraph`
- Navigation blocks render as placeholder in block markup; actual menus assigned in WP Admin → Appearance → Menus (or Site Editor)

---

### Task 4a: Header Template Part

**Files:**
- Create: `ice-dream/parts/header.html`

The header is a sticky frosted-glass nav. CSS in `style.css` handles `position:fixed`, `backdrop-filter`, and height. The block markup builds the flex layout: site title left, navigation right, CTA button far right.

- [ ] **Step 1: Write `ice-dream/parts/header.html`**

```html
<!-- wp:group {"className":"site-nav","tagName":"nav","metadata":{"name":"Site Header"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<nav class="wp-block-group site-nav">

  <!-- wp:site-title {"level":0,"isLink":true,"style":{"typography":{"fontWeight":"800","letterSpacing":"-0.025em","textDecoration":"none"},"color":{"text":"#ffffff"}}} /-->

  <!-- wp:navigation {"overlayMenu":"mobile","openSubmenusOnClick":false,"showSubmenuIcon":false,"layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"},"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"color":{"text":"rgba(255,255,255,0.6)"},"spacing":{"blockGap":"2px"}}} /-->

  <!-- wp:buttons {"style":{"spacing":{"margin":{"left":"16px"}}}} -->
  <div class="wp-block-buttons">
    <!-- wp:button {"backgroundColor":"white","textColor":"body-foreground","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"},"border":{"radius":"6px"},"spacing":{"padding":{"top":"9px","right":"20px","bottom":"9px","left":"20px"}}}} -->
    <div class="wp-block-button"><a class="wp-block-button__link has-body-foreground-color has-white-background-color has-text-color has-background wp-element-button" href="#">Start a project</a></div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->

</nav>
<!-- /wp:group -->
```

- [ ] **Step 2: Verify file exists and is valid markup**

```bash
wc -l ice-dream/parts/header.html
grep -c "wp:group\|wp:site-title\|wp:navigation\|wp:buttons" ice-dream/parts/header.html
```

Expected: line count > 0, grep count = 4

- [ ] **Step 3: Commit**

```bash
git add ice-dream/parts/header.html
git commit -m "feat(ice-dream): add header template part — frosted-glass nav"
```

---

### Task 4b: Footer Template Part

**Files:**
- Create: `ice-dream/parts/footer.html`

4-column grid (35% / 20% / 20% / 25%). Dark background. Bottom row has copyright left + attribution right. Navigation blocks in cols 2 and 3 are placeholder — assigned in Site Editor.

- [ ] **Step 1: Write `ice-dream/parts/footer.html`**

```html
<!-- wp:group {"backgroundColor":"dark","textColor":"white","tagName":"footer","metadata":{"name":"Site Footer"},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<footer class="wp-block-group has-dark-background-color has-white-color has-text-color has-background">

  <!-- wp:columns {"style":{"spacing":{"padding":{"top":"72px","right":"40px","bottom":"0","left":"40px"},"blockGap":{"top":"0","left":"48px"}}}} -->
  <div class="wp-block-columns">

    <!-- wp:column {"width":"35%"} -->
    <div class="wp-block-column" style="flex-basis:35%">
      <!-- wp:site-title {"level":0,"isLink":true,"style":{"typography":{"fontWeight":"800","letterSpacing":"-0.025em","fontSize":"1.05rem"},"color":{"text":"#e6edf3"},"spacing":{"margin":{"bottom":"12px"}}}} /-->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.68"},"color":{"text":"#8b949e"},"layout":{"selfStretch":"fixed","flexSize":"240px"}}} -->
      <p>Digital strategy and creative execution for ambitious teams in Charlotte and beyond.</p>
      <!-- /wp:paragraph -->
      <!-- wp:social-links {"iconColor":"muted","iconColorValue":"#6b6b6b","style":{"spacing":{"margin":{"top":"22px"},"blockGap":{"top":"0","left":"20px"}}}} -->
      <ul class="wp-block-social-links has-icon-color">
        <!-- wp:social-link {"url":"#","service":"linkedin"} /-->
        <!-- wp:social-link {"url":"#","service":"twitter"} /-->
        <!-- wp:social-link {"url":"#","service":"instagram"} /-->
      </ul>
      <!-- /wp:social-links -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"20%"} -->
    <div class="wp-block-column" style="flex-basis:20%">
      <!-- wp:heading {"level":6,"className":"col-head","style":{"typography":{"fontSize":"0.62rem","fontWeight":"700","letterSpacing":"0.16em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.28)"},"spacing":{"margin":{"bottom":"18px"}}}} -->
      <h6 class="wp-block-heading col-head">Services</h6>
      <!-- /wp:heading -->
      <!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"},"style":{"typography":{"fontSize":"0.875rem"},"color":{"text":"#8b949e"},"spacing":{"blockGap":"9px"}}} /-->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"20%"} -->
    <div class="wp-block-column" style="flex-basis:20%">
      <!-- wp:heading {"level":6,"className":"col-head","style":{"typography":{"fontSize":"0.62rem","fontWeight":"700","letterSpacing":"0.16em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.28)"},"spacing":{"margin":{"bottom":"18px"}}}} -->
      <h6 class="wp-block-heading col-head">Company</h6>
      <!-- /wp:heading -->
      <!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"},"style":{"typography":{"fontSize":"0.875rem"},"color":{"text":"#8b949e"},"spacing":{"blockGap":"9px"}}} /-->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"25%"} -->
    <div class="wp-block-column" style="flex-basis:25%">
      <!-- wp:heading {"level":6,"className":"col-head","style":{"typography":{"fontSize":"0.62rem","fontWeight":"700","letterSpacing":"0.16em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.28)"},"spacing":{"margin":{"bottom":"18px"}}}} -->
      <h6 class="wp-block-heading col-head">Contact</h6>
      <!-- /wp:heading -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.9"},"color":{"text":"#8b949e"}}} -->
      <p><a href="mailto:hello@northgate.digital">hello@northgate.digital</a><br><a href="tel:+17045550142">+1 704 555 0142</a><br>Charlotte, NC 28202</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->

  <!-- wp:separator {"backgroundColor":"white","style":{"color":{"background":"rgba(255,255,255,0.06)"},"spacing":{"margin":{"top":"44px","bottom":"26px"}}}} -->
  <hr class="wp-block-separator has-text-color has-white-color has-alpha-channel-opacity has-white-background-color has-background"/>
  <!-- /wp:separator -->

  <!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"style":{"spacing":{"padding":{"right":"40px","bottom":"44px","left":"40px"}}}} -->
  <div class="wp-block-group">
    <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.78rem"},"color":{"text":"#8b949e"}}} -->
    <p>© 2025 Northgate Digital. All rights reserved.</p>
    <!-- /wp:paragraph -->
    <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.78rem"},"color":{"text":"#8b949e"}}} -->
    <p>Theme: <a href="https://nxtwrks.com/">Ice Dream by NXTWRKS</a> — Powered by <a href="https://nxtwrks.com/">NXTWRKS</a></p>
    <!-- /wp:paragraph -->
  </div>
  <!-- /wp:group -->

</footer>
<!-- /wp:group -->
```

- [ ] **Step 2: Verify file**

```bash
wc -l ice-dream/parts/footer.html
grep "wp:columns\|wp:column\|wp:navigation\|wp:separator" ice-dream/parts/footer.html | wc -l
```

Expected: line count > 0, block count ≥ 8

- [ ] **Step 3: Test in WordPress**

1. Copy `ice-dream/` to `wp-content/themes/ice-dream/`
2. WP Admin → Appearance → Themes → Activate "Ice Dream by NXTWRKS"
3. Site Editor → Template Parts → confirm `header` and `footer` appear
4. Front end: nav bar visible, frosted glass effect on scroll, footer renders at bottom
5. Resize to 390px width: hamburger icon appears (Bootstrap collapse via `wp:navigation overlayMenu:mobile`)

- [ ] **Step 4: Commit**

```bash
git add ice-dream/parts/footer.html
git commit -m "feat(ice-dream): add footer template part — 4-col dark footer with attribution"
```
