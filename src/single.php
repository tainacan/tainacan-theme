<?php
/**
 * Template for single posts.
 *
 * @package tainacan-interface
 */

get_header();
?>

<!-- Get the banner to display -->
<?php get_template_part( 'template-parts/bannerheader' ); ?>

<main class="tt2-main max-large margin-one-column">
			<?php get_template_part( 'template-parts/loop', 'singular' ); ?>
</main>
<?php get_footer(); ?>
