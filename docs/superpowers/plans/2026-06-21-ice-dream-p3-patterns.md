# Ice Dream — Phase 3: Patterns

> **Part of:** [Ice Dream Block Theme Plan](2026-06-21-ice-dream-block-theme.md)
> **Prerequisite:** Phase 1 and Phase 2 complete
> **Produces:** 9 pattern PHP files in `ice-dream/patterns/`

**Key constraints:**
- All patterns auto-registered from `patterns/*.php` (WP 6.0+ behavior) — no manual `register_block_pattern()` calls needed
- Each file requires the PHP docblock header with `Title:`, `Slug:`, `Categories:` fields
- Slug format: `ice-dream/<name>` — matches pattern reference in templates
- Services: **numbered rows** (matching v2 design HTML), not card grid — deviates from spec text but matches design export
- Images: `picsum.photos` seed URLs — placeholder only, users replace via Media Library

---

### Task 5: Hero + Client Strip Patterns

**Files:**
- Create: `ice-dream/patterns/hero.php`
- Create: `ice-dream/patterns/client-strip.php`

- [ ] **Step 1: Write `ice-dream/patterns/hero.php`**

```php
<?php
/**
 * Title: Hero — Full Viewport
 * Slug: ice-dream/hero
 * Categories: ice-dream
 */
?>
<!-- wp:cover {"url":"https://picsum.photos/seed/northgate-hero-city/1920/1080","customGradient":"linear-gradient(to top, rgba(10,13,18,0.97) 0%, rgba(10,13,18,0.72) 42%, rgba(10,13,18,0.35) 100%)","dimRatio":100,"isUserOverlayColor":true,"minHeight":100,"minHeightUnit":"vh","isDark":true,"align":"full","className":"hero-cover"} -->
<div class="wp-block-cover alignfull hero-cover" style="min-height:100vh">
  <span aria-hidden="true" class="wp-block-cover__background has-background-gradient" style="background:linear-gradient(to top, rgba(10,13,18,0.97) 0%, rgba(10,13,18,0.72) 42%, rgba(10,13,18,0.35) 100%);opacity:1"></span>
  <img class="wp-block-cover__image-background" alt="" src="https://picsum.photos/seed/northgate-hero-city/1920/1080" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-blocks">

    <!-- wp:group {"style":{"spacing":{"padding":{"top":"120px","right":"40px","bottom":"108px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">

      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.72rem","fontWeight":"700","letterSpacing":"0.16em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.45)"},"spacing":{"margin":{"bottom":"32px"}}}} -->
      <p style="color:rgba(255,255,255,0.45);margin-bottom:32px">Web Design <span style="color:rgba(255,255,255,0.3);margin:0 10px">/</span> Development <span style="color:rgba(255,255,255,0.3);margin:0 10px">/</span> Brand Strategy <span style="color:rgba(255,255,255,0.3);margin:0 10px">/</span> Growth</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(5.5rem, 11vw, 12rem)","fontWeight":"800","letterSpacing":"-0.058em","lineHeight":"0.93"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"40px"}}}} -->
      <h1 style="font-size:clamp(5.5rem, 11vw, 12rem);font-weight:800;letter-spacing:-0.058em;line-height:0.93;color:#fff;margin-bottom:40px">Digital that moves<br><em style="font-style:normal;color:rgba(255,255,255,0.72)">the needle.</em></h1>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.1rem","lineHeight":"1.75"},"color":{"text":"rgba(255,255,255,0.65)"},"spacing":{"margin":{"bottom":"48px"}}}} -->
      <p style="font-size:1.1rem;line-height:1.75;color:rgba(255,255,255,0.65);max-width:460px;margin-bottom:48px">We build websites and digital experiences for companies ready to grow — brand-driven, conversion-tested, built to last.</p>
      <!-- /wp:paragraph -->

      <!-- wp:buttons {"style":{"spacing":{"margin":{"bottom":"80px"},"blockGap":"14px"}}} -->
      <div class="wp-block-buttons" style="margin-bottom:80px">
        <!-- wp:button {"backgroundColor":"white","textColor":"body-foreground","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px"},"spacing":{"padding":{"top":"13px","right":"30px","bottom":"13px","left":"30px"}}}} -->
        <div class="wp-block-button"><a class="wp-block-button__link has-body-foreground-color has-white-background-color has-text-color has-background wp-element-button" style="border-radius:6px;padding:13px 30px">View our work</a></div>
        <!-- /wp:button -->
        <!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px","width":"1.5px"},"color":{"text":"rgba(255,255,255,0.8)"},"spacing":{"padding":{"top":"13px","right":"30px","bottom":"13px","left":"30px"}}}} -->
        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" style="border-radius:6px;border-width:1.5px;border-color:rgba(255,255,255,0.28);color:rgba(255,255,255,0.8);padding:13px 30px">Talk to us →</a></div>
        <!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->

      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.65rem","fontWeight":"700","letterSpacing":"0.22em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.28)"}}} -->
      <p style="font-size:0.65rem;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:rgba(255,255,255,0.28)">Scroll ↓</p>
      <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->

  </div>
</div>
<!-- /wp:cover -->
```

