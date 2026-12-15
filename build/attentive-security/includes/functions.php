<?php
/**
 * Shared helpers.
 *
 * @package AttentiveSecurity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Saved settings with defaults filled in.
 *
 * Versions before 1.4.0 stored only the boxes that were ticked (as "true") and
 * left the others out, so a missing key means "off".
 *
 * @return array{hide_version:bool,admin_redirect:bool,redirect_page:string}
 */
function attwsp_settings() {
	$saved = get_option( ATTWSP_OPTION, array() );
	$saved = is_array( $saved ) ? $saved : array();

	return array(
		'hide_version'   => ! empty( $saved['hidewpv_active'] ),
		'admin_redirect' => ! empty( $saved['homeredirect_active'] ),
		'redirect_page'  => isset( $saved['otherpageredirect'] ) ? trim( (string) $saved['otherpageredirect'], "/ \t" ) : '',
	);
}

/**
 * Where logged-out visitors who open /wp-admin are sent.
 *
 * @return string
 */
function attwsp_redirect_url() {
	$slug = attwsp_settings()['redirect_page'];
	return '' === $slug ? home_url( '/' ) : home_url( user_trailingslashit( $slug ) );
}
