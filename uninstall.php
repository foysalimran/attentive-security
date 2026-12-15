<?php
/**
 * Remove the plugin's settings when it is deleted.
 *
 * @package AttentiveSecurity
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'attwsp_option_name' );
