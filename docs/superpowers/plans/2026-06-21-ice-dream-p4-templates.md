# Ice Dream — Phase 4: Templates

> **Part of:** [Ice Dream Block Theme Plan](2026-06-21-ice-dream-block-theme.md)
> **Prerequisite:** Phases 1–3 complete (all patterns and parts exist)
> **Produces:** 7 template HTML files in `ice-dream/templates/`

**Key constraints:**
- Templates use inline block markup (not `wp:pattern` references) for WP 6.2 compatibility
- `wp:template-part` references header/footer by slug: `{"slug":"header","theme":"ice-dream"}` and `{"slug":"footer","theme":"ice-dream"}`
- `404.html` is special: no footer part, inline nav, full-screen cover layout
- Sidebar templates use `wp:widget-area` for the sidebar column (requires sidebar registration in `functions.php` — add in this phase)

---

### Task 9: `front-page.html`

**Files:**
- Create: `ice-dream/templates/front-page.html`

The front page assembles: header → hero → client-strip → stats → about → services → featured-posts → gallery → sponsors → cta → footer. Block markup is inlined from the patterns.

- [ ] **Step 1: Write `ice-dream/templates/front-page.html`**

```html
<!-- wp:template-part {"slug":"header","theme":"ice-dream","tagName":"header","className":"site-header"} /-->

<!-- wp:cover {"url":"https://picsum.photos/seed/northgate-hero-city/1920/1080","customGradient":"linear-gradient(to top, rgba(10,13,18,0.97) 0%, rgba(10,13,18,0.72) 42%, rgba(10,13,18,0.35) 100%)","dimRatio":100,"isUserOverlayColor":true,"minHeight":100,"minHeightUnit":"vh","isDark":true,"align":"full","className":"hero-cover"} -->
<div class="wp-block-cover alignfull hero-cover" style="min-height:100vh">
  <span aria-hidden="true" class="wp-block-cover__background has-background-gradient" style="background:linear-gradient(to top, rgba(10,13,18,0.97) 0%, rgba(10,13,18,0.72) 42%, rgba(10,13,18,0.35) 100%);opacity:1"></span>
  <img class="wp-block-cover__image-background" alt="" src="https://picsum.photos/seed/northgate-hero-city/1920/1080" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-blocks">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"120px","right":"40px","bottom":"108px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.72rem","fontWeight":"700","letterSpacing":"0.16em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.45)"},"spacing":{"margin":{"bottom":"32px"}}}} --><p style="margin-bottom:32px">Web Design <span style="color:rgba(255,255,255,0.3);margin:0 10px">/</span> Development <span style="color:rgba(255,255,255,0.3);margin:0 10px">/</span> Brand Strategy <span style="color:rgba(255,255,255,0.3);margin:0 10px">/</span> Growth</p><!-- /wp:paragraph -->
      <!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(5.5rem, 11vw, 12rem)","fontWeight":"800","letterSpacing":"-0.058em","lineHeight":"0.93"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"40px"}}}} --><h1 style="font-size:clamp(5.5rem, 11vw, 12rem);font-weight:800;letter-spacing:-0.058em;line-height:0.93;color:#fff;margin-bottom:40px">Digital that moves<br><em style="font-style:normal;color:rgba(255,255,255,0.72)">the needle.</em></h1><!-- /wp:heading -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.1rem","lineHeight":"1.75"},"color":{"text":"rgba(255,255,255,0.65)"},"spacing":{"margin":{"bottom":"48px"}}}} --><p style="font-size:1.1rem;max-width:460px;margin-bottom:48px;color:rgba(255,255,255,0.65)">We build websites and digital experiences for companies ready to grow — brand-driven, conversion-tested, built to last.</p><!-- /wp:paragraph -->
      <!-- wp:buttons {"style":{"spacing":{"margin":{"bottom":"80px"},"blockGap":"14px"}}} -->
      <div class="wp-block-buttons">
        <!-- wp:button {"backgroundColor":"white","textColor":"body-foreground","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px"},"spacing":{"padding":{"top":"13px","right":"30px","bottom":"13px","left":"30px"}}}} --><div class="wp-block-button"><a class="wp-block-button__link has-body-foreground-color has-white-background-color has-text-color has-background wp-element-button">View our work</a></div><!-- /wp:button -->
        <!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px","width":"1.5px"},"color":{"text":"rgba(255,255,255,0.8)"},"spacing":{"padding":{"top":"13px","right":"30px","bottom":"13px","left":"30px"}}}} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" style="border-color:rgba(255,255,255,0.28)">Talk to us →</a></div><!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.65rem","fontWeight":"700","letterSpacing":"0.22em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.28)"}}} --><p style="font-size:0.65rem;color:rgba(255,255,255,0.28)">Scroll ↓</p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->

<!-- wp:group {"backgroundColor":"white","className":"client-strip","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"28px","right":"40px","bottom":"28px","left":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-white-background-color has-background client-strip">
  <!-- wp:paragraph {"className":"client-strip-label","style":{"typography":{"fontSize":"0.62rem","fontWeight":"700","letterSpacing":"0.16em","textTransform":"uppercase"},"color":{"text":"#b0aca5"}}} --><p class="client-strip-label">Trusted by</p><!-- /wp:paragraph -->
  <!-- wp:columns {"style":{"spacing":{"blockGap":"0"}}} --><div class="wp-block-columns">
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Revive Co.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Verdant</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Clearpath</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Axon AI</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Harbor Labs</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"client-logo","style":{"typography":{"fontSize":"0.875rem","fontWeight":"700"},"color":{"text":"#c8c4bc"}}} --><p class="client-logo">Meridian</p><!-- /wp:paragraph --></div><!-- /wp:column -->
  </div><!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:cover {"url":"https://picsum.photos/seed/northgate-stats-bg/1920/600","customOverlayColor":"#0a0d12","dimRatio":91,"isDark":true,"align":"full"} -->
<div class="wp-block-cover alignfull">
  <span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#0a0d12;opacity:0.91"></span>
  <img class="wp-block-cover__image-background" alt="" src="https://picsum.photos/seed/northgate-stats-bg/1920/600" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-blocks">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"96px","right":"40px","bottom":"96px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} --><div class="wp-block-group">
      <!-- wp:columns {"style":{"spacing":{"blockGap":"0"}}} --><div class="wp-block-columns">
        <!-- wp:column {"className":"stat-col"} --><div class="wp-block-column stat-col"><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(3.5rem, 6.5vw, 6rem)","fontWeight":"800","letterSpacing":"-0.055em","lineHeight":"1"},"color":{"text":"#ffffff"}}} --><h2>140<em style="font-style:normal;color:rgba(255,255,255,0.5)">+</em></h2><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"500"},"color":{"text":"rgba(255,255,255,0.5)"}}} --><p>Projects delivered</p><!-- /wp:paragraph --></div><!-- /wp:column -->
        <!-- wp:column {"className":"stat-col"} --><div class="wp-block-column stat-col"><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(3.5rem, 6.5vw, 6rem)","fontWeight":"800","letterSpacing":"-0.055em","lineHeight":"1"},"color":{"text":"#ffffff"}}} --><h2>7</h2><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"500"},"color":{"text":"rgba(255,255,255,0.5)"}}} --><p>Years in business</p><!-- /wp:paragraph --></div><!-- /wp:column -->
        <!-- wp:column {"className":"stat-col"} --><div class="wp-block-column stat-col"><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(3.5rem, 6.5vw, 6rem)","fontWeight":"800","letterSpacing":"-0.055em","lineHeight":"1"},"color":{"text":"#ffffff"}}} --><h2>4<em style="font-style:normal;color:rgba(255,255,255,0.5)">.8</em></h2><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"500"},"color":{"text":"rgba(255,255,255,0.5)"}}} --><p>Google rating</p><!-- /wp:paragraph --></div><!-- /wp:column -->
        <!-- wp:column {"className":"stat-col stat-col--last"} --><div class="wp-block-column stat-col stat-col--last"><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(3.5rem, 6.5vw, 6rem)","fontWeight":"800","letterSpacing":"-0.055em","lineHeight":"1"},"color":{"text":"#ffffff"}}} --><h2>12</h2><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"500"},"color":{"text":"rgba(255,255,255,0.5)"}}} --><p>Digital specialists</p><!-- /wp:paragraph --></div><!-- /wp:column -->
      </div><!-- /wp:columns -->
    </div><!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->

<!-- wp:group {"backgroundColor":"white","className":"about-section","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-white-background-color has-background about-section">
  <!-- wp:columns {"style":{"spacing":{"blockGap":"0"}},"isStackedOnMobile":true} --><div class="wp-block-columns">
    <!-- wp:column {"style":{"spacing":{"padding":{"top":"96px","right":"80px","bottom":"96px","left":"40px"}}}} --><div class="wp-block-column">
      <!-- wp:paragraph {"className":"section-kicker"} --><p class="section-kicker">About Northgate Digital</p><!-- /wp:paragraph -->
      <!-- wp:heading {"level":2,"className":"about-pull","style":{"typography":{"fontSize":"clamp(1.7rem, 3.2vw, 3.2rem)","fontWeight":"800","letterSpacing":"-0.04em","lineHeight":"1.12"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"40px"}}}} --><h2 class="about-pull">"We don't design websites. We design the experience of becoming your customer."</h2><!-- /wp:heading -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.78"},"color":{"text":"#6b6b6b"}}} --><p>Founded in Charlotte, NC in 2018, Northgate Digital builds digital presences for brands that mean it. Equal parts visual thinking and technical execution.</p><!-- /wp:paragraph -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.78"},"color":{"text":"#6b6b6b"}}} --><p>Every engagement starts with the business problem, not the deliverable. One team from discovery to launch.</p><!-- /wp:paragraph -->
      <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"32px"}}}} --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px"}}} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">Our story →</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
    </div><!-- /wp:column -->
    <!-- wp:column {"className":"about-photo"} --><div class="wp-block-column about-photo"><img src="https://picsum.photos/seed/northgate-office-team/800/900" alt="Team" style="width:100%;height:100%;object-fit:cover;display:block"/></div><!-- /wp:column -->
  </div><!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"light","className":"services-section","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"96px","bottom":"96px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-light-background-color has-background services-section">
  <!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"margin":{"bottom":"56px"},"padding":{"right":"40px","left":"40px"}}}} --><div class="wp-block-group">
    <!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} --><div class="wp-block-group"><!-- wp:paragraph {"className":"section-kicker"} --><p class="section-kicker">What we do</p><!-- /wp:paragraph --><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(2.8rem, 5.5vw, 5.5rem)","fontWeight":"800","letterSpacing":"-0.05em","lineHeight":"1.0"},"color":{"text":"#1a1a1a"}}} --><h2>Our services</h2><!-- /wp:heading --></div><!-- /wp:group -->
    <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontWeight":"600"}}} --><p><a href="#">All services →</a></p><!-- /wp:paragraph -->
  </div><!-- /wp:group -->
  <!-- wp:group {"style":{"spacing":{"padding":{"right":"40px","left":"40px"}}},"layout":{"type":"default"}} --><div class="wp-block-group">
    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} --><div class="wp-block-group service-row"><!-- wp:paragraph {"className":"service-num"} --><p class="service-num">01</p><!-- /wp:paragraph --><!-- wp:group {"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>Brand Strategy</h3><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>Architecture, positioning, messaging hierarchy, and visual identity.</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} --><div class="wp-block-group service-row"><!-- wp:paragraph {"className":"service-num"} --><p class="service-num">02</p><!-- /wp:paragraph --><!-- wp:group {"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>Web Design &amp; UX</h3><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>Interfaces built on real user behavior, not design trends.</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} --><div class="wp-block-group service-row"><!-- wp:paragraph {"className":"service-num"} --><p class="service-num">03</p><!-- /wp:paragraph --><!-- wp:group {"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>WordPress Development</h3><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>FSE block themes, WooCommerce builds, headless architecture.</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} --><div class="wp-block-group service-row"><!-- wp:paragraph {"className":"service-num"} --><p class="service-num">04</p><!-- /wp:paragraph --><!-- wp:group {"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>Growth &amp; SEO</h3><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>Technical SEO, content strategy, and conversion rate optimization.</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
    <!-- wp:group {"className":"service-row","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"},"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} --><div class="wp-block-group service-row"><!-- wp:paragraph {"className":"service-num"} --><p class="service-num">05</p><!-- /wp:paragraph --><!-- wp:group {"style":{"layout":{"selfStretch":"fill"}}} --><div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.4rem, 2.2vw, 2rem)","fontWeight":"800","letterSpacing":"-0.035em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"10px"}}}} --><h3>Ongoing Support</h3><!-- /wp:heading --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.95rem","lineHeight":"1.7"},"color":{"text":"#6b6b6b"}}} --><p>Retainer-based maintenance, performance monitoring, and design iterations.</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"600"}}} --><p><a href="#">Learn more →</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
  </div><!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"white","style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"96px","right":"40px","bottom":"96px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-white-background-color has-background">
  <!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"margin":{"bottom":"48px"}}}} --><div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} --><div class="wp-block-group"><!-- wp:paragraph {"className":"section-kicker"} --><p class="section-kicker">Selected projects</p><!-- /wp:paragraph --><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(2.8rem, 5.5vw, 5.5rem)","fontWeight":"800","letterSpacing":"-0.05em","lineHeight":"1.0"},"color":{"text":"#1a1a1a"}}} --><h2>Recent work</h2><!-- /wp:heading --></div><!-- /wp:group --><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontWeight":"600"}}} --><p><a href="#">View all →</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
  <!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"layout":{"type":"default"}} --><div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} --><!-- wp:group {"style":{"border":{"radius":"6px","width":"1px","color":"var(--wp--preset--color--border)"}},"layout":{"type":"flex","orientation":"vertical"}} --><div class="wp-block-group"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /--><!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","right":"24px","bottom":"24px","left":"24px"}}}} --><div class="wp-block-group"><!-- wp:post-terms {"term":"category","style":{"typography":{"fontSize":"0.68rem","fontWeight":"700","letterSpacing":"0.14em","textTransform":"uppercase"}}} /--><!-- wp:post-title {"isLink":true,"level":5,"style":{"typography":{"fontWeight":"700","fontSize":"1.05rem","letterSpacing":"-0.015em"},"color":{"text":"#1a1a1a"}}} /--><!-- wp:post-excerpt {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.65"},"color":{"text":"#6b6b6b"}}} /--><!-- wp:read-more {"content":"Read more →","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}}} /--></div><!-- /wp:group --></div><!-- /wp:group --><!-- /wp:post-template --><!-- wp:query-no-results --><!-- wp:paragraph --><p>No posts found.</p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query -->
</div>
<!-- /wp:group -->

<!-- wp:gallery {"columns":2,"imageCrop":true,"linkTo":"none","style":{"spacing":{"blockGap":{"top":"16px","left":"16px"}}}} -->
<figure class="wp-block-gallery has-nested-images columns-2 is-cropped">
  <!-- wp:image {"sizeSlug":"large","style":{"border":{"radius":"6px"}}} --><figure class="wp-block-image size-large"><img src="https://picsum.photos/seed/revive-bakehouse/800/500" alt="Revive Bakehouse" style="border-radius:6px"/></figure><!-- /wp:image -->
  <!-- wp:image {"sizeSlug":"large","style":{"border":{"radius":"6px"}}} --><figure class="wp-block-image size-large"><img src="https://picsum.photos/seed/verdant-apparel/800/500" alt="Verdant Apparel" style="border-radius:6px"/></figure><!-- /wp:image -->
  <!-- wp:image {"sizeSlug":"large","style":{"border":{"radius":"6px"}}} --><figure class="wp-block-image size-large"><img src="https://picsum.photos/seed/clearpath-logistics/800/500" alt="Clearpath Logistics" style="border-radius:6px"/></figure><!-- /wp:image -->
  <!-- wp:image {"sizeSlug":"large","style":{"border":{"radius":"6px"}}} --><figure class="wp-block-image size-large"><img src="https://picsum.photos/seed/axon-intelligence/800/500" alt="Axon Intelligence" style="border-radius:6px"/></figure><!-- /wp:image -->
</figure>
<!-- /wp:gallery -->

<!-- wp:group {"backgroundColor":"light","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"},"bottom":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"28px","right":"40px","bottom":"28px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-light-background-color has-background">
  <!-- wp:paragraph {"className":"section-kicker"} --><p class="section-kicker">Partners &amp; sponsors</p><!-- /wp:paragraph -->
  <!-- wp:columns {"style":{"spacing":{"blockGap":"16px"}}} --><div class="wp-block-columns">
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">OZIUM</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Two</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Three</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Four</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Five</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"sponsor-pill"} --><p class="sponsor-pill">Sponsor Six</p><!-- /wp:paragraph --></div><!-- /wp:column -->
  </div><!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:cover {"url":"https://picsum.photos/seed/northgate-cta-office/1920/800","customOverlayColor":"#0a0b0c","dimRatio":93,"isDark":true,"align":"full"} -->
<div class="wp-block-cover alignfull">
  <span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#0a0b0c;opacity:0.93"></span>
  <img class="wp-block-cover__image-background" alt="" src="https://picsum.photos/seed/northgate-cta-office/1920/800" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-blocks">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"120px","right":"40px","bottom":"120px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} --><div class="wp-block-group">
      <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(4rem, 9vw, 9rem)","fontWeight":"800","letterSpacing":"-0.058em","lineHeight":"0.93"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"48px"}}}} --><h2 style="color:#fff;margin-bottom:48px">Ready to build<br>something real?</h2><!-- /wp:heading -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.72"},"color":{"text":"rgba(255,255,255,0.65)"},"spacing":{"margin":{"bottom":"44px"}}}} --><p style="max-width:420px;margin-bottom:44px">No long decks. No agency theater. Just a direct conversation about your project and what it actually needs.</p><!-- /wp:paragraph -->
      <!-- wp:buttons {"style":{"spacing":{"blockGap":"14px"}}} --><div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"white","textColor":"body-foreground","style":{"typography":{"fontWeight":"700","fontSize":"0.95rem"},"border":{"radius":"6px"}}} --><div class="wp-block-button"><a class="wp-block-button__link has-body-foreground-color has-white-background-color has-text-color has-background wp-element-button" href="mailto:hello@northgate.digital">hello@northgate.digital</a></div><!-- /wp:button --><!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px","width":"1.5px"},"color":{"text":"rgba(255,255,255,0.8)"}}} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+17045550142" style="border-color:rgba(255,255,255,0.35)">+1 704 555 0142</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
    </div><!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->

<!-- wp:template-part {"slug":"footer","theme":"ice-dream","tagName":"footer"} /-->
```

