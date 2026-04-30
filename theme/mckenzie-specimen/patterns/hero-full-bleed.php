<?php
/**
 * Title: Hero — Full Bleed
 * Slug: mckenzie-specimen/hero-full-bleed
 * Categories: mckenzie
 * Description: Full-bleed treated photo with overlaid lowercase headline. No subhead, no CTA buttons. Phone-as-CTA lives in the header.
 * Keywords: hero, cover, headline, home
 * Block Types: core/post-content
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/01-hero-canopy.jpg' ) ); ?>","dimRatio":30,"overlayColor":"forest-deep","minHeight":80,"minHeightUnit":"vh","contentPosition":"bottom left","isUserOverlayColor":true,"align":"full","className":"is-style-specimen"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left is-style-specimen" style="min-height:80vh">
  <span aria-hidden="true" class="wp-block-cover__background has-forest-deep-background-color has-background-dim-30 has-background-dim"></span>
  <img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/01-hero-canopy.jpg' ) ); ?>" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-container">
    <!-- wp:heading {"level":1,"textColor":"bone","fontSize":"display-xl","style":{"typography":{"textTransform":"lowercase","lineHeight":"0.95","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
    <h1 class="wp-block-heading has-bone-color has-text-color has-display-xl-font-size" style="margin-top:0;margin-bottom:0;text-transform:lowercase;line-height:0.95;letter-spacing:-0.02em">we take down the trees that scare you.</h1>
    <!-- /wp:heading -->
  </div>
</div>
<!-- /wp:cover -->
