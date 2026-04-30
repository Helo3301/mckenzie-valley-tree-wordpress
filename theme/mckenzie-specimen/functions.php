<?php
/**
 * Mckenzie Specimen — theme functions.
 *
 * Block theme: most behaviour comes from theme.json + block templates.
 * This file enqueues the global stylesheet and (in later WPs) registers
 * block patterns and custom block styles.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( 'inc/block-styles.php' );
require_once get_theme_file_path( 'inc/block-patterns.php' );

/**
 * Enqueue the theme stylesheet on the front end.
 * The block editor pulls styles from theme.json automatically; the
 * stylesheet only needs to load on rendered pages.
 */
add_action( 'wp_enqueue_scripts', static function (): void {
	wp_enqueue_style(
		'mckenzie-specimen-style',
		get_stylesheet_uri(),
		[],
		wp_get_theme()->get( 'Version' )
	);
} );

/**
 * Also load the same stylesheet inside the block editor so the grain
 * overlay and lowercase enforcement are visible while editing.
 */
add_action( 'after_setup_theme', static function (): void {
	add_editor_style( 'style.css' );
} );
