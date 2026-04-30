<?php
/**
 * Custom block styles for the Mckenzie Specimen theme.
 *
 * The "Specimen" style is the signature of the design direction —
 * applied to every image, it gives the entire site a unified
 * hand-printed body-of-work feel via a desaturate/sepia/contrast
 * filter chain, multiplied grain overlay, and a fade-to-paper edge
 * that blends each image into the bone background.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', static function (): void {

	register_block_style(
		'core/image',
		[
			'name'         => 'specimen',
			'label'        => __( 'Specimen', 'mckenzie-specimen' ),
			'is_default'   => true,
			'inline_style' => '',
		]
	);

	register_block_style(
		'core/cover',
		[
			'name'         => 'specimen',
			'label'        => __( 'Specimen', 'mckenzie-specimen' ),
			'is_default'   => true,
			'inline_style' => '',
		]
	);

} );
