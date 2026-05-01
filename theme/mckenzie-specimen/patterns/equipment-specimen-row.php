<?php
/**
 * Title: Equipment — Specimen Row
 * Slug: mckenzie-specimen/equipment-specimen-row
 * Categories: mckenzie
 * Description: Five-column row of treated equipment photos with slab labels and short descriptions. Use on the about page.
 * Keywords: equipment, about, specimen
 */

$items = [
	[ 'src' => 'assets/img/10-climbing-gear-ropes.jpg', 'alt' => 'climbing gear and ropes',     'label' => 'climbing gear',  'desc' => 'premium rope and safety equipment' ],
	[ 'src' => 'assets/img/10-climbing-gear-ropes.jpg', 'alt' => 'rigging hardware on a tree', 'label' => 'rigging & hardware','desc' => 'built for safe, precise tree work' ],
	[ 'src' => 'assets/img/09-chainsaw-on-logs.jpg',    'alt' => 'chainsaw on log pile',        'label' => 'chainsaws',      'desc' => 'professional saws for any size job' ],
	[ 'src' => 'assets/img/07-stump-grinder.jpg',       'alt' => 'tracked stump grinder',       'label' => 'stump grinder',  'desc' => 'compact track grinder for tight access' ],
	[ 'src' => 'assets/img/11-wood-chipper.jpg',        'alt' => 'tree chipper at work',        'label' => 'chip truck',     'desc' => 'clean job sites, ready to haul' ],
];
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","bottom":"var:preset|spacing|l"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l)">

  <!-- wp:heading {"level":2,"fontSize":"display-m","style":{"typography":{"textTransform":"lowercase","lineHeight":"1.05"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|m"}}}} -->
  <h2 class="wp-block-heading has-display-m-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--m);text-transform:lowercase;line-height:1.05">the right equipment. used with care.</h2>
  <!-- /wp:heading -->

  <!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|m"}}}} -->
  <div class="wp-block-columns">
<?php foreach ( $items as $i => $item ) : ?>

    <!-- wp:column -->
    <div class="wp-block-column">
      <!-- wp:image {"sizeSlug":"medium","linkDestination":"none","className":"is-style-specimen equipment-photo"} -->
      <figure class="wp-block-image size-medium is-style-specimen equipment-photo"><img src="<?php echo esc_url( get_theme_file_uri( $item['src'] ) ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>"/></figure>
      <!-- /wp:image -->
      <!-- wp:heading {"level":4,"fontSize":"display-s","style":{"typography":{"textTransform":"lowercase","lineHeight":"1.1"},"spacing":{"margin":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|xs"}}}} -->
      <h4 class="wp-block-heading has-display-s-font-size" style="margin-top:var(--wp--preset--spacing--s);margin-bottom:var(--wp--preset--spacing--xs);text-transform:lowercase;line-height:1.1"><?php echo esc_html( $item['label'] ); ?></h4>
      <!-- /wp:heading -->
      <!-- wp:paragraph {"fontSize":"body-s","textColor":"forest-moss","style":{"spacing":{"margin":{"top":"0"}}}} -->
      <p class="has-forest-moss-color has-text-color has-body-s-font-size" style="margin-top:0"><?php echo esc_html( $item['desc'] ); ?></p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:column -->
<?php endforeach; ?>

  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