- [ ] **Step 2: Commit**

```bash
git add ice-dream/templates/front-page.html
git commit -m "feat(ice-dream): add front-page template — full assembly from hero to footer"
```

---

### Task 10: `home.html` + `single.html`

**Files:**
- Create: `ice-dream/templates/home.html`
- Create: `ice-dream/templates/single.html`

- [ ] **Step 1: Write `ice-dream/templates/home.html`**

```html
<!-- wp:template-part {"slug":"header","theme":"ice-dream","tagName":"header","className":"site-header"} /-->

<!-- wp:cover {"url":"https://picsum.photos/seed/northgate-blog-hero/1920/800","customGradient":"linear-gradient(to bottom, rgba(10,13,18,0.4) 0%, rgba(10,13,18,0.85) 100%)","dimRatio":100,"isUserOverlayColor":true,"minHeight":60,"minHeightUnit":"vh","isDark":true,"align":"full","style":{"dimensions":{"minHeight":"480px"}}} -->
<div class="wp-block-cover alignfull" style="min-height:max(60vh, 480px)">
  <span aria-hidden="true" class="wp-block-cover__background has-background-gradient" style="background:linear-gradient(to bottom, rgba(10,13,18,0.4) 0%, rgba(10,13,18,0.85) 100%);opacity:1"></span>
  <img class="wp-block-cover__image-background" alt="" src="https://picsum.photos/seed/northgate-blog-hero/1920/800" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-blocks">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"96px","right":"40px","bottom":"80px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} --><div class="wp-block-group">
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.72rem","fontWeight":"700","letterSpacing":"0.14em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.5)"}}} --><p>Home / Blog</p><!-- /wp:paragraph -->
      <!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(3.2rem, 8vw, 8rem)","fontWeight":"800","letterSpacing":"-0.05em","lineHeight":"0.93"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"20px"}}}} --><h1>The Blog</h1><!-- /wp:heading -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.72"},"color":{"text":"rgba(255,255,255,0.65)"}}} --><p>Insights on digital strategy, design, and the work that compounds.</p><!-- /wp:paragraph -->
    </div><!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"80px","right":"40px","bottom":"80px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group">
  <!-- wp:query {"queryId":0,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} --><div class="wp-block-query">
    <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
      <!-- wp:group {"style":{"border":{"radius":"6px","width":"1px","color":"var(--wp--preset--color--border)"}},"layout":{"type":"flex","orientation":"vertical"}} --><div class="wp-block-group">
        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"0"}}} /-->
        <!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","right":"24px","bottom":"24px","left":"24px"}}}} --><div class="wp-block-group">
          <!-- wp:post-terms {"term":"category","style":{"typography":{"fontSize":"0.68rem","fontWeight":"700","letterSpacing":"0.14em","textTransform":"uppercase"},"color":{"text":"var(--wp--preset--color--accent)"}}} /-->
          <!-- wp:post-title {"isLink":true,"level":5,"style":{"typography":{"fontWeight":"700","fontSize":"1.05rem","letterSpacing":"-0.015em"},"color":{"text":"#1a1a1a"}}} /-->
          <!-- wp:post-excerpt {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.65"},"color":{"text":"#6b6b6b"}}} /-->
          <!-- wp:post-date {"style":{"typography":{"fontSize":"0.78rem"},"color":{"text":"#888888"}}} /-->
        </div><!-- /wp:group -->
      </div><!-- /wp:group -->
    <!-- /wp:post-template -->
    <!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"56px"}}}} -->
      <!-- wp:query-pagination-previous /-->
      <!-- wp:query-pagination-numbers /-->
      <!-- wp:query-pagination-next /-->
    <!-- /wp:query-pagination -->
    <!-- wp:query-no-results --><!-- wp:paragraph --><p>No posts yet.</p><!-- /wp:paragraph --><!-- /wp:query-no-results -->
  </div><!-- /wp:query -->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","theme":"ice-dream","tagName":"footer"} /-->
```

