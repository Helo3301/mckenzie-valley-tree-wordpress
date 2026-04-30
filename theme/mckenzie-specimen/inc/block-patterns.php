<?php
/**
 * Register the "Mckenzie" pattern category. The patterns themselves
 * live in theme-root/patterns/ and are auto-discovered by WordPress
 * 6+ from PHP file headers — no register_block_pattern() needed.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', static function (): void {
	register_block_pattern_category(
		'mckenzie',
		[ 'label' => __( 'Mckenzie', 'mckenzie-specimen' ) ]
	);
} );
