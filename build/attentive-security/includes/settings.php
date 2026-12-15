<?php
/**
 * Settings → Attentive Security.
 *
 * @package AttentiveSecurity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings screen.
 */
class ATTWSP_Settings {

	// Kept from earlier versions so bookmarks keep working.
	const PAGE  = 'attwsp-setting-admin';
	const GROUP = 'attwsp_option_group';

	/**
	 * Hook in.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( ATTWSP_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Settings page URL.
	 *
	 * @return string
	 */
	public static function url() {
		return admin_url( 'options-general.php?page=' . self::PAGE );
	}

	/**
	 * "Settings" link on the Plugins screen.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Settings', 'attentive-security' ) . '</a>' );
		return $links;
	}

	/**
	 * Menu item.
	 */
	public static function menu() {
		add_options_page(
			__( 'Attentive Security', 'attentive-security' ),
			__( 'Attentive Security', 'attentive-security' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Register the setting and its fields.
	 */
	public static function register() {
		register_setting(
			self::GROUP,
			ATTWSP_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => array(),
			)
		);

		add_settings_section( 'attwsp_version', __( 'WordPress version', 'attentive-security' ), '__return_false', self::PAGE );
		add_settings_field( 'hidewpv_active', __( 'Hide the WordPress version', 'attentive-security' ), array( __CLASS__, 'field_hide_version' ), self::PAGE, 'attwsp_version', array( 'label_for' => 'attwsp-hide-version' ) );

		add_settings_section( 'attwsp_admin', __( 'wp-admin', 'attentive-security' ), '__return_false', self::PAGE );
		add_settings_field( 'homeredirect_active', __( 'Redirect wp-admin', 'attentive-security' ), array( __CLASS__, 'field_redirect' ), self::PAGE, 'attwsp_admin', array( 'label_for' => 'attwsp-redirect' ) );
		add_settings_field( 'otherpageredirect', __( 'Send visitors to', 'attentive-security' ), array( __CLASS__, 'field_page' ), self::PAGE, 'attwsp_admin', array( 'label_for' => 'attwsp-redirect-page' ) );
	}

	/**
	 * Sanitize the settings.
	 *
	 * @param mixed $input Submitted values.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = array();

		if ( ! empty( $input['hidewpv_active'] ) ) {
			$clean['hidewpv_active'] = '1';
		}
		if ( ! empty( $input['homeredirect_active'] ) ) {
			$clean['homeredirect_active'] = '1';
		}
		if ( isset( $input['otherpageredirect'] ) ) {
			// A path on this site such as "about" or "help/contact"; never another site.
			$path = trim( sanitize_text_field( wp_unslash( $input['otherpageredirect'] ) ), "/ \t" );
			if ( '' !== $path && ( false !== strpos( $path, '://' ) || 0 === strpos( $path, '//' ) ) ) {
				add_settings_error( ATTWSP_OPTION, 'attwsp-page', __( 'Choose a page on this site.', 'attentive-security' ) );
				$path = '';
			}
			$clean['otherpageredirect'] = $path;
		}
		return $clean;
	}

	/**
	 * Hide version checkbox.
	 */
	public static function field_hide_version() {
		$on = attwsp_settings()['hide_version'];
		printf(
			'<label><input type="checkbox" id="attwsp-hide-version" name="%1$s[hidewpv_active]" value="1" %2$s /> %3$s</label>',
			esc_attr( ATTWSP_OPTION ),
			checked( $on, true, false ),
			esc_html__( 'On', 'attentive-security' )
		);
		echo '<p class="description">' . esc_html__( 'Removes the version from the page source (the generator tag), from RSS feeds and from the ?ver= of WordPress script and style files. Those files get a short code instead, so browsers still load fresh copies after an update.', 'attentive-security' ) . '</p>';
	}

	/**
	 * Redirect checkbox.
	 */
	public static function field_redirect() {
		$on = attwsp_settings()['admin_redirect'];
		printf(
			'<label><input type="checkbox" id="attwsp-redirect" name="%1$s[homeredirect_active]" value="1" %2$s /> %3$s</label>',
			esc_attr( ATTWSP_OPTION ),
			checked( $on, true, false ),
			esc_html__( 'On', 'attentive-security' )
		);
		echo '<p class="description">' . esc_html__( 'Visitors who are not logged in and open /wp-admin are sent to the page below instead of the login form. Logged-in users are not affected.', 'attentive-security' ) . '</p>';
	}

	/**
	 * Redirect target: a page of the site.
	 */
	public static function field_page() {
		$current = attwsp_settings()['redirect_page'];
		$pages   = get_pages(
			array(
				'post_status' => 'publish',
				'sort_column' => 'menu_order,post_title',
			)
		);

		$options = array( '' => __( 'Home page', 'attentive-security' ) );
		foreach ( $pages as $page ) {
			$options[ get_page_uri( $page ) ] = $page->post_title ? $page->post_title : sprintf( /* translators: %d: page ID. */ __( '(no title) #%d', 'attentive-security' ), $page->ID );
		}
		// A path saved by an earlier version that is not a published page.
		if ( '' !== $current && ! isset( $options[ $current ] ) ) {
			/* translators: %s: page path. */
			$options[ $current ] = sprintf( __( '/%s (saved earlier)', 'attentive-security' ), $current );
		}

		printf( '<select id="attwsp-redirect-page" name="%s[otherpageredirect]">', esc_attr( ATTWSP_OPTION ) );
		foreach ( $options as $value => $label ) {
			printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $value ), selected( (string) $value, $current, false ), esc_html( $label ) );
		}
		echo '</select>';
		echo '<p class="description">' . esc_html__( 'Currently:', 'attentive-security' ) . ' <code>' . esc_html( attwsp_redirect_url() ) . '</code></p>';
	}

	/**
	 * Page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$login = wp_login_url();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Attentive Security', 'attentive-security' ); ?></h1>
			<?php if ( attwsp_settings()['admin_redirect'] ) : ?>
				<div class="notice notice-info inline">
					<p>
						<?php
						printf(
							/* translators: %s: login page URL. */
							esc_html__( 'Your login page still works as usual. Log in at %s and bookmark it.', 'attentive-security' ),
							'<a href="' . esc_url( $login ) . '"><code>' . esc_html( $login ) . '</code></a>'
						);
						?>
					</p>
				</div>
			<?php endif; ?>
			<form method="post" action="options.php">
				<?php
				settings_fields( self::GROUP );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}

ATTWSP_Settings::init();
