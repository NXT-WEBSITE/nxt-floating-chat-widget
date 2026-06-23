<?php
/**
 * NXT Cloud Chat runtime integration.
 *
 * @package NXTFCW
 */

defined( 'ABSPATH' ) || exit;

/** Uses only NXT Cloud Chat's published runtime wrappers. */
final class NXTFCW_Cloud_Chat {
	/** Cloud Chat plugin basename. */
	private const BASENAME = 'nxt-cloud-chat/nxt-cloud-chat.php';

	/** Whether the credential-free profile API is loaded. */
	public static function api_available(): bool {
		return function_exists( 'nxtcc_list_tenant_profiles' ) && function_exists( 'nxtcc_get_tenant_profile' );
	}

	/** Whether Cloud Chat is active for this site or network. */
	public static function plugin_active(): bool {
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		return is_plugin_active( self::BASENAME ) || is_plugin_active_for_network( self::BASENAME );
	}

	/**
	 * List safe tenant profiles.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function profiles(): array {
		if ( ! self::api_available() ) {
			return array();
		}
		$profiles = nxtcc_list_tenant_profiles();
		return is_array( $profiles ) ? array_slice( $profiles, 0, 500 ) : array();
	}

	/**
	 * Create an opaque profile selector key.
	 *
	 * @param array<string, string> $profile Tenant profile.
	 */
	public static function profile_key( array $profile ): string {
		return hash( 'sha256', (string) ( $profile['user_mailid'] ?? '' ) . '|' . (string) ( $profile['business_account_id'] ?? '' ) . '|' . (string) ( $profile['phone_number_id'] ?? '' ) );
	}

	/**
	 * Resolve a selector key to an allowlisted profile.
	 *
	 * @param string $key Profile selector key.
	 * @return array<string, string>|false
	 */
	public static function find_profile( string $key ) {
		foreach ( self::profiles() as $profile ) {
			if ( is_array( $profile ) && hash_equals( self::profile_key( $profile ), $key ) ) {
				return $profile;
			}
		}
		return false;
	}

	/**
	 * Resolve the selected source to a digits-only number.
	 *
	 * @param array<string, int|string> $settings Plugin settings.
	 */
	public static function resolve_phone( array $settings ): string {
		if ( 'nxt-cloud-chat' !== (string) $settings['phone_source'] ) {
			$phone = preg_replace( '/\D+/', '', (string) $settings['phone'] );
			return is_string( $phone ) ? substr( $phone, 0, 15 ) : '';
		}
		if ( ! self::api_available() ) {
			return '';
		}
		$profile = nxtcc_get_tenant_profile( (string) $settings['tenant_user_mailid'], (string) $settings['tenant_business_account_id'], (string) $settings['tenant_phone_number_id'] );
		$phone   = is_array( $profile ) ? preg_replace( '/\D+/', '', (string) ( $profile['phone_number'] ?? '' ) ) : '';
		return is_string( $phone ) ? substr( $phone, 0, 15 ) : '';
	}

	/**
	 * Return the current selected profile key.
	 *
	 * @param array<string, int|string> $settings Plugin settings.
	 */
	public static function selected_key( array $settings ): string {
		return self::profile_key(
			array(
				'user_mailid'         => (string) $settings['tenant_user_mailid'],
				'business_account_id' => (string) $settings['tenant_business_account_id'],
				'phone_number_id'     => (string) $settings['tenant_phone_number_id'],
			)
		);
	}

	/**
	 * Return the relevant native WordPress plugin action.
	 *
	 * @return array{status:string,url:string}
	 */
	public static function action(): array {
		if ( self::api_available() ) {
			return array(
				'status' => 'active',
				'url'    => admin_url( 'admin.php?page=nxtcc-settings' ),
			);
		}
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		if ( array_key_exists( self::BASENAME, get_plugins() ) ) {
			if ( self::plugin_active() ) {
				return array(
					'status' => 'unsupported',
					'url'    => '',
				);
			}
			return array(
				'status' => 'inactive',
				'url'    => wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( self::BASENAME ) ), 'activate-plugin_' . self::BASENAME ),
			);
		}
		return array(
			'status' => 'missing',
			'url'    => wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=nxt-cloud-chat' ), 'install-plugin_nxt-cloud-chat' ),
		);
	}
}
