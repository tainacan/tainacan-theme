<?php
/**
 * Layout of the metadata sections of the item page, per collection: the
 * setting of 2.x (tabs, collapses, accordion) and the panels of the new
 * design, kept as one choice. Read by the item page; written by the panel of
 * the collection form and by the migration of older sites.
 *
 * @package tainacan-interface
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta of the combined setting of the metadata sections.
 */
const TAINACAN_INTERFACE_SECTIONS_META = 'tainacan_interface_sections';

/**
 * Layout of the metadata sections of a collection, from the closed list.
 *
 * @param int $collection_id Collection ID.
 * @return string default|tabs|collapses|accordion
 */
function tainacan_interface_section_layout( $collection_id ) {
	$layout = get_post_meta( (int) $collection_id, 'tainacan_interface_section_layout', true );
	return in_array( $layout, array( 'tabs', 'collapses', 'accordion' ), true ) ? $layout : 'default';
}

/**
 * Choices of the combined setting of the metadata sections: the layout of 2.x
 * and which panels start open, as one list.
 *
 * @return array<string, array{0: string, 1: string, 2: string|null}> value => (label, layout, open panels).
 */
function tainacan_interface_sections_choices() {
	return array(
		'open-first' => array( __( 'Panels, the first one open', 'tainacan-interface' ), 'default', 'first' ),
		'open-all'   => array( __( 'Panels, all open', 'tainacan-interface' ), 'default', 'all' ),
		'closed'     => array( __( 'Panels, all closed', 'tainacan-interface' ), 'default', 'none' ),
		'tabs'       => array( __( 'Tabs', 'tainacan-interface' ), 'tabs', null ),
		'accordion'  => array( __( 'Accordion, one at a time', 'tainacan-interface' ), 'accordion', null ),
	);
}

/**
 * Combined value of the metadata sections from the two settings it replaces.
 *
 * @param string $layout Layout of 2.x (default, tabs, collapses, accordion; empty for none).
 * @param string $open   Open panels (first, all, none; empty for the site's).
 * @return string Empty for "as the site".
 */
function tainacan_interface_sections_value( $layout, $open ) {
	if ( in_array( $layout, array( 'tabs', 'accordion' ), true ) ) {
		return $layout;
	}
	if ( 'collapses' === $layout ) {
		return 'open-first';
	}
	$by_open = array(
		'first' => 'open-first',
		'all'   => 'open-all',
		'none'  => 'closed',
	);
	return isset( $by_open[ $open ] ) ? $by_open[ $open ] : '';
}

/**
 * Writes the combined setting of the metadata sections and the two it stands for.
 *
 * @param int    $collection_id Collection ID.
 * @param string $value         Combined value; empty for "as the site".
 */
function tainacan_interface_sections_save( $collection_id, $value ) {
	$choices = tainacan_interface_sections_choices();
	if ( ! isset( $choices[ $value ] ) ) {
		delete_post_meta( $collection_id, TAINACAN_INTERFACE_SECTIONS_META );
		delete_post_meta( $collection_id, 'tainacan_interface_section_layout' );
		delete_post_meta( $collection_id, 'tainacan_interface_opt_item_sections' );
		return;
	}
	update_post_meta( $collection_id, TAINACAN_INTERFACE_SECTIONS_META, $value );
	update_post_meta( $collection_id, 'tainacan_interface_section_layout', $choices[ $value ][1] );
	if ( null === $choices[ $value ][2] ) {
		delete_post_meta( $collection_id, 'tainacan_interface_opt_item_sections' );
	} else {
		update_post_meta( $collection_id, 'tainacan_interface_opt_item_sections', $choices[ $value ][2] );
	}
}

/**
 * Migration step 3: collections that set their metadata sections in either of
 * the two former settings get the combined one. The 2.x "collapses" layout
 * becomes panels with the first one open, which is what it showed.
 *
 * @return bool False when Tainacan is not active: the step waits for it.
 */
function tainacan_interface_migrate_sections() {
	if ( ! post_type_exists( 'tainacan-collection' ) ) {
		return false;
	}
	$ids = get_posts(
		array(
			'post_type'        => 'tainacan-collection',
			'post_status'      => 'any',
			'numberposts'      => -1, // tnc-check-ignore TNC-P01: only the IDs of the collections that set the sections, once per site on update.
			'fields'           => 'ids',
			'suppress_filters' => false,
			// One pass on update, over the collections only.
			'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- runs once per site, on update, over the collections (a few hundred posts at most).
				'relation' => 'OR',
				array( 'key' => 'tainacan_interface_section_layout' ),
				array( 'key' => 'tainacan_interface_opt_item_sections' ),
			),
		)
	);
	foreach ( $ids as $id ) {
		$value = tainacan_interface_sections_value(
			(string) get_post_meta( $id, 'tainacan_interface_section_layout', true ),
			(string) get_post_meta( $id, 'tainacan_interface_opt_item_sections', true )
		);
		tainacan_interface_sections_save( (int) $id, $value );
	}
	return true;
}