- [ ] **Step 2: Write `ice-dream/patterns/client-strip.php`**

```php
<?php
/**
 * Title: Client Strip
 * Slug: ice-dream/client-strip
 * Categories: ice-dream
 */
?>
<!-- wp:group {"backgroundColor":"white","className":"client-strip","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"28px","right":"40px","bottom":"28px","left":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-white-background-color has-background client-strip">

  <!-- wp:paragraph {"className":"client-strip-label","style":{"typography":{"fontSize":"0.62rem","fontWeight":"700","letterSpacing":"0.16em","textTransform":"uppercase"},"color":{"text":"#b0aca5"}}} -->
  <p class="client-strip-label" style="font-size:0.62rem;font-weight:700;letter-spacing:0.16em;text-transform:uppercase;color:#b0aca5">Trusted by</p>
  <!-- /wp:paragraph -->

  <!-- wp:columns {"style":{"spacing":{"blockGap":"0"}}} -->
  <div class="wp-block-columns">
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700","letterSpacing":"-0.01em"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Revive Co.</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Verdant</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Clearpath</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Axon AI</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Harbor Labs</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Meridian</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
```

- [ ] **Step 3: Verify files exist**

```bash
ls -la ice-dream/patterns/hero.php ice-dream/patterns/client-strip.php
```

- [ ] **Step 4: Test in WordPress**

1. Site Editor → Patterns → "Ice Dream by NXTWRKS" category → confirm `Hero — Full Viewport` and `Client Strip` appear
2. Insert hero pattern on a page: full-viewport dark cover with gradient, kicker line, h1, lead, buttons
3. Resize to 390px: content readable, no horizontal overflow

- [ ] **Step 5: Commit**

```bash
git add ice-dream/patterns/hero.php ice-dream/patterns/client-strip.php
git commit -m "feat(ice-dream): add hero and client-strip patterns"
```

---

### Task 6: Stats + About Patterns

**Files:**
- Create: `ice-dream/patterns/stats.php`
- Create: `ice-dream/patterns/about.php`

- [ ] **Step 1: Write `ice-dream/patterns/stats.php`**

