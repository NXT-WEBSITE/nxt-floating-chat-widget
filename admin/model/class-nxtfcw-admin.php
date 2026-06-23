<?php
/**
 * Administration controller.
 *
 * @package NXTFCW
 */

defined( 'ABSPATH' ) || exit;

/** Coordinates menus, assets, form handling, and view data. */
final class NXTFCW_Admin {
	/** Register admin hooks. */
	public static function init(): void {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_post_nxtfcw_save_settings', array( __CLASS__, 'save' ) );
		add_action( 'admin_post_nxtfcw_reset_clicks', array( __CLASS__, 'reset_clicks' ) );
	}

	/** Register the top-level menu beside NXT Cloud Chat. */
	public static function menu(): void {
		add_menu_page(
			__( 'NXT Floating Chat', 'nxt-floating-chat-widget' ),
			__( 'NXT Floating Chat', 'nxt-floating-chat-widget' ),
			'manage_options',
			'nxtfcw-settings',
			array( __CLASS__, 'render' ),
			'dashicons-format-chat',
			57
		);
	}

	/**
	 * Load page-scoped admin assets.
	 *
	 * @param string $hook_suffix Current administration page hook.
	 */
	public static function assets( string $hook_suffix ): void {
		if ( 'toplevel_page_nxtfcw-settings' !== $hook_suffix ) {
			return;
		}
		wp_enqueue_style( 'nxtfcw-admin', NXTFCW_URL . 'admin/assets/css/settings.css', array(), NXTFCW_VERSION );
		wp_enqueue_script( 'nxtfcw-admin', NXTFCW_URL . 'admin/assets/js/settings.js', array(), NXTFCW_VERSION, true );
	}

	/** Save settings after capability and nonce verification. */
	public static function save(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to update these settings.', 'nxt-floating-chat-widget' ), 403 );
		}
		check_admin_referer( 'nxtfcw_save_settings', 'nxtfcw_nonce' );
		$input = isset( $_POST['nxtfcw_options'] ) ? map_deep( wp_unslash( $_POST['nxtfcw_options'] ), 'sanitize_text_field' ) : array();
		$saved = NXTFCW_Settings_DAO::save( $input );
		$url   = add_query_arg( 'nxtfcw-updated', $saved ? '1' : '0', admin_url( 'admin.php?page=nxtfcw-settings' ) );
		wp_safe_redirect( $url );
		exit;
	}

	/** Reset the aggregate click count after authorization. */
	public static function reset_clicks(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to reset this counter.', 'nxt-floating-chat-widget' ), 403 );
		}
		check_admin_referer( 'nxtfcw_reset_clicks', 'nxtfcw_reset_nonce' );
		$reset = NXTFCW_Settings_DAO::reset_clicks();
		$url   = add_query_arg( 'nxtfcw-reset', $reset ? '1' : '0', admin_url( 'admin.php?page=nxtfcw-settings' ) );
		wp_safe_redirect( $url );
		exit;
	}

	/** Render the settings view. */
	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access these settings.', 'nxt-floating-chat-widget' ), 403 );
		}
		$nxtfcw_settings       = NXTFCW_Settings_DAO::get();
		$nxtfcw_profiles       = NXTFCW_Cloud_Chat::profiles();
		$nxtfcw_cloud_action   = NXTFCW_Cloud_Chat::action();
		$nxtfcw_cloud_active   = NXTFCW_Cloud_Chat::plugin_active();
		$nxtfcw_cloud_api      = NXTFCW_Cloud_Chat::api_available();
		$nxtfcw_selected_key   = NXTFCW_Cloud_Chat::selected_key( $nxtfcw_settings );
		$nxtfcw_resolved_phone = NXTFCW_Cloud_Chat::resolve_phone( $nxtfcw_settings );
		$nxtfcw_clicks         = NXTFCW_Settings_DAO::clicks();
		require NXTFCW_DIR . 'admin/pages/settings-view.php';
	}
}
