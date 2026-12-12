<?php
/**
 * Fallback template for listings.
 *
 * @package tainacan-interface
 */

get_header();
?>

<!-- Get the banner to display -->
<?php get_template_part( 'template-parts/bannerheader' ); ?>

<main class="tt2-main max-large margin-one-column">
	<div class="tt2-layout<?php echo tainacan_interface_has_sidebar() ? ' tt2-layout--sidebar' : ''; ?>">
		<div class="tt2-layout__content">
			<?php get_template_part( 'template-parts/loop' ); ?>
		</div>
		<?php
		if ( tainacan_interface_has_sidebar() ) {
			get_sidebar(); }
		?>
	</div>
</main>
<?php
get_footer();