```php
<?php
/**
 * Title: Stats — Dark Overlay Row
 * Slug: ice-dream/stats
 * Categories: ice-dream
 */
?>
<!-- wp:cover {"url":"https://picsum.photos/seed/northgate-stats-bg/1920/600","customOverlayColor":"#0a0d12","dimRatio":91,"isDark":true,"align":"full"} -->
<div class="wp-block-cover alignfull" style="min-height:300px">
  <span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#0a0d12;opacity:0.91"></span>
  <img class="wp-block-cover__image-background" alt="" src="https://picsum.photos/seed/northgate-stats-bg/1920/600" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-blocks">

    <!-- wp:group {"style":{"spacing":{"padding":{"top":"96px","right":"40px","bottom":"96px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">

      <!-- wp:columns {"style":{"spacing":{"blockGap":"0"}}} -->
      <div class="wp-block-columns">

        <!-- wp:column {"className":"stat-col"} -->
        <div class="wp-block-column stat-col">
          <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(3.5rem, 6.5vw, 6rem)","fontWeight":"800","letterSpacing":"-0.055em","lineHeight":"1"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"10px"}}}} -->
          <h2 style="font-size:clamp(3.5rem, 6.5vw, 6rem);font-weight:800;letter-spacing:-0.055em;line-height:1;color:#fff;margin-bottom:10px">140<em style="font-style:normal;color:rgba(255,255,255,0.5)">+</em></h2>
          <!-- /wp:heading -->
          <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"500"},"color":{"text":"rgba(255,255,255,0.5)"}}} -->
          <p style="font-size:0.9rem;font-weight:500;color:rgba(255,255,255,0.5)">Projects delivered</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"className":"stat-col"} -->
        <div class="wp-block-column stat-col">
          <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(3.5rem, 6.5vw, 6rem)","fontWeight":"800","letterSpacing":"-0.055em","lineHeight":"1"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"10px"}}}} -->
          <h2 style="font-size:clamp(3.5rem, 6.5vw, 6rem);font-weight:800;letter-spacing:-0.055em;line-height:1;color:#fff;margin-bottom:10px">7</h2>
          <!-- /wp:heading -->
          <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"500"},"color":{"text":"rgba(255,255,255,0.5)"}}} -->
          <p style="font-size:0.9rem;font-weight:500;color:rgba(255,255,255,0.5)">Years in business</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"className":"stat-col"} -->
        <div class="wp-block-column stat-col">
          <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(3.5rem, 6.5vw, 6rem)","fontWeight":"800","letterSpacing":"-0.055em","lineHeight":"1"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"10px"}}}} -->
          <h2 style="font-size:clamp(3.5rem, 6.5vw, 6rem);font-weight:800;letter-spacing:-0.055em;line-height:1;color:#fff;margin-bottom:10px">4<em style="font-style:normal;color:rgba(255,255,255,0.5)">.8</em></h2>
          <!-- /wp:heading -->
          <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"500"},"color":{"text":"rgba(255,255,255,0.5)"}}} -->
          <p style="font-size:0.9rem;font-weight:500;color:rgba(255,255,255,0.5)">Google rating</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"className":"stat-col stat-col--last"} -->
        <div class="wp-block-column stat-col stat-col--last">
          <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(3.5rem, 6.5vw, 6rem)","fontWeight":"800","letterSpacing":"-0.055em","lineHeight":"1"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"10px"}}}} -->
          <h2 style="font-size:clamp(3.5rem, 6.5vw, 6rem);font-weight:800;letter-spacing:-0.055em;line-height:1;color:#fff;margin-bottom:10px">12</h2>
          <!-- /wp:heading -->
          <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"500"},"color":{"text":"rgba(255,255,255,0.5)"}}} -->
          <p style="font-size:0.9rem;font-weight:500;color:rgba(255,255,255,0.5)">Digital specialists</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

      </div>
      <!-- /wp:columns -->

    </div>
    <!-- /wp:group -->

  </div>
</div>
<!-- /wp:cover -->
```

- [ ] **Step 2: Write `ice-dream/patterns/about.php`**

