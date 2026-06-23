<?php
/**
 * NXT Floating Chat settings page.
 *
 * @package NXTFCW
 */

defined( 'ABSPATH' ) || exit;
$nxtfcw_updated = isset( $_GET['nxtfcw-updated'] ) ? sanitize_key( wp_unslash( $_GET['nxtfcw-updated'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only redirect status.
$nxtfcw_reset   = isset( $_GET['nxtfcw-reset'] ) ? sanitize_key( wp_unslash( $_GET['nxtfcw-reset'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only redirect status.
?>
<div class="wrap nxtfcw-admin">
	<?php if ( '' !== $nxtfcw_updated ) : ?>
		<div class="notice <?php echo '1' === $nxtfcw_updated ? 'notice-success' : 'notice-error'; ?> is-dismissible">
			<p><?php echo '1' === $nxtfcw_updated ? esc_html__( 'Settings saved.', 'nxt-floating-chat-widget' ) : esc_html__( 'Settings could not be saved.', 'nxt-floating-chat-widget' ); ?></p>
		</div>
	<?php endif; ?>
	<?php if ( '' !== $nxtfcw_reset ) : ?>
		<div class="notice <?php echo '1' === $nxtfcw_reset ? 'notice-success' : 'notice-error'; ?> is-dismissible">
			<p><?php echo '1' === $nxtfcw_reset ? esc_html__( 'Click count reset.', 'nxt-floating-chat-widget' ) : esc_html__( 'Click count could not be reset.', 'nxt-floating-chat-widget' ); ?></p>
		</div>
	<?php endif; ?>

	<div class="nxtfcw-settings-header">
		<div>
			<h1><?php esc_html_e( 'NXT Floating Chat', 'nxt-floating-chat-widget' ); ?></h1>
			<p><?php esc_html_e( 'Configure the WhatsApp destination, message, placement, and privacy-friendly click tracking.', 'nxt-floating-chat-widget' ); ?></p>
		</div>
		<span class="nxtfcw-version"><?php echo esc_html( 'v' . NXTFCW_VERSION ); ?></span>
	</div>

	<?php if ( 'nxt-cloud-chat' === $nxtfcw_settings['phone_source'] && '' === $nxtfcw_resolved_phone ) : ?>
		<div class="nxtfcw-alert is-warning"><strong><?php esc_html_e( 'Cloud Chat profile unavailable', 'nxt-floating-chat-widget' ); ?></strong><span><?php esc_html_e( 'Select a configured profile or switch to a custom number. The public button is currently hidden.', 'nxt-floating-chat-widget' ); ?></span></div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="nxtfcw_save_settings">
		<?php wp_nonce_field( 'nxtfcw_save_settings', 'nxtfcw_nonce' ); ?>

		<section class="nxtfcw-card">
			<div class="nxtfcw-card-header">
				<div><h2><?php esc_html_e( 'WhatsApp Destination', 'nxt-floating-chat-widget' ); ?></h2><p><?php esc_html_e( 'Choose a custom number or keep it synchronized with an NXT Cloud Chat tenant.', 'nxt-floating-chat-widget' ); ?></p></div>
			</div>
			<div class="nxtfcw-source-options">
				<div class="nxtfcw-source-option-wrap">
					<label class="nxtfcw-source-option">
						<input type="radio" name="nxtfcw_options[phone_source]" value="custom" <?php checked( $nxtfcw_settings['phone_source'], 'custom' ); ?>>
						<span><strong><?php esc_html_e( 'Custom WhatsApp number', 'nxt-floating-chat-widget' ); ?></strong><small><?php esc_html_e( 'Enter a standalone destination number.', 'nxt-floating-chat-widget' ); ?></small></span>
					</label>
				</div>
				<div class="nxtfcw-source-option-wrap">
					<label class="nxtfcw-source-option<?php echo $nxtfcw_cloud_active ? '' : ' is-disabled'; ?>">
						<input type="radio" name="nxtfcw_options[phone_source]" value="nxt-cloud-chat" <?php checked( $nxtfcw_settings['phone_source'], 'nxt-cloud-chat' ); ?> <?php disabled( ! $nxtfcw_cloud_active && 'nxt-cloud-chat' !== $nxtfcw_settings['phone_source'] ); ?>>
						<span><strong><?php esc_html_e( 'Connect to NXT Cloud Chat', 'nxt-floating-chat-widget' ); ?></strong><small><?php esc_html_e( 'Resolve the current number from a selected tenant.', 'nxt-floating-chat-widget' ); ?></small></span>
					</label>
					<?php if ( ! $nxtfcw_cloud_api && in_array( $nxtfcw_cloud_action['status'], array( 'missing', 'inactive' ), true ) ) : ?>
						<a class="nxtfcw-inline-link" href="<?php echo esc_url( $nxtfcw_cloud_action['url'] ); ?>"><?php echo 'missing' === $nxtfcw_cloud_action['status'] ? esc_html__( 'Install NXT Cloud Chat to connect with the official WhatsApp Cloud API.', 'nxt-floating-chat-widget' ) : esc_html__( 'Activate NXT Cloud Chat', 'nxt-floating-chat-widget' ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<div class="nxtfcw-settings-grid">
				<div class="nxtfcw-field nxtfcw-custom-source-field" <?php echo 'nxt-cloud-chat' === $nxtfcw_settings['phone_source'] ? 'hidden' : ''; ?>>
					<label for="nxtfcw-phone"><?php esc_html_e( 'Custom WhatsApp Number', 'nxt-floating-chat-widget' ); ?></label>
					<input id="nxtfcw-phone" type="tel" name="nxtfcw_options[phone]" value="<?php echo esc_attr( (string) $nxtfcw_settings['phone'] ); ?>" placeholder="911234567890" inputmode="numeric" pattern="[0-9]{1,15}" maxlength="15">
					<small><?php esc_html_e( 'International format, digits only.', 'nxt-floating-chat-widget' ); ?></small>
				</div>

				<?php if ( $nxtfcw_cloud_api ) : ?>
				<div class="nxtfcw-field nxtfcw-cloud-source-field" <?php echo 'nxt-cloud-chat' === $nxtfcw_settings['phone_source'] ? '' : 'hidden'; ?>>
					<label for="nxtfcw-cloud-profile"><?php esc_html_e( 'NXT Cloud Chat Profile', 'nxt-floating-chat-widget' ); ?></label>
					<?php if ( ! empty( $nxtfcw_profiles ) ) : ?>
						<select id="nxtfcw-cloud-profile" name="nxtfcw_options[cloud_chat_profile]">
							<option value=""><?php esc_html_e( 'Select a tenant profile', 'nxt-floating-chat-widget' ); ?></option>
							<?php foreach ( $nxtfcw_profiles as $nxtfcw_profile ) : ?>
								<?php $nxtfcw_key = NXTFCW_Cloud_Chat::profile_key( $nxtfcw_profile ); ?>
								<option value="<?php echo esc_attr( $nxtfcw_key ); ?>" <?php selected( $nxtfcw_selected_key, $nxtfcw_key ); ?>><?php echo esc_html( (string) $nxtfcw_profile['user_mailid'] . ' — ' . (string) $nxtfcw_profile['phone_number'] ); ?></option>
							<?php endforeach; ?>
						</select>
						<small><?php esc_html_e( 'The latest profile number is resolved whenever the widget renders.', 'nxt-floating-chat-widget' ); ?></small>
					<?php else : ?>
						<div class="nxtfcw-empty-state"><?php esc_html_e( 'No configured tenant profiles are available.', 'nxt-floating-chat-widget' ); ?> <a href="<?php echo esc_url( $nxtfcw_cloud_action['url'] ); ?>"><?php esc_html_e( 'Configure Cloud Chat', 'nxt-floating-chat-widget' ); ?></a></div>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
		</section>

		<section class="nxtfcw-card">
			<div class="nxtfcw-card-header"><div><h2><?php esc_html_e( 'Button Settings', 'nxt-floating-chat-widget' ); ?></h2><p><?php esc_html_e( 'Control the pre-filled message and how the floating button appears.', 'nxt-floating-chat-widget' ); ?></p></div></div>
			<div class="nxtfcw-settings-grid">
				<div class="nxtfcw-field nxtfcw-span-2"><label for="nxtfcw-message"><?php esc_html_e( 'Pre-filled Message', 'nxt-floating-chat-widget' ); ?></label><textarea id="nxtfcw-message" name="nxtfcw_options[message]" rows="3"><?php echo esc_textarea( (string) $nxtfcw_settings['message'] ); ?></textarea></div>
				<div class="nxtfcw-field"><label for="nxtfcw-position"><?php esc_html_e( 'Button Position', 'nxt-floating-chat-widget' ); ?></label><select id="nxtfcw-position" name="nxtfcw_options[position]">
				<?php
				foreach ( array(
					'bottom-right' => __( 'Bottom Right', 'nxt-floating-chat-widget' ),
					'bottom-left'  => __( 'Bottom Left', 'nxt-floating-chat-widget' ),
					'top-right'    => __( 'Top Right', 'nxt-floating-chat-widget' ),
					'top-left'     => __( 'Top Left', 'nxt-floating-chat-widget' ),
				) as $nxtfcw_value => $nxtfcw_label ) :
					?>
				<option value="<?php echo esc_attr( $nxtfcw_value ); ?>" <?php selected( $nxtfcw_settings['position'], $nxtfcw_value ); ?>><?php echo esc_html( $nxtfcw_label ); ?></option><?php endforeach; ?></select>
					<label class="nxtfcw-compact-checkbox" for="nxtfcw-glow"><input id="nxtfcw-glow" type="checkbox" name="nxtfcw_options[glow]" value="1" <?php checked( $nxtfcw_settings['glow'], 1 ); ?>><span><strong><?php esc_html_e( 'Enable live glow effect', 'nxt-floating-chat-widget' ); ?></strong><small><?php esc_html_e( 'Adds a subtle animated pulse around the button.', 'nxt-floating-chat-widget' ); ?></small></span></label>
				</div>
				<div class="nxtfcw-field"><label for="nxtfcw-size"><?php esc_html_e( 'Button Size', 'nxt-floating-chat-widget' ); ?></label><select id="nxtfcw-size" name="nxtfcw_options[size]">
				<?php
				foreach ( array(
					'small'  => __( 'Small', 'nxt-floating-chat-widget' ),
					'medium' => __( 'Medium', 'nxt-floating-chat-widget' ),
					'large'  => __( 'Large', 'nxt-floating-chat-widget' ),
				) as $nxtfcw_value => $nxtfcw_label ) :
					?>
				<option value="<?php echo esc_attr( $nxtfcw_value ); ?>" <?php selected( $nxtfcw_settings['size'], $nxtfcw_value ); ?>><?php echo esc_html( $nxtfcw_label ); ?></option><?php endforeach; ?></select></div>
				<div class="nxtfcw-field nxtfcw-span-2"><div class="nxtfcw-checkbox-row"><label class="nxtfcw-checkbox" for="nxtfcw-tracking"><input id="nxtfcw-tracking" type="checkbox" name="nxtfcw_options[tracking]" value="1" <?php checked( $nxtfcw_settings['tracking'], 1 ); ?>><span><strong><?php esc_html_e( 'Enable click tracking', 'nxt-floating-chat-widget' ); ?></strong><small><?php /* translators: %d: aggregate tracked click count. */ printf( esc_html__( 'Stores only one aggregate count. Total tracked clicks: %d', 'nxt-floating-chat-widget' ), (int) $nxtfcw_clicks ); ?></small></span></label><button type="submit" form="nxtfcw-reset-clicks-form" class="nxtfcw-button nxtfcw-button-light"><?php esc_html_e( 'Reset Count', 'nxt-floating-chat-widget' ); ?></button></div></div>
			</div>
		</section>

		<div class="nxtfcw-settings-actions"><button type="submit" class="nxtfcw-button nxtfcw-button-primary"><?php esc_html_e( 'Save Settings', 'nxt-floating-chat-widget' ); ?></button></div>
	</form>
	<form id="nxtfcw-reset-clicks-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="nxtfcw_reset_clicks">
		<?php wp_nonce_field( 'nxtfcw_reset_clicks', 'nxtfcw_reset_nonce' ); ?>
	</form>
</div>
