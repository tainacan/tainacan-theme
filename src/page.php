<?php
/**
 * Template for single pages.
 *
 * @package tainacan-interface
 */

get_header();
?>

<!-- Get the banner to display -->
<?php get_template_part( 'template-parts/bannerheader' ); ?>

<main class="tt2-main max-large margin-one-column">
			<div id="content" role="main">
				<?php get_template_part( 'template-parts/loop', 'singular' ); ?>
			</div><!-- /#content -->
</main>
<?php get_footer(); ?>