```php
<?php
/**
 * Title: About — 2-Column Image + Text
 * Slug: ice-dream/about
 * Categories: ice-dream
 */
?>
<!-- wp:group {"backgroundColor":"white","className":"about-section","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-white-background-color has-background about-section">

  <!-- wp:columns {"style":{"spacing":{"blockGap":"0"}},"isStackedOnMobile":true} -->
  <div class="wp-block-columns">

    <!-- wp:column {"style":{"spacing":{"padding":{"top":"96px","right":"80px","bottom":"96px","left":"40px"}}}} -->
    <div class="wp-block-column" style="padding:96px 80px 96px 40px">

      <!-- wp:paragraph {"className":"section-kicker"} -->
      <p class="section-kicker">About Northgate Digital</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":2,"className":"about-pull","style":{"typography":{"fontSize":"clamp(1.7rem, 3.2vw, 3.2rem)","fontWeight":"800","letterSpacing":"-0.04em","lineHeight":"1.12"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"40px"}}}} -->
      <h2 class="about-pull" style="font-size:clamp(1.7rem, 3.2vw, 3.2rem);font-weight:800;letter-spacing:-0.04em;line-height:1.12;color:#1a1a1a;margin-bottom:40px">"We don't design websites. We design the experience of becoming your customer."</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.78"},"color":{"text":"#6b6b6b"},"spacing":{"margin":{"bottom":"20px"}}}} -->
      <p>Founded in Charlotte, NC in 2018, Northgate Digital builds digital presences for brands that mean it. We sit at the edge of design and engineering — equal parts visual thinking and technical execution.</p>
      <!-- /wp:paragraph -->

      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.78"},"color":{"text":"#6b6b6b"}}} -->
      <p>Every engagement starts with the business problem, not the deliverable. One team from discovery to launch.</p>
      <!-- /wp:paragraph -->

      <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"32px"}}}} -->
      <div class="wp-block-buttons" style="margin-top:32px">
        <!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px"}}} -->
        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">Our story →</a></div>
        <!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->

    </div>
    <!-- /wp:column -->

    <!-- wp:column {"className":"about-photo","style":{"dimensions":{"minHeight":"600px"}}} -->
    <div class="wp-block-column about-photo" style="min-height:600px">
      <!-- wp:image {"sizeSlug":"full","style":{"layout":{"selfStretch":"fill","flexSize":null},"dimensions":{"aspectRatio":"4/5"}}} -->
      <figure class="wp-block-image size-full" style="aspect-ratio:4/5"><img src="https://picsum.photos/seed/northgate-office-team/800/900" alt="Northgate Digital team" style="width:100%;height:100%;object-fit:cover"/></figure>
      <!-- /wp:image -->
    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
```

- [ ] **Step 3: Verify files**

```bash
ls -la ice-dream/patterns/stats.php ice-dream/patterns/about.php
```

- [ ] **Step 4: Test in WordPress**

1. Site Editor → Patterns → check `Stats — Dark Overlay Row` and `About — 2-Column Image + Text` appear
2. Stats: 4 columns with large numbers, dark overlay over background image, right-border dividers
3. About: 50/50 split, pull-quote with left accent border, image fills right column

- [ ] **Step 5: Commit**

```bash
git add ice-dream/patterns/stats.php ice-dream/patterns/about.php
git commit -m "feat(ice-dream): add stats and about patterns"
```

---

### Task 7: Services + CTA Patterns

**Files:**
- Create: `ice-dream/patterns/services.php`
- Create: `ice-dream/patterns/cta.php`

- [ ] **Step 1: Write `ice-dream/patterns/services.php`**

> Note: Implements numbered rows from v2 design HTML, not card grid from spec text. Design export is source of truth per DESIGN-HANDOFF.md.

