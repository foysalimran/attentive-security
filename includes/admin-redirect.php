<?php
/**
 * Send logged-out visitors who open /wp-admin to the home page or a chosen page.
 *
 * Versions before 1.4.0 changed wp_login_url() everywhere instead. That also
 * sent every "Log in" link and WordPress's "session expired" login window to
 * the home page, so it could look as if nobody could log in. Now only /wp-admin
 * is redirected; the login page (wp-login.php) works as usual.
 *
 * @package AttentiveSecurity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Redirect before WordPress sends the visitor to the login page.
 *
 * Runs on init: wp-admin/admin.php calls auth_redirect() before admin_init.
 */
function attwsp_maybe_redirect_admin() {
	if ( ! is_admin() || ! attwsp_settings()['admin_redirect'] || is_user_logged_in() ) {
		return;
	}
	// Front-end features use admin-ajax.php and admin-post.php without being logged in.
	if ( wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	global $pagenow;
	if ( in_array( $pagenow, array( 'admin-ajax.php', 'admin-post.php' ), true ) ) {
		return;
	}
	if ( ( defined( 'WP_CLI' ) && WP_CLI ) || ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) ) {
		return;
	}

	wp_safe_redirect( attwsp_redirect_url() );
	exit;
}
add_action( 'init', 'attwsp_maybe_redirect_admin', 0 );