- [ ] **Step 2: Write `ice-dream/templates/single.html`**

```html
<!-- wp:template-part {"slug":"header","theme":"ice-dream","tagName":"header","className":"site-header"} /-->

<!-- wp:cover {"customGradient":"linear-gradient(to bottom, rgba(10,13,18,0.45) 0%, rgba(10,13,18,0.88) 100%)","dimRatio":100,"isUserOverlayColor":true,"useFeaturedImage":true,"minHeight":72,"minHeightUnit":"vh","isDark":true,"align":"full","style":{"dimensions":{"minHeight":"520px"}}} -->
<div class="wp-block-cover alignfull" style="min-height:max(72vh, 520px)">
  <span aria-hidden="true" class="wp-block-cover__background has-background-gradient" style="background:linear-gradient(to bottom, rgba(10,13,18,0.45) 0%, rgba(10,13,18,0.88) 100%);opacity:1"></span>
  <div class="wp-block-cover__inner-blocks">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"96px","right":"40px","bottom":"80px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} --><div class="wp-block-group">
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.72rem","fontWeight":"700","letterSpacing":"0.14em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.5)"},"spacing":{"margin":{"bottom":"20px"}}}} --><p>Home / Blog / <wp:post-title /></p><!-- /wp:paragraph -->
      <!-- wp:post-terms {"term":"category","style":{"typography":{"fontSize":"0.72rem","fontWeight":"700","letterSpacing":"0.14em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.6)"},"spacing":{"margin":{"bottom":"20px"}}}} /-->
      <!-- wp:post-title {"level":1,"style":{"typography":{"fontSize":"clamp(2.4rem, 5.5vw, 5.5rem)","fontWeight":"800","letterSpacing":"-0.04em","lineHeight":"0.96"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"28px"}}}} /-->
      <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"16px"}}} --><div class="wp-block-group">
        <!-- wp:post-date {"style":{"typography":{"fontSize":"0.875rem"},"color":{"text":"rgba(255,255,255,0.55)"}}} /-->
        <!-- wp:post-author {"showAvatar":false,"style":{"typography":{"fontSize":"0.875rem"},"color":{"text":"rgba(255,255,255,0.55)"}}} /-->
      </div><!-- /wp:group -->
    </div><!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"72px","right":"40px","bottom":"72px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group">
  <!-- wp:post-content {"layout":{"type":"constrained","contentSize":"720px"},"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.78"}}} /-->
</div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"light","style":{"border":{"top":{"color":"var(--wp--preset--color--border)","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"80px","right":"40px","bottom":"80px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-light-background-color has-background">
  <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.8rem, 3.5vw, 2.8rem)","fontWeight":"800","letterSpacing":"-0.04em"},"color":{"text":"#1a1a1a"},"spacing":{"margin":{"bottom":"40px"}}}} --><h3>Related posts</h3><!-- /wp:heading -->
  <!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"layout":{"type":"default"}} --><div class="wp-block-query">
    <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
      <!-- wp:group {"style":{"border":{"radius":"6px","width":"1px","color":"var(--wp--preset--color--border)"}},"layout":{"type":"flex","orientation":"vertical"}} --><div class="wp-block-group">
        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
        <!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","right":"24px","bottom":"24px","left":"24px"}}}} --><div class="wp-block-group"><!-- wp:post-terms {"term":"category"} /--><!-- wp:post-title {"isLink":true,"level":5} /--><!-- wp:read-more {"content":"Read more →"} /--></div><!-- /wp:group -->
      </div><!-- /wp:group -->
    <!-- /wp:post-template -->
  </div><!-- /wp:query -->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","theme":"ice-dream","tagName":"footer"} /-->
```

