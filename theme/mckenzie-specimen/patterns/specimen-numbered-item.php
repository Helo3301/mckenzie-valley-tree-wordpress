<?php
/**
 * Title: Specimen — Numbered Item
 * Slug: mckenzie-specimen/specimen-numbered-item
 * Categories: mckenzie
 * Description: Editorial numbered specimen item — monumental slab number on the left, heading + body + photo + link on the right. Use on the services index page.
 * Keywords: services, specimen, numbered, list
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","bottom":"var:preset|spacing|l"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l)">
  <!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"top":"0","left":"var:preset|spacing|m"}}}} -->
  <div class="wp-block-columns are-vertically-aligned-top">

    <!-- wp:column {"width":"15%"} -->
    <div class="wp-block-column" style="flex-basis:15%">
      <!-- wp:paragraph {"textColor":"forest-deep","fontSize":"display-xl","style":{"typography":{"fontWeight":"800","lineHeight":"0.85","letterSpacing":"-0.04em"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontFamily":"display"} -->
      <p class="has-forest-deep-color has-text-color has-display-font-family has-display-xl-font-size" style="margin-top:0;margin-bottom:0;font-weight:800;line-height:0.85;letter-spacing:-0.04em">01</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"40%"} -->
    <div class="wp-block-column" style="flex-basis:40%">
      <!-- wp:heading {"level":2,"fontSize":"display-m","style":{"typography":{"textTransform":"lowercase","lineHeight":"1.05"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|s"}}}} -->
      <h2 class="wp-block-heading has-display-m-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--s);text-transform:lowercase;line-height:1.05">tree removal</h2>
      <!-- /wp:heading -->
      <!-- wp:paragraph {"fontSize":"body-l"} -->
      <p class="has-body-l-font-size">Safe takedowns in tight spaces and near structures. We remove trees of all sizes, always with an eye on safety and your property.</p>
      <!-- /wp:paragraph -->
      <!-- wp:paragraph {"fontSize":"meta","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em"},"spacing":{"margin":{"top":"var:preset|spacing|s"}}},"textColor":"oxblood"} -->
      <p class="has-oxblood-color has-text-color has-meta-font-size" style="margin-top:var(--wp--preset--spacing--s);text-transform:uppercase;letter-spacing:0.12em"><a href="#">learn more about tree removal →</a></p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"45%"} -->
    <div class="wp-block-column" style="flex-basis:45%">
      <!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-specimen"} -->
      <figure class="wp-block-image size-large is-style-specimen"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/03-removal-arborist-rope.jpg' ) ); ?>" alt="arborist on rope in tree"/></figure>
      <!-- /wp:image -->
    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->
