<?php
/**
 * Site name and search description.
 *
 * EPIF is the parent name; EPIF Services is the hauling and cleanout business this site is for.
 * These filters only replace WordPress's default tagline and the old spellings of the name, so
 * anything else saved in Settings → General or EPIF Business Info still wins.
 *
 * @package EPIF_Core
 */

defined( 'ABSPATH' ) || exit;

function epif_site_name( $name ) {
	$old = array( '', 'epifservices', 'epif junk removal' );
	return in_array( strtolower( trim( (string) $name ) ), $old, true ) ? 'EPIF Services' : $name;
}
add_filter( 'option_blogname', 'epif_site_name' );

function epif_site_description( $description ) {
	$default = array( '', 'my wordpress blog', 'just another wordpress site' );
	return in_array( strtolower( trim( (string) $description ) ), $default, true )
		? 'Estate, apartment and property cleanouts in Carroll County, MD. Book a free walkthrough.'
		: $description;
}
add_filter( 'option_blogdescription', 'epif_site_description' );

add_filter(
	'option_epif_business',
	static function ( $saved ) {
		if ( is_array( $saved ) && ! empty( $saved['brand'] ) ) {
			$saved['brand'] = epif_site_name( $saved['brand'] );
		}
		return $saved;
	}
);