```php
<?php
/**
 * Title: Services — Numbered Rows
 * Slug: ice-dream/services
 * Categories: ice-dream
 */
?>
<!-- wp:group {"backgroundColor":"light","className":"services-section","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"96px","right":"0","bottom":"96px","left":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-light-background-color has-background services-section">

  <!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"margin":{"bottom":"56px"},"padding":{"right":"40px","left":"40px"}}}} -->
  <div class="wp-block-group">
    <!-- wp:group {"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
    <div class="wp-block-group">
      <!-- wp:paragraph {"className":"section-kicker"} --><p class="section-kicker">What we do</p><!-- /wp:paragraph -->
      <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(2.8rem, 5.5vw, 5.5rem)","fontWeight":"800","letterSpacing":"-0.05em","lineHeight":"1.0"},"color":{"text":"#1a1a1a"}}} --><h2 style="font-size:clamp(2.8rem, 5.5vw, 5.5rem);font-weight:800;letter-spacing:-0.05em;line-height:1;color:#1a1a1a">Our services</h2><!-- /wp:heading -->
    </div>
    <!-- /wp:group -->
    <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontWeight":"600"},"color":{"text":"#111111"}}} --><p><a href="#">All services →</a></p><!-- /wp:paragraph -->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"style":{"spacing":{"padding":{"right":"40px","left":"40px"}}},"layout":{"type":"default"}} -->
  <div class="wp-block-group">

    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
    <div class="wp-block-group service-row">
      <!-- wp:paragraph {"className":"service-num"} --><p class="service-num">01</p><!-- /wp:paragraph -->
      <!-- wp:group {"layout":{"type":"default"},"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group">
        <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>Brand Strategy</h3><!-- /wp:heading -->
        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>Architecture, positioning, messaging hierarchy, and visual identity. We define who you are before we design anything.</p><!-- /wp:paragraph -->
      </div><!-- /wp:group -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"},"color":{"text":"#111111"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
    <div class="wp-block-group service-row">
      <!-- wp:paragraph {"className":"service-num"} --><p class="service-num">02</p><!-- /wp:paragraph -->
      <!-- wp:group {"layout":{"type":"default"},"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group">
        <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>Web Design &amp; UX</h3><!-- /wp:heading -->
        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>Interfaces built on real user behavior, not design trends. Prototyped, tested, and iterated before a single line of production code.</p><!-- /wp:paragraph -->
      </div><!-- /wp:group -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"},"color":{"text":"#111111"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
    <div class="wp-block-group service-row">
      <!-- wp:paragraph {"className":"service-num"} --><p class="service-num">03</p><!-- /wp:paragraph -->
      <!-- wp:group {"layout":{"type":"default"},"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group">
        <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>WordPress Development</h3><!-- /wp:heading -->
        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>FSE block themes, WooCommerce builds, headless architecture. Production-grade code with full Site Editor control for your content team.</p><!-- /wp:paragraph -->
      </div><!-- /wp:group -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"},"color":{"text":"#111111"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
    <div class="wp-block-group service-row">
      <!-- wp:paragraph {"className":"service-num"} --><p class="service-num">04</p><!-- /wp:paragraph -->
      <!-- wp:group {"layout":{"type":"default"},"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group">
        <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>Growth &amp; SEO</h3><!-- /wp:heading -->
        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>Technical SEO, content strategy, and conversion rate optimization — the unglamorous work that compounds over time.</p><!-- /wp:paragraph -->
      </div><!-- /wp:group -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"},"color":{"text":"#111111"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"},"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
    <div class="wp-block-group service-row">
      <!-- wp:paragraph {"className":"service-num"} --><p class="service-num">05</p><!-- /wp:paragraph -->
      <!-- wp:group {"layout":{"type":"default"},"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group">
        <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>Ongoing Support</h3><!-- /wp:heading -->
        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>Retainer-based maintenance, performance monitoring, and design iterations. We stay in it after launch.</p><!-- /wp:paragraph -->
      </div><!-- /wp:group -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"},"color":{"text":"#111111"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->
```

- [ ] **Step 2: Write `ice-dream/patterns/cta.php`**

```php
<?php
/**
 * Title: CTA — Full-Width Dark Band
 * Slug: ice-dream/cta
 * Categories: ice-dream
 */
?>
<!-- wp:cover {"url":"https://picsum.photos/seed/northgate-cta-office/1920/800","customOverlayColor":"#0a0b0c","dimRatio":93,"isDark":true,"align":"full","contentPosition":"center center"} -->
<div class="wp-block-cover alignfull" style="min-height:400px">
  <span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#0a0b0c;opacity:0.93"></span>
  <img class="wp-block-cover__image-background" alt="" src="https://picsum.photos/seed/northgate-cta-office/1920/800" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-blocks">

    <!-- wp:group {"style":{"spacing":{"padding":{"top":"120px","right":"40px","bottom":"120px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">

      <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(4rem, 9vw, 9rem)","fontWeight":"800","letterSpacing":"-0.058em","lineHeight":"0.93"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"48px"}}}} -->
      <h2 style="font-size:clamp(4rem, 9vw, 9rem);font-weight:800;letter-spacing:-0.058em;line-height:0.93;color:#fff;margin-bottom:48px">Ready to build<br>something real?</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.72"},"color":{"text":"rgba(255,255,255,0.65)"},"spacing":{"margin":{"bottom":"44px"}}}} -->
      <p style="font-size:1.05rem;line-height:1.72;color:rgba(255,255,255,0.65);max-width:420px;margin-bottom:44px">No long decks. No agency theater. Just a direct conversation about your project and what it actually needs.</p>
      <!-- /wp:paragraph -->

      <!-- wp:buttons {"style":{"spacing":{"blockGap":"14px"}}} -->
      <div class="wp-block-buttons">
        <!-- wp:button {"backgroundColor":"white","textColor":"body-foreground","style":{"typography":{"fontWeight":"700","fontSize":"0.95rem"},"border":{"radius":"6px"},"spacing":{"padding":{"top":"13px","right":"30px","bottom":"13px","left":"30px"}}}} -->
        <div class="wp-block-button"><a class="wp-block-button__link has-body-foreground-color has-white-background-color has-text-color has-background wp-element-button" href="mailto:hello@northgate.digital">hello@northgate.digital</a></div>
        <!-- /wp:button -->
        <!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px","width":"1.5px"},"color":{"text":"rgba(255,255,255,0.8)"},"spacing":{"padding":{"top":"13px","right":"30px","bottom":"13px","left":"30px"}}}} -->
        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+17045550142" style="border-color:rgba(255,255,255,0.35);color:rgba(255,255,255,0.8)">+1 704 555 0142</a></div>
        <!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->

    </div>
    <!-- /wp:group -->

  </div>
</div>
<!-- /wp:cover -->
```

