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
