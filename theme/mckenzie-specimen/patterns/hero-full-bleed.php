<?php
/**
 * Title: Hero — Full Bleed
 * Slug: mckenzie-specimen/hero-full-bleed
 * Categories: mckenzie
 * Description: Full-bleed treated photo with overlaid lowercase headline and primary phone CTA. Secondary link routes to the emergency page.
 * Keywords: hero, cover, headline, home, cta
 * Block Types: core/post-content
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/01-hero-canopy.jpg' ) ); ?>","dimRatio":40,"overlayColor":"forest-deep","minHeight":80,"minHeightUnit":"vh","contentPosition":"bottom left","isUserOverlayColor":true,"align":"full","className":"is-style-specimen"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left is-style-specimen" style="min-height:80vh">
  <span aria-hidden="true" class="wp-block-cover__background has-forest-deep-background-color has-background-dim-40 has-background-dim"></span>
  <img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/01-hero-canopy.jpg' ) ); ?>" data-object-fit="cover"/>
  <div class="wp-block-cover__inner-container">
    <!-- wp:heading {"level":1,"textColor":"bone","fontSize":"display-xl","style":{"typography":{"lineHeight":"0.95","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|m"}}}} -->
    <h1 class="wp-block-heading has-bone-color has-text-color has-display-xl-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--m);line-height:0.95;letter-spacing:-0.02em">We take down the trees that scare you.</h1>
    <!-- /wp:heading -->

    <!-- wp:buttons {"className":"hero-cta","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|s","left":"var:preset|spacing|s"}}}} -->
    <div class="wp-block-buttons hero-cta is-content-justification-center is-layout-flex wp-container-content-justification-center wp-block-buttons-is-layout-flex" style="justify-content:center">
      <!-- wp:button {"backgroundColor":"oxblood","textColor":"bone","style":{"border":{"radius":"2px"},"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.08em"},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s","left":"var:preset|spacing|m","right":"var:preset|spacing|m"}}},"fontSize":"body-m","className":"hero-cta__primary"} -->
      <div class="wp-block-button has-custom-font-size hero-cta__primary has-body-m-font-size" style="font-weight:700;text-transform:uppercase;letter-spacing:0.08em"><a class="wp-block-button__link has-bone-color has-oxblood-background-color has-text-color has-background wp-element-button" href="tel:5415551847" style="border-radius:2px;padding-top:var(--wp--preset--spacing--s);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--s);padding-left:var(--wp--preset--spacing--m)">Call 541-555-1847</a></div>
      <!-- /wp:button -->

      <!-- wp:button {"textColor":"bone","style":{"border":{"radius":"2px","color":"var:preset|color|bone","width":"1px","style":"solid"},"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.08em"},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s","left":"var:preset|spacing|m","right":"var:preset|spacing|m"}},"color":{"background":"transparent"}},"fontSize":"body-m","className":"is-style-outline hero-cta__secondary"} -->
      <div class="wp-block-button has-custom-font-size is-style-outline hero-cta__secondary has-body-m-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.08em"><a class="wp-block-button__link has-bone-color has-text-color has-background wp-element-button" href="/emergency" style="border-color:var(--wp--preset--color--bone);border-style:solid;border-width:1px;border-radius:2px;background:transparent;padding-top:var(--wp--preset--spacing--s);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--s);padding-left:var(--wp--preset--spacing--m)">24/7 storm response</a></div>
      <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
  </div>
</div>
<!-- /wp:cover -->