- [ ] **Step 3: Test in WordPress**

1. Blog index (`/blog` or front page set to "Posts"): 9-card grid, pagination at bottom
2. Single post: featured image used as hero cover, post content in 720px prose column, related posts below

- [ ] **Step 4: Commit**

```bash
git add ice-dream/templates/home.html ice-dream/templates/single.html
git commit -m "feat(ice-dream): add home (blog index) and single post templates"
```

---

### Task 11: `page.html` + `page-2-col-right.html` + `page-2-col-left.html`

**Files:**
- Create: `ice-dream/templates/page.html`
- Create: `ice-dream/templates/page-2-col-right.html`
- Create: `ice-dream/templates/page-2-col-left.html`
- Modify: `ice-dream/functions.php` — add sidebar widget area registrations

- [ ] **Step 1: Add sidebar registration to `functions.php`**

Append to existing `ice_dream_setup()` function — add after `add_theme_support( 'post-thumbnails' );`:

```php
function ice_dream_widgets() {
    register_sidebar( [
        'name'          => __( 'Right Sidebar', 'ice-dream' ),
        'id'            => 'sidebar-right',
        'description'   => __( 'Widgets shown in the right sidebar on 2-column pages.', 'ice-dream' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s" style="margin-bottom:32px">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 style="font-size:0.68rem;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;color:#888;margin-bottom:16px">',
        'after_title'   => '</h4>',
    ] );
    register_sidebar( [
        'name'          => __( 'Left Sidebar', 'ice-dream' ),
        'id'            => 'sidebar-left',
        'description'   => __( 'Widgets shown in the left sidebar on 2-column pages.', 'ice-dream' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s" style="margin-bottom:32px">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 style="font-size:0.68rem;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;color:#888;margin-bottom:16px">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'ice_dream_widgets' );
```

