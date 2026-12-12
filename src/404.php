<?php
/**
 * Template for the 404 (not found) page.
 *
 * @package tainacan-interface
 */

get_header();
?>

	<div class="page-header page-404 header-filter clear-filter" style="background-image: url('<?php echo esc_url( tainacan_interface_css_url( get_template_directory_uri() . '/assets/images/404.png' ) ); ?>')">
		<div class="tt2-404">
			<div class="brand">
				<h1><?php esc_html_e( '404', 'tainacan-interface' ); ?></h1>
				<h3><?php esc_html_e( 'The page you are looking for does not exist!', 'tainacan-interface' ); ?></h3>
			</div>
			<p class="tt2-404__action">
				<a href="<?php echo esc_url( home_url() ); ?>" class="wp-element-button"><?php esc_html_e( 'Go to the first page', 'tainacan-interface' ); ?></a>
			</p>
		</div>
	</div>
<?php get_footer(); ?>
