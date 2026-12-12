<?php
/**
 * Theme header: document head, skip link, site header and navigation.
 *
 * @package tainacan-interface
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
		<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

	<?php
	if ( function_exists( 'wp_body_open' ) ) {
		wp_body_open();
	} else {
		do_action( 'wp_body_open' );
	}
	?>
	<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'tainacan-interface' ); ?></a>
	<?php

	if ( ! get_theme_mod( 'tainacan_use_block_template_parts_on_header', false ) ) :
		?>
	<header class="tt2-header">
		<div class="tt2-header__inner" id="topNavbar">
			<?php echo wp_kses_post( (string) tainacan_get_logo() ); ?>

			<div class="tt2-header__box">
			<?php if ( has_nav_menu( 'navMenubelowHeader' ) ) : ?>
				<nav class="tt2-header__nav" aria-label="<?php esc_attr_e( 'Main menu', 'tainacan-interface' ); ?>">
					<button class="tt2-header__toggle tt2-icon-button" type="button" data-tt2-toggle="panel" aria-controls="menubelowHeader" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open navigation menu', 'tainacan-interface' ); ?>">
						<span class="tainacan-icon tainacan-icon-menu" aria-hidden="true"></span>
						<span class="tainacan-icon tainacan-icon-close" aria-hidden="true"></span>
					</button>
					<?php
					wp_nav_menu(
						array(
							'theme_location'  => 'navMenubelowHeader',
							'container'       => 'div',
							'container_class' => 'tt2-header__panel',
							'container_id'    => 'menubelowHeader',
							'menu_class'      => 'tt2-menu',
							'fallback_cb'     => 'Tainacan_Interface_Nav_Walker::fallback',
							'walker'          => new Tainacan_Interface_Nav_Walker(),
						)
					);
					?>
				</nav>
			<?php endif; ?>

				<div class="tt2-header__tools">
				<?php
				tainacan_interface_the_social_links( 'header' );
				$tainacan_interface_button = tainacan_interface_opt( 'header_button_label' );
				$tainacan_interface_target = tainacan_interface_opt( 'header_button_url' );
				if ( '' !== $tainacan_interface_button && '' !== $tainacan_interface_target ) {
					echo '<a class="tt2-header-button wp-element-button" href="' . esc_url( $tainacan_interface_target ) . '">' . esc_html( $tainacan_interface_button ) . '</a>';
				}
				?>

				<?php if ( ! get_theme_mod( 'tainacan_hide_search_input', false ) ) : ?>
					<div class="tt2-header__search">
						<button class="tt2-header__search-toggle tt2-icon-button" type="button" data-tt2-toggle="panel" aria-controls="tt2-header-search" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'tainacan-interface' ); ?>">
							<span class="tainacan-icon tainacan-icon-search" aria-hidden="true"></span>
							<span class="tainacan-icon tainacan-icon-close" aria-hidden="true"></span>
						</button>
						<div class="tt2-header__search-panel" id="tt2-header-search">
							<?php get_search_form(); ?>
						</div>
					</div>
				<?php endif; ?>
				</div>
			</div>
		</div>
	</header>
		<?php if ( tainacan_interface_opt( 'header_band' ) ) : ?>
			<div class="tt2-band tt2-site-band" aria-hidden="true"></div>
		<?php endif; ?>

		<?php
	else :
		block_template_part( 'header' );
endif;
	?>

	<div id="main-content" tabindex="-1"></div>

	<?php if ( tainacan_interface_opt( 'back_top' ) ) : ?>
	<a href="#" id="return-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'tainacan-interface' ); ?>"><i class="tainacan-icon tainacan-icon-arrowup"></i></a>
	<?php endif; ?>

	<?php if ( ! is_page_template( 'page-templates/landing.php' ) ) : ?>
		<?php echo wp_kses_post( tainacan_interface_the_breadcrumb() ); ?>
	<?php endif; ?>