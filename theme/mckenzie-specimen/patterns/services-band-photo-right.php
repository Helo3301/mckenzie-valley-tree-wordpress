<?php
/**
 * Title: Services Band — Photo Right
 * Slug: mckenzie-specimen/services-band-photo-right
 * Categories: mckenzie
 * Description: Two-column service overview band — number + heading + 2-line description on the left, treated photo on the right. Use for the home services overview.
 * Keywords: services, band, row
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|m","bottom":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|m"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m)">
  <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|l"}}}} -->
  <div class="wp-block-columns are-vertically-aligned-center">

    <!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
      <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
      <div class="wp-block-group">
        <!-- wp:paragraph {"textColor":"forest-deep","fontSize":"display-l","style":{"typography":{"fontWeight":"800","lineHeight":"0.95","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"0","right":"var:preset|spacing|s","bottom":"0","left":"0"}}},"fontFamily":"display"} -->
        <p class="has-forest-deep-color has-text-color has-display-font-family has-display-l-font-size" style="margin-top:0;margin-right:var(--wp--preset--spacing--s);margin-bottom:0;margin-left:0;font-weight:800;line-height:0.95;letter-spacing:-0.02em">01</p>
        <!-- /wp:paragraph -->
        <!-- wp:group {"layout":{"type":"default"}} -->
        <div class="wp-block-group">
          <!-- wp:heading {"level":2,"fontSize":"display-m","style":{"typography":{"textTransform":"lowercase","lineHeight":"1.05"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|s"}}}} -->
          <h2 class="wp-block-heading has-display-m-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--s);text-transform:lowercase;line-height:1.05">tree removal</h2>
          <!-- /wp:heading -->
          <!-- wp:paragraph {"fontSize":"body-l","style":{"spacing":{"margin":{"top":"0"}}}} -->
          <p class="has-body-l-font-size" style="margin-top:0">Safe takedowns in tight spaces and near structures. We do the planning so the tree comes down where we want it.</p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
      <!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-specimen"} -->
      <figure class="wp-block-image size-large is-style-specimen"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/02-removal-orange-vest.jpg' ) ); ?>" alt="arborist working in a tree"/></figure>
      <!-- /wp:image -->
    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->