- [ ] **Step 2: Write `ice-dream/templates/page.html`**

```html
<!-- wp:template-part {"slug":"header","theme":"ice-dream","tagName":"header","className":"site-header"} /-->

<!-- wp:cover {"customGradient":"linear-gradient(to bottom, rgba(10,13,18,0.4) 0%, rgba(10,13,18,0.82) 100%)","dimRatio":100,"isUserOverlayColor":true,"useFeaturedImage":true,"minHeight":60,"minHeightUnit":"vh","isDark":true,"align":"full","style":{"dimensions":{"minHeight":"440px"}}} -->
<div class="wp-block-cover alignfull" style="min-height:max(60vh, 440px)">
  <span aria-hidden="true" class="wp-block-cover__background has-background-gradient" style="background:linear-gradient(to bottom, rgba(10,13,18,0.4) 0%, rgba(10,13,18,0.82) 100%);opacity:1"></span>
  <div class="wp-block-cover__inner-blocks">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"96px","right":"40px","bottom":"72px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} --><div class="wp-block-group">
      <!-- wp:post-title {"level":1,"style":{"typography":{"fontSize":"clamp(3.2rem, 8vw, 8rem)","fontWeight":"800","letterSpacing":"-0.05em","lineHeight":"0.93"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"20px"}}}} /-->
    </div><!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"72px","right":"40px","bottom":"80px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group">
  <!-- wp:post-content {"layout":{"type":"constrained","contentSize":"720px"}} /-->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","theme":"ice-dream","tagName":"footer"} /-->
```

