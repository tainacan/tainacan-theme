<?php
/**
 * Loop for singular templates.
 *
 * @package tainacan-interface
 */

?>
<?php if ( have_posts() ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<?php if ( ! is_page_template( 'page-templates/landing.php' ) && ! is_page_template( 'page-templates/landing-breadcrumb.php' ) ) : ?>
			<?php get_template_part( 'template-parts/page-title' ); ?>
			<div class="tainacan-single-post">
				<?php get_template_part( 'template-parts/single-post' ); ?>
			</div>
		<?php else : ?>
			<div class="tainacan-single-post is-landing">
				<?php get_template_part( 'template-parts/single-post' ); ?>
			</div>
		<?php endif; ?>
		<?php if ( ! is_singular( 'page' ) && tainacan_interface_post_shows( 'nav' ) ) : ?>
			<div class="tt2-post-nav">
				<span class="nav-previous"><?php previous_post_link( '%link', '<span class="meta-nav">&larr;</span>&nbsp;' . __( 'Previous', 'tainacan-interface' ) ); ?></span>
				<span class="nav-next"><?php next_post_link( '%link', __( 'Next', 'tainacan-interface' ) . '&nbsp;<span class="meta-nav">&rarr;</span>' ); ?></span>
			</div>
		<?php endif; ?>
	<?php endwhile; ?>
<?php else : ?>
	<?php esc_html_e( 'Nothing found', 'tainacan-interface' ); ?>
<?php endif; ?>
