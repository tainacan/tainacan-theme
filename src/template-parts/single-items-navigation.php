<?php
/**
 * Previous and next item navigation of a single Tainacan item.
 *
 * @package tainacan-interface
 */

	$adjacent_links = array(
		'next'     => '',
		'previous' => '',
	);

	switch ( get_theme_mod( 'tainacan_single_item_navigation_options', 'thumbnail_small' ) ) {
		case 'thumbnail_small':
			$adjacent_links = tainacan_get_adjacent_item_links( 'small' );
			break;
		case 'thumbnail_large':
			$adjacent_links = tainacan_get_adjacent_item_links( 'large' );
			break;
		case 'link':
			$adjacent_links = tainacan_get_adjacent_item_links();
			break;
		case 'none':
		default:
			$adjacent_links = array(
				'next'     => '',
				'previous' => '',
			);
	}

	$previous = $adjacent_links['previous'];
	$next     = $adjacent_links['next'];
	?>
<?php if ( '' !== $previous || '' !== $next ) : ?>
	<div class="tainacan-single-post">
		<div class="tt2-item-nav">

			<?php if ( '' !== (string) get_theme_mod( 'tainacan_single_item_navigation_section_label', __( 'Continue browsing', 'tainacan-interface' ) ) ) : ?>
				<h2 class="title-content-items" id="single-item-navigation-label">
					<?php echo esc_html( get_theme_mod( 'tainacan_single_item_navigation_section_label', __( 'Continue browsing', 'tainacan-interface' ) ) ); ?>
				</h2>
			<?php endif; ?>

			<div id="item-single-navigation" class="tt2-item-nav__steps">
				<div class="pagination">
					<?php echo wp_kses_post( $previous ); ?>
				</div>
				<div class="pagination">
					<?php echo wp_kses_post( $next ); ?>
				</div>
			</div>

			<div class="pagination tt2-item-nav__back">
				<a class="tt2-item-nav__back-link" href="<?php echo esc_url( tainacan_get_source_item_list_url() ); ?>">
					<i class="tainacan-icon tainacan-icon-viewtable tainacan-icon-1-25em"></i>&nbsp;&nbsp;<span><?php echo esc_html__( 'Back to items list', 'tainacan-interface' ); ?></span>
				</a>  
			</div>

		</div>
	</div>
<?php endif; ?>