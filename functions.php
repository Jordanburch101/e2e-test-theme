<?php
/**
 * E2E Test Theme functions
 *
 * @package E2E_Test_Theme
 */

/**
 * Theme setup.
 */
function e2e_test_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );
}
add_action( 'after_setup_theme', 'e2e_test_theme_setup' );

/**
 * Enqueue styles.
 */
function e2e_test_theme_styles() {
	wp_enqueue_style(
		'e2e-test-theme-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'e2e_test_theme_styles' );
