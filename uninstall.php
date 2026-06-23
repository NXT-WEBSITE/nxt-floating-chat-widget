<?php
/**
 * Uninstall cleanup for NXT Floating Chat.
 *
 * @package NXTFCW
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	$nxtfcw_offset = 0;
	do {
		$nxtfcw_site_ids = get_sites(
			array(
				'fields' => 'ids',
				'number' => 100,
				'offset' => $nxtfcw_offset,
			)
		);
		foreach ( $nxtfcw_site_ids as $nxtfcw_site_id ) {
			switch_to_blog( $nxtfcw_site_id );
			delete_option( 'nxtfcw_options' );
			delete_option( 'nxtfcw_clicks' );
			restore_current_blog();
		}
		$nxtfcw_site_count = count( $nxtfcw_site_ids );
		$nxtfcw_offset    += 100;
	} while ( 100 === $nxtfcw_site_count );
	unset( $nxtfcw_offset, $nxtfcw_site_ids, $nxtfcw_site_id, $nxtfcw_site_count );
	return;
}

delete_option( 'nxtfcw_options' );
delete_option( 'nxtfcw_clicks' );
