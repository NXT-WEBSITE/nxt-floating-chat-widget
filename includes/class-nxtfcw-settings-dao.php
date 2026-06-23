<?php
/**
 * Plugin settings data access.
 *
 * @package NXTFCW
 */

defined( 'ABSPATH' ) || exit;

/** Encapsulates all NXT Floating Chat option access. */
final class NXTFCW_Settings_DAO {

	/** Option name. */
	private const OPTION_NAME = 'nxtfcw_options';

	/**
	 * Return default settings.
	 *
	 * @return array<string, int|string>
	 */
	public static function defaults(): array {
		return array(
			'phone_source'               => 'custom',
			'phone'                      => '',
			'tenant_user_mailid'         => '',
			'tenant_business_account_id' => '',
			'tenant_phone_number_id'     => '',
			'message'                    => __( 'Hello! I need assistance.', 'nxt-floating-chat-widget' ),
			'position'                   => 'bottom-right',
			'glow'                       => 0,
			'size'                       => 'medium',
			'tracking'                   => 0,
		);
	}

	/**
	 * Read settings with defaults.
	 *
	 * @return array<string, int|string>
	 */
	public static function get(): array {
		$value = get_option( self::OPTION_NAME, array() );
		return wp_parse_args( is_array( $value ) ? $value : array(), self::defaults() );
	}

	/**
	 * Sanitize and persist submitted settings.
	 *
	 * @param mixed $input Submitted settings.
	 * @return bool
	 */
	public static function save( $input ): bool {
		if ( ! is_array( $input ) ) {
			return false;
		}

		$current                = self::get();
		$output                 = self::defaults();
		$source                 = isset( $input['phone_source'] ) ? sanitize_key( (string) $input['phone_source'] ) : 'custom';
		$output['phone_source'] = in_array( $source, array( 'custom', 'nxt-cloud-chat' ), true ) ? $source : 'custom';

		$phone           = preg_replace( '/\D+/', '', (string) ( $input['phone'] ?? '' ) );
		$output['phone'] = is_string( $phone ) ? substr( $phone, 0, 15 ) : '';

		$profile_key = sanitize_text_field( (string) ( $input['cloud_chat_profile'] ?? '' ) );
		$profile     = NXTFCW_Cloud_Chat::find_profile( $profile_key );
		if ( is_array( $profile ) ) {
			$output['tenant_user_mailid']         = sanitize_email( (string) $profile['user_mailid'] );
			$output['tenant_business_account_id'] = sanitize_text_field( (string) $profile['business_account_id'] );
			$output['tenant_phone_number_id']     = sanitize_text_field( (string) $profile['phone_number_id'] );
		} elseif ( 'nxt-cloud-chat' === $output['phone_source'] ) {
			$output['tenant_user_mailid']         = (string) $current['tenant_user_mailid'];
			$output['tenant_business_account_id'] = (string) $current['tenant_business_account_id'];
			$output['tenant_phone_number_id']     = (string) $current['tenant_phone_number_id'];
		}

		$output['message']  = sanitize_text_field( (string) ( $input['message'] ?? '' ) );
		$position           = sanitize_key( (string) ( $input['position'] ?? '' ) );
		$output['position'] = in_array( $position, array( 'bottom-right', 'bottom-left', 'top-right', 'top-left' ), true ) ? $position : 'bottom-right';
		$output['glow']     = empty( $input['glow'] ) ? 0 : 1;
		$size               = sanitize_key( (string) ( $input['size'] ?? '' ) );
		$output['size']     = in_array( $size, array( 'small', 'medium', 'large' ), true ) ? $size : 'medium';
		$output['tracking'] = empty( $input['tracking'] ) ? 0 : 1;

		return update_option( self::OPTION_NAME, $output, false ) || $output === $current;
	}

	/** Return the aggregate click count. */
	public static function clicks(): int {
		return max( 0, (int) get_option( 'nxtfcw_clicks', 0 ) );
	}

	/** Reset the aggregate click count. */
	public static function reset_clicks(): bool {
		return update_option( 'nxtfcw_clicks', 0, false ) || 0 === self::clicks();
	}

	/** Atomically increment and return the aggregate click count. */
	public static function increment_clicks(): int {
		global $wpdb;
		if ( false === get_option( 'nxtfcw_clicks', false ) ) {
			add_option( 'nxtfcw_clicks', 0, '', false );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Options API has no atomic increment; its cache is cleared immediately.
		$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = CAST(option_value AS UNSIGNED) + 1 WHERE option_name = %s", 'nxtfcw_clicks' ) );
		wp_cache_delete( 'nxtfcw_clicks', 'options' );
		return self::clicks();
	}
}