- [ ] **Step 3: Commit**

```bash
git add ice-dream/patterns/services.php ice-dream/patterns/cta.php
git commit -m "feat(ice-dream): add services (numbered rows) and cta patterns"
```

---

### Task 8: Featured Posts + Gallery + Sponsors Patterns

**Files:**
- Create: `ice-dream/patterns/featured-posts.php`
- Create: `ice-dream/patterns/gallery.php`
- Create: `ice-dream/patterns/sponsors.php`

- [ ] **Step 1: Write `ice-dream/patterns/featured-posts.php`**

```php
<?php
/**
 * Title: Featured Posts — Query Loop
 * Slug: ice-dream/featured-posts
 * Categories: ice-dream
 */
?>
<!-- wp:group {"backgroundColor":"white","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"96px","right":"40px","bottom":"96px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-white-background-color has-background">

  <!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"margin":{"bottom":"48px"}}}} -->
  <div class="wp-block-group">
    <!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} --><div class="wp-block-group">
      <!-- wp:paragraph {"className":"section-kicker"} --><p class="section-kicker">Selected projects</p><!-- /wp:paragraph -->
      <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(2.8rem, 5.5vw, 5.5rem)","fontWeight":"800","letterSpacing":"-0.05em","lineHeight":"1.0"},"color":{"text":"#1a1a1a"}}} --><h2>Recent work</h2><!-- /wp:heading -->
    </div><!-- /wp:group -->
    <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontWeight":"600"},"color":{"text":"#111111"}}} --><p><a href="#">View all →</a></p><!-- /wp:paragraph -->
  </div>
  <!-- /wp:group -->

  <!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"layout":{"type":"default"}} -->
  <div class="wp-block-query">
    <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
      <!-- wp:group {"style":{"border":{"radius":"6px","width":"1px","color":"var(--wp--preset--color--border)"},"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
      <div class="wp-block-group" style="border:1px solid var(--wp--preset--color--border);border-radius:6px;overflow:hidden">
        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"0"}}} /-->
        <!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","right":"24px","bottom":"24px","left":"24px"}}}} --><div class="wp-block-group">
          <!-- wp:post-terms {"term":"category","style":{"typography":{"fontSize":"0.68rem","fontWeight":"700","letterSpacing":"0.14em","textTransform":"uppercase"},"color":{"text":"var(--wp--preset--color--accent)"},"spacing":{"margin":{"bottom":"8px"}}}} /-->
          <!-- wp:post-title {"isLink":true,"level":5,"style":{"typography":{"fontWeight":"700","fontSize":"1.05rem","letterSpacing":"-0.015em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} /-->
          <!-- wp:post-excerpt {"moreText":"","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.65"},"color":{"text":"#6b6b6b"},"spacing":{"margin":{"bottom":"20px"}}}} /-->
          <!-- wp:read-more {"content":"Read more →","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"},"color":{"text":"var(--wp--preset--color--accent)"}}} /-->
        </div><!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    <!-- /wp:post-template -->
    <!-- wp:query-no-results -->
      <!-- wp:paragraph {"style":{"color":{"text":"#6b6b6b"}}} --><p>No posts found.</p><!-- /wp:paragraph -->
    <!-- /wp:query-no-results -->
  </div>
  <!-- /wp:query -->

</div>
<!-- /wp:group -->
```

- [ ] **Step 2: Write `ice-dream/patterns/gallery.php`**