- [ ] **Step 3: Write `ice-dream/templates/page-2-col-right.html`**

```html
<!-- wp:template-part {"slug":"header","theme":"ice-dream","tagName":"header","className":"site-header"} /-->

<!-- wp:cover {"customGradient":"linear-gradient(to bottom, rgba(10,13,18,0.4) 0%, rgba(10,13,18,0.82) 100%)","dimRatio":100,"isUserOverlayColor":true,"useFeaturedImage":true,"minHeight":60,"minHeightUnit":"vh","isDark":true,"align":"full","style":{"dimensions":{"minHeight":"440px"}}} -->
<div class="wp-block-cover alignfull" style="min-height:max(60vh, 440px)">
  <span aria-hidden="true" class="wp-block-cover__background has-background-gradient" style="background:linear-gradient(to bottom, rgba(10,13,18,0.4) 0%, rgba(10,13,18,0.82) 100%);opacity:1"></span>
  <div class="wp-block-cover__inner-blocks">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"96px","right":"40px","bottom":"72px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} --><div class="wp-block-group"><!-- wp:post-title {"level":1,"style":{"typography":{"fontSize":"clamp(3.2rem, 8vw, 8rem)","fontWeight":"800","letterSpacing":"-0.05em","lineHeight":"0.93"},"color":{"text":"#ffffff"}}} /--></div><!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"72px","right":"40px","bottom":"80px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group">
  <!-- wp:columns {"isStackedOnMobile":true,"style":{"spacing":{"blockGap":{"top":"0","left":"48px"}}}} -->
  <div class="wp-block-columns">
    <!-- wp:column {"width":"66.66%"} -->
    <div class="wp-block-column" style="flex-basis:66.66%">
      <!-- wp:post-content {"layout":{"type":"constrained","contentSize":"100%"}} /-->
    </div>
    <!-- /wp:column -->
    <!-- wp:column {"width":"33.33%"} -->
    <div class="wp-block-column" style="flex-basis:33.33%">
      <!-- wp:widget-area {"id":"sidebar-right"} /-->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","theme":"ice-dream","tagName":"footer"} /-->
```

