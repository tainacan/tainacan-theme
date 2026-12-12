<?php
/**
 * Front-end scripts and styles of the theme.
 *
 * No file comes from another server: the Roboto of the original theme came
 * from Google Fonts, which sends every visitor's IP address to Google. The
 * theme ships Roboto (latin subset, Apache 2.0) in assets/fonts/roboto, declared
 * as fontFace in theme.json.
 *
 * @package tainacan-interface
 */

if ( ! function_exists( 'tainacan_enqueues' ) ) {
	/**
	 * Includes the scripts and styles needed by the theme front end.
	 */
	function tainacan_enqueues() {
		$uri = get_template_directory_uri();

		// The Google Fonts handle of 2.x, empty: a child stylesheet that depends on it still prints.
		wp_register_style( 'RobotoFonts', false, array(), TAINACAN_INTERFACE_VERSION );

		/**
		 * Tainacan Interface theme
		 */
		// Handles of the jQuery scripts of 2.x, empty: a child script that depends on
		// them still loads, with jQuery, which it brings by depending on them.
		wp_register_script( 'tainacan_tainacanJS', false, array( 'jquery' ), TAINACAN_INTERFACE_VERSION, true );
		wp_register_script( 'tainacan_tainacanTruncate', false, array( 'jquery' ), TAINACAN_INTERFACE_VERSION, true );

		// The parent's stylesheet, minified unless debugging. A child theme's own
		// style.css comes after it, in inc/child-theme.php.
		$style_uri     = $uri . '/style.css';
		$minified_path = get_template_directory() . '/style.min.css';

		if ( ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) && file_exists( $minified_path ) ) {
			$style_uri = $uri . '/style.min.css';
		}

		wp_register_style( 'tainacan_tainacanStyle', $style_uri, array( 'tainacan-interface-base' ), TAINACAN_INTERFACE_VERSION );
		wp_enqueue_style( 'tainacan_tainacanStyle' );
		if ( defined( 'TAINACAN_VERSION' ) && class_exists( '\Tainacan\Theme_Helper' ) ) {
			$settings = array(
				'theme_items_list_url'      => esc_url_raw( home_url( \Tainacan\Theme_Helper::get_instance()->get_items_list_slug() ) ),
				'theme_collection_list_url' => get_post_type_archive_link( 'tainacan-collection' ),
				'theme_taxonomy_list_url'   => get_post_type_archive_link( 'tainacan-taxonomy' ),
				'site_url'                  => home_url( '/' ),
			);
			wp_register_script( 'tainacan_searchBarRedirect', $uri . '/assets/js/search-bar-redirect.js', array(), TAINACAN_INTERFACE_VERSION, false );
			wp_enqueue_script( 'tainacan_searchBarRedirect' );
			wp_localize_script( 'tainacan_searchBarRedirect', 'tainacan_search_info', $settings );
		}

		wp_enqueue_script( 'tainacan_copyLink', $uri . '/assets/js/copy-link.js', array(), TAINACAN_INTERFACE_VERSION, false );
		wp_localize_script(
			'tainacan_copyLink',
			'tainacan_copyLinkVars',
			array(
				'linkCopied' => __( 'Copied! Link copied to clipboard.', 'tainacan-interface' ),
			)
		);

		// Tainacan Icons.
		wp_enqueue_style( 'TainacanIconsFont', $uri . '/assets/fonts/tainacan-icons-font/css/tainacanicons.min.css', array(), TAINACAN_INTERFACE_VERSION );

		/**
		 * Comments
		 */
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'tainacan_enqueues' );

/**
 * Element defaults and layout of the templates (assets/css/base.css), and the
 * menu and search toggles of the header (assets/js/nav.js). Outside
 * tainacan_enqueues(), which a child theme may replace: the header works and
 * the page keeps its layout either way.
 */
function tainacan_interface_enqueue_base() {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'tainacan-interface-base', $uri . '/assets/css/base.css', array(), TAINACAN_INTERFACE_VERSION );
	wp_enqueue_script( 'tainacan-interface-nav', $uri . '/assets/js/nav.js', array(), TAINACAN_INTERFACE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'tainacan_interface_enqueue_base', 5 );
