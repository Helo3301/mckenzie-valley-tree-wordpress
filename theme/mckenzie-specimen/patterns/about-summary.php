<?php
/**
 * Title: About Summary Band
 * Slug: mckenzie-specimen/about-summary
 * Categories: mckenzie
 * Description: Owner portrait + headline + intro paragraph + attribution. Use on the home page above the emergency band.
 * Keywords: about, owner, portrait, summary
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

  <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|l"}}}} -->
  <div class="wp-block-columns are-vertically-aligned-center">

    <!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
      <!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-specimen"} -->
      <figure class="wp-block-image size-large is-style-specimen"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/12-owner-portrait.jpg' ) ); ?>" alt="Matt Sorensen, owner and lead arborist"/></figure>
      <!-- /wp:image -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
      <!-- wp:heading {"level":2,"fontSize":"display-l","style":{"typography":{"textTransform":"lowercase","lineHeight":"1.0"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|m"}}}} -->
      <h2 class="wp-block-heading has-display-l-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--m);text-transform:lowercase;line-height:1.0">local work. careful hands.</h2>
      <!-- /wp:heading -->
      <!-- wp:paragraph {"fontSize":"body-l"} -->
      <p class="has-body-l-font-size">I'm Matt Sorensen, owner and lead arborist. I've been climbing trees in the McKenzie Valley for over sixteen years.</p>
      <!-- /wp:paragraph -->
      <!-- wp:paragraph {"fontSize":"body-l"} -->
      <p class="has-body-l-font-size">We're not a big company. We're a local crew that shows up, does the work right, and treats your property like it's our own. When the job is tough, we plan it. When it's delicate, we take our time. We clean up like we were never here.</p>
      <!-- /wp:paragraph -->
      <!-- wp:paragraph {"fontSize":"meta","textColor":"oxblood","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"},"spacing":{"margin":{"top":"var:preset|spacing|m"}}}} -->
      <p class="has-oxblood-color has-text-color has-meta-font-size" style="margin-top:var(--wp--preset--spacing--m);text-transform:uppercase;letter-spacing:0.12em;font-weight:600">— Matt Sorensen, owner / lead arborist</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