- [ ] **Step 4: Write `ice-dream/templates/page-2-col-left.html`**

```html
<!-- wp:template-part {"slug":"header","theme":"ice-dream","tagName":"header","className":"site-header"} /-->

<!-- wp:cover {"customGradient":"linear-gradient(to bottom, rgba(10,13,18,0.4) 0%, rgba(10,13,18,0.82) 100%)","dimRatio":100,"isUserOverlayColor":true,"useFeaturedImage":true,"minHeight":60,"minHeightUnit":"vh","isDark":true,"align":"full","style":{"dimensions":{"minHeight":"440px"}}} -->
<div class="wp-block-cover alignfull" style="min-height:max(60vh, 440px)">
  <span aria-hidden="true" class="wp-block-cover__background has-background-gradient" style="background:linear-gradient(to bottom, rgba(10,13,18,0.4) 0%, rgba(10,13,18,0.82) 100%);opacity:1"></span>
  <div class="wp-block-cover__inner-blocks">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"96px","right":"40px","bottom":"72px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} --><div class="wp-block-group"><!-- wp:post-title {"level":1,"style":{"typography":{"fontSize":"clamp(3.2rem, 8vw, 8rem)","fontWeight":"800","letterSpacing":"-0.05em","lineHeight":"0.93"},"color":{"text":"#ffffff"}}} /--></div><!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"72px","right":"40px","bottom":"80px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group">
  <!-- wp:columns {"isStackedOnMobile":true,"style":{"spacing":{"blockGap":{"top":"0","left":"48px"}}}} -->
  <div class="wp-block-columns">
    <!-- wp:column {"width":"33.33%"} -->
    <div class="wp-block-column" style="flex-basis:33.33%">
      <!-- wp:widget-area {"id":"sidebar-left"} /-->
    </div>
    <!-- /wp:column -->
    <!-- wp:column {"width":"66.66%"} -->
    <div class="wp-block-column" style="flex-basis:66.66%">
      <!-- wp:post-content {"layout":{"type":"constrained","contentSize":"100%"}} /-->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","theme":"ice-dream","tagName":"footer"} /-->
```

- [ ] **Step 5: Test in WordPress**

1. Create a static page, view it: featured image cover hero + full-width prose content
2. Assign `page-2-col-right` template in Page Attributes: content left (66%), sidebar right (33%)
3. Assign `page-2-col-left` template: sidebar left (33%), content right (66%)
4. Mobile: both sidebar columns stack below content

- [ ] **Step 6: Commit**

```bash
git add ice-dream/templates/page.html ice-dream/templates/page-2-col-right.html ice-dream/templates/page-2-col-left.html ice-dream/functions.php
git commit -m "feat(ice-dream): add page templates (standard, 2-col right, 2-col left) + sidebar widget areas"
```

---

### Task 12: `404.html`

**Files:**
- Create: `ice-dream/templates/404.html`

Special constraints: no footer part, full-screen layout, inline nav (not the header template part), fixed-position background image.

- [ ] **Step 1: Write `ice-dream/templates/404.html`**