```php
<?php
/**
 * Title: Work Gallery — 2×2 Grid
 * Slug: ice-dream/gallery
 * Categories: ice-dream
 */
?>
<!-- wp:group {"backgroundColor":"white","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-white-background-color has-background">
  <!-- wp:gallery {"columns":2,"imageCrop":true,"linkTo":"none","style":{"spacing":{"blockGap":{"top":"16px","left":"16px"}}}} -->
  <figure class="wp-block-gallery has-nested-images columns-2 is-cropped">
    <!-- wp:image {"sizeSlug":"large","aspectRatio":"16/10","scale":"cover","style":{"border":{"radius":"6px"}}} -->
    <figure class="wp-block-image size-large" style="border-radius:6px"><img src="https://picsum.photos/seed/revive-bakehouse/800/500" alt="Revive Bakehouse" style="aspect-ratio:16/10;object-fit:cover"/></figure>
    <!-- /wp:image -->
    <!-- wp:image {"sizeSlug":"large","aspectRatio":"16/10","scale":"cover","style":{"border":{"radius":"6px"}}} -->
    <figure class="wp-block-image size-large" style="border-radius:6px"><img src="https://picsum.photos/seed/verdant-apparel/800/500" alt="Verdant Apparel" style="aspect-ratio:16/10;object-fit:cover"/></figure>
    <!-- /wp:image -->
    <!-- wp:image {"sizeSlug":"large","aspectRatio":"16/10","scale":"cover","style":{"border":{"radius":"6px"}}} -->
    <figure class="wp-block-image size-large" style="border-radius:6px"><img src="https://picsum.photos/seed/clearpath-logistics/800/500" alt="Clearpath Logistics" style="aspect-ratio:16/10;object-fit:cover"/></figure>
    <!-- /wp:image -->
    <!-- wp:image {"sizeSlug":"large","aspectRatio":"16/10","scale":"cover","style":{"border":{"radius":"6px"}}} -->
    <figure class="wp-block-image size-large" style="border-radius:6px"><img src="https://picsum.photos/seed/axon-intelligence/800/500" alt="Axon Intelligence" style="aspect-ratio:16/10;object-fit:cover"/></figure>
    <!-- /wp:image -->
  </figure>
  <!-- /wp:gallery -->
</div>
<!-- /wp:group -->
```

- [ ] **Step 3: Write `ice-dream/patterns/sponsors.php`**

```php
<?php
/**
 * Title: Sponsors — Pill Row
 * Slug: ice-dream/sponsors
 * Categories: ice-dream
 */
?>
<!-- wp:group {"backgroundColor":"light","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"},"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"28px","right":"40px","bottom":"28px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-light-background-color has-background">

  <!-- wp:paragraph {"className":"section-kicker","style":{"spacing":{"margin":{"bottom":"20px"}}}} -->
  <p class="section-kicker">Partners &amp; sponsors</p>
  <!-- /wp:paragraph -->

  <!-- wp:columns {"style":{"spacing":{"blockGap":"16px"}}} -->
  <div class="wp-block-columns">
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">OZIUM</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Two</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Three</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Four</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Five</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
    <!-- wp:column -->
    <div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Six</p><!-- /wp:paragraph --></div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
```

- [ ] **Step 4: Verify all 9 patterns exist**

```bash
ls ice-dream/patterns/
```

Expected: `about.php  client-strip.php  cta.php  featured-posts.php  gallery.php  hero.php  services.php  sponsors.php  stats.php`

- [ ] **Step 5: Test in WordPress**

1. Site Editor → Patterns → "Ice Dream by NXTWRKS": 9 patterns listed
2. `featured-posts`: Query Loop renders 3 post cards in 3-col grid
3. `gallery`: 2×2 grid with 16:10 aspect ratio images, hover scale effect
4. `sponsors`: 6-pill row on desktop, stacks to 2-col on mobile (Bootstrap grid)

- [ ] **Step 6: Commit**

```bash
git add ice-dream/patterns/featured-posts.php ice-dream/patterns/gallery.php ice-dream/patterns/sponsors.php
git commit -m "feat(ice-dream): add featured-posts, gallery, and sponsors patterns — all 9 patterns complete"
```
