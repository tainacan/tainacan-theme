<?php
/**
 * Menu walker of the site header.
 *
 * The markup is the one WordPress writes (menu-item, menu-item-has-children,
 * current-menu-item, sub-menu); each item with a submenu also gets a button
 * that opens it, with aria-expanded and aria-controls, for touch screens and
 * keyboards. assets/js/nav.js answers the button.
 *
 * @package tainacan-interface
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Tainacan_Interface_Nav_Walker' ) ) {
	/**
	 * Walker_Nav_Menu with a button for each submenu.
	 */
	class Tainacan_Interface_Nav_Walker extends Walker_Nav_Menu {

		/**
		 * IDs of the items whose submenu is being written.
		 *
		 * @var int[]
		 */
		private $parents = array();

		/**
		 * Starts an item; an item with children gets its toggle button.
		 *
		 * @param string   $output            Used to append additional content (passed by reference).
		 * @param WP_Post  $data_object       Menu item data object.
		 * @param int      $depth             Depth of menu item.
		 * @param stdClass $args              An object of wp_nav_menu() arguments.
		 * @param int      $current_object_id Optional. ID of the current menu item.
		 */
		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			parent::start_el( $output, $data_object, $depth, $args, $current_object_id );

			$classes = is_array( $data_object->classes ) ? $data_object->classes : array();
			if ( ! in_array( 'menu-item-has-children', $classes, true ) ) {
				return;
			}
			$id              = (int) $data_object->ID;
			$this->parents[] = $id;
			$output         .= sprintf(
				'<button type="button" class="tt2-submenu-toggle" aria-expanded="false" aria-controls="tt2-submenu-%1$d" data-tt2-toggle="submenu"><span class="screen-reader-text">%2$s</span></button>',
				$id,
				/* translators: %s: title of the menu item that has a submenu. */
				esc_html( sprintf( __( 'Submenu of %s', 'tainacan-interface' ), wp_strip_all_tags( $data_object->title ) ) )
			);
		}

		/**
		 * Starts a submenu, with the id its button points to.
		 *
		 * @param string   $output Used to append additional content (passed by reference).
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$parent  = end( $this->parents );
			$output .= sprintf( '<ul class="sub-menu"%s>', $parent ? ' id="tt2-submenu-' . (int) $parent . '"' : '' );
		}

		/**
		 * Ends a submenu.
		 *
		 * @param string   $output Used to append additional content (passed by reference).
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			array_pop( $this->parents );
			$output .= '</ul>';
		}

		/**
		 * Without a menu in the location: a link to the menu screen, for who can edit it.
		 *
		 * @param array $args Arguments of wp_nav_menu().
		 * @return string|void
		 */
		public static function fallback( $args ) {
			if ( ! current_user_can( 'edit_theme_options' ) ) {
				return;
			}
			$html = sprintf(
				'<div id="%1$s" class="%2$s"><ul class="%3$s"><li class="menu-item"><a href="%4$s">%5$s</a></li></ul></div>',
				esc_attr( (string) $args['container_id'] ),
				esc_attr( (string) $args['container_class'] ),
				esc_attr( (string) $args['menu_class'] ),
				esc_url( admin_url( 'nav-menus.php' ) ),
				esc_html__( 'Add a menu', 'tainacan-interface' )
			);
			if ( ! empty( $args['echo'] ) ) {
				echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part is escaped in the sprintf() above.
				return;
			}
			return $html;
		}
	}
}