```html
<!-- wp:cover {"url":"https://picsum.photos/seed/n404/1920/1080","customGradient":"linear-gradient(to bottom, rgba(13,17,23,0.82) 0%, rgba(13,17,23,0.72) 50%, rgba(13,17,23,0.88) 100%)","dimRatio":100,"isUserOverlayColor":true,"minHeight":100,"minHeightUnit":"vh","isDark":true,"align":"full","className":"error-full"} -->
<div class="wp-block-cover alignfull error-full" style="min-height:100vh">
  <span aria-hidden="true" class="wp-block-cover__background has-background-gradient" style="background:linear-gradient(to bottom, rgba(13,17,23,0.82) 0%, rgba(13,17,23,0.72) 50%, rgba(13,17,23,0.88) 100%);opacity:1"></span>
  <img class="wp-block-cover__image-background" alt="" src="https://picsum.photos/seed/n404/1920/1080" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-blocks">

    <!-- Inline nav (not the sticky header part) -->
    <!-- wp:group {"className":"error-nav","style":{"spacing":{"padding":{"top":"0","right":"32px","bottom":"0","left":"32px"}},"dimensions":{"minHeight":"60px"},"border":{"bottom":{"color":"rgba(255,255,255,0.08)","style":"solid","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
    <div class="wp-block-group error-nav" style="height:60px;padding:0 32px;border-bottom:1px solid rgba(255,255,255,0.08)">
      <!-- wp:site-title {"level":0,"isLink":true,"style":{"typography":{"fontWeight":"800","letterSpacing":"-0.025em","fontSize":"1rem"},"color":{"text":"#ffffff"}}} /-->
      <!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"},"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"color":{"text":"rgba(255,255,255,0.55)"}}} /-->
      <!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"white","textColor":"body-foreground","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"},"border":{"radius":"6px"},"spacing":{"padding":{"top":"8px","right":"18px","bottom":"8px","left":"18px"}}}} --><div class="wp-block-button"><a class="wp-block-button__link has-body-foreground-color has-white-background-color has-text-color has-background wp-element-button" href="/">Start a project</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->

    <!-- Error body -->
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"80px","right":"32px","bottom":"80px","left":"32px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"className":"error-body"} -->
    <div class="wp-block-group error-body" style="flex:1;display:flex;align-items:center;padding:80px 32px">
      <!-- wp:group {"style":{"layout":{"selfStretch":"fixed","flexSize":"720px"}},"layout":{"type":"flex","orientation":"vertical"}} --><div class="wp-block-group">

        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem","fontWeight":"700","letterSpacing":"0.18em","textTransform":"uppercase"},"color":{"text":"rgba(255,255,255,0.4)"},"spacing":{"margin":{"bottom":"24px"}}}} --><p style="font-size:0.75rem;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;color:rgba(255,255,255,0.4);margin-bottom:24px">Error 404</p><!-- /wp:paragraph -->

        <!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(8rem, 22vw, 20rem)","fontWeight":"800","letterSpacing":"-0.08em","lineHeight":"0.85"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"32px"}}}} --><h1 style="font-size:clamp(8rem, 22vw, 20rem);font-weight:800;letter-spacing:-0.08em;line-height:0.85;color:#fff;margin-bottom:32px">404</h1><!-- /wp:heading -->

        <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"clamp(1.6rem, 4vw, 3rem)","fontWeight":"800","letterSpacing":"-0.04em","lineHeight":"1.05"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"20px"}}}} --><h2 style="font-size:clamp(1.6rem, 4vw, 3rem);color:#fff;margin-bottom:20px">Page not found.</h2><!-- /wp:heading -->

        <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.65"},"color":{"text":"rgba(255,255,255,0.6)"},"spacing":{"margin":{"bottom":"40px"}}}} --><p style="max-width:400px;margin-bottom:40px;color:rgba(255,255,255,0.6)">The page you're looking for doesn't exist or has been moved. Let's get you back on track.</p><!-- /wp:paragraph -->

        <!-- wp:buttons {"style":{"spacing":{"blockGap":"14px"}}} --><div class="wp-block-buttons">
          <!-- wp:button {"backgroundColor":"white","textColor":"body-foreground","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px"},"spacing":{"padding":{"top":"12px","right":"28px","bottom":"12px","left":"28px"}}}} --><div class="wp-block-button"><a class="wp-block-button__link has-body-foreground-color has-white-background-color has-text-color has-background wp-element-button" href="/">Go home</a></div><!-- /wp:button -->
          <!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"},"border":{"radius":"6px","width":"1.5px"},"color":{"text":"rgba(255,255,255,0.8)"},"spacing":{"padding":{"top":"12px","right":"28px","bottom":"12px","left":"28px"}}}} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" style="border-color:rgba(255,255,255,0.25)">View blog</a></div><!-- /wp:button -->
        </div><!-- /wp:buttons -->

      </div><!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- Error footer row -->
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","right":"32px","bottom":"20px","left":"32px"}},"border":{"top":{"color":"rgba(255,255,255,0.08)","style":"solid","width":"1px"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
    <div class="wp-block-group" style="padding:20px 32px;border-top:1px solid rgba(255,255,255,0.08)">
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8rem"},"color":{"text":"rgba(255,255,255,0.3)"}}} --><p style="font-size:0.8rem;color:rgba(255,255,255,0.3)">© 2025 Northgate Digital.</p><!-- /wp:paragraph -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8rem"},"color":{"text":"rgba(255,255,255,0.3)"}}} --><p style="font-size:0.8rem;color:rgba(255,255,255,0.3)">Theme: <a href="https://nxtwrks.com/" style="color:rgba(255,255,255,0.3)">Ice Dream by NXTWRKS</a></p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

  </div>
</div>
<!-- /wp:cover -->
```

- [ ] **Step 2: Test 404**

1. Navigate to `/nonexistent-page/` on the WP install
2. Full-screen background image, dark gradient overlay, inline nav at top
3. "404" in `clamp(8rem, 22vw, 20rem)` display type, "Page not found." heading, two buttons
4. No footer template part (intentional — confirmed by design)
5. Resize to 390px: text remains readable, "404" number scales down

- [ ] **Step 3: Commit**

```bash
git add ice-dream/templates/404.html
git commit -m "feat(ice-dream): add 404 template — full-screen dark overlay, inline nav, no footer"
```

---

### Final Validation

- [ ] **Activate and verify all 7 templates appear in Site Editor → Templates**

Expected list: `Front Page`, `Blog Home`, `Single Post`, `Page`, `Page: Two Column Right`, `Page: Two Column Left`, `404`

- [ ] **Check style variations in Site Editor → Styles**

Expected: Vanilla (default) + 24 named variations visible in the styles panel

- [ ] **Viewport spot-check**

Test each template at: `360px`, `390px`, `768px`, `1024px`, `1440px` — no horizontal overflow at any width.

- [ ] **Final commit**

```bash
git add ice-dream/
git commit -m "feat(ice-dream): complete Phase 4 — all 7 templates, theme fully functional"
```
