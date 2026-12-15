<?php
/**
 * Hide the WordPress version.
 *
 * @package AttentiveSecurity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hook in when the setting is on.
 */
function attwsp_hide_version_init() {
	if ( ! attwsp_settings()['hide_version'] ) {
		return;
	}
	// <meta name="generator"> in the page head.
	remove_action( 'wp_head', 'wp_generator' );
	// Generator tags in RSS/Atom feeds and elsewhere.
	add_filter( 'the_generator', '__return_empty_string' );
	// ?ver=6.x.x on script and style URLs.
	add_filter( 'script_loader_src', 'attwsp_replace_version_string', 9999 );
	add_filter( 'style_loader_src', 'attwsp_replace_version_string', 9999 );
}
add_action( 'init', 'attwsp_hide_version_init' );

/**
 * Replace a ?ver= that equals the WordPress version.
 *
 * The version number is swapped for a short hash instead of being removed, so
 * browsers still load fresh files after a WordPress update.
 *
 * @param string|false $src Asset URL.
 * @return string|false
 */
function attwsp_replace_version_string( $src ) {
	if ( ! is_string( $src ) || false === strpos( $src, 'ver=' ) ) {
		return $src;
	}
	$query = wp_parse_url( $src, PHP_URL_QUERY );
	if ( ! is_string( $query ) || '' === $query ) {
		return $src;
	}
	parse_str( $query, $args );

	$wp_version = get_bloginfo( 'version' );
	if ( isset( $args['ver'] ) && $args['ver'] === $wp_version ) {
		$hash = substr( wp_hash( 'attwsp-ver-' . $wp_version ), 0, 8 );
		$src  = add_query_arg( 'ver', $hash, $src );
	}
	return $src;
}
