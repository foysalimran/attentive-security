<?php
/**
 * Plugin Name:       Attentive Security – Hide Version & Redirect Admin
 * Plugin URI:        https://wordpress.org/plugins/attentive-security/
 * Description:       Hides your WordPress version from the page source, feeds and file URLs, and sends logged-out visitors who open /wp-admin to your home page or a page you choose.
 * Version:           1.4.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            ThemeAtelier
 * Author URI:        https://themeatelier.net/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       attentive-security
 * Domain Path:       /languages
 *
 * @package AttentiveSecurity
 */

defined( 'ABSPATH' ) || exit;

define( 'ATTWSP_VERSION', '1.4.0' );
define( 'ATTWSP_FILE', __FILE__ );

// The option name is kept from earlier versions so saved settings carry over.
define( 'ATTWSP_OPTION', 'attwsp_option_name' );

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/hide-version.php';
require_once __DIR__ . '/includes/admin-redirect.php';

if ( is_admin() ) {
	require_once __DIR__ . '/includes/settings.php';
}
