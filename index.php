<?php
/**
 * E2E Test Theme - Main template
 *
 * @package E2E_Test_Theme
 */

get_header();
?>

<main>
	<h1><?php bloginfo( 'name' ); ?></h1>
	<p>E2E Test Theme is active. Build timestamp: <?php echo esc_html( wp_date( 'Y-m-d H:i:s' ) ); ?></p>
</main>

<?php
get_footer();
