<?php
/**
 * Frontend widget and tracking runtime.
 *
 * @package NXTFCW
 */

defined( 'ABSPATH' ) || exit;

/** Owns all public-facing plugin behavior. */
final class NXTFCW_Frontend {
	/** Register hooks. */
	public static function init(): void {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'wp_footer', array( __CLASS__, 'render' ) );
		add_action( 'wp_ajax_nxtfcw_track_click', array( __CLASS__, 'track_click' ) );
		add_action( 'wp_ajax_nopriv_nxtfcw_track_click', array( __CLASS__, 'track_click' ) );
	}

	/** Enqueue only assets required by the configured widget. */
	public static function enqueue(): void {
		$settings = NXTFCW_Settings_DAO::get();
		if ( '' === NXTFCW_Cloud_Chat::resolve_phone( $settings ) ) {
			return;
		}
		wp_enqueue_style( 'nxtfcw-widget', NXTFCW_URL . 'frontend/assets/css/widget.css', array(), NXTFCW_VERSION );
		if ( empty( $settings['tracking'] ) ) {
			return;
		}
		wp_enqueue_script( 'nxtfcw-widget', NXTFCW_URL . 'frontend/assets/js/widget.js', array(), NXTFCW_VERSION, true );
		wp_localize_script(
			'nxtfcw-widget',
			'NXTFCW',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'nxtfcw_click' ),
				'buttonId' => 'nxtfcw-button',
			)
		);
	}

	/** Render the floating button. */
	public static function render(): void {
		$settings = NXTFCW_Settings_DAO::get();
		$phone    = NXTFCW_Cloud_Chat::resolve_phone( $settings );
		if ( '' === $phone ) {
			return;
		}
		$message = rawurlencode( (string) $settings['message'] );
		$href    = 'https://wa.me/' . $phone . ( '' !== $message ? '?text=' . $message : '' );
		$classes = 'nxtfcw--' . (string) $settings['position'] . ' nxtfcw--' . (string) $settings['size'];
		if ( ! empty( $settings['glow'] ) ) {
			$classes .= ' nxtfcw--glow';
		}
		?>
		<div id="nxtfcw-widget" class="<?php echo esc_attr( $classes ); ?>" role="complementary" aria-label="<?php esc_attr_e( 'WhatsApp chat', 'nxt-floating-chat-widget' ); ?>">
			<a id="nxtfcw-button" href="<?php echo esc_url( $href ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Chat with us on WhatsApp', 'nxt-floating-chat-widget' ); ?>">
				<img src="<?php echo esc_url( NXTFCW_URL . 'frontend/assets/images/chat-icon.svg' ); ?>" alt="">
			</a>
		</div>
		<?php
	}

	/** Process an anonymous aggregate click event. */
	public static function track_click(): void {
		check_ajax_referer( 'nxtfcw_click', 'nonce' );
		if ( empty( NXTFCW_Settings_DAO::get()['tracking'] ) ) {
			wp_send_json_success( array( 'tracked' => false ) );
		}
		wp_send_json_success(
			array(
				'tracked' => true,
				'clicks'  => NXTFCW_Settings_DAO::increment_clicks(),
			)
		);
	}
}
