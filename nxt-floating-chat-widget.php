<?php
/**
 * Plugin Name:       NXT Floating Chat
 * Plugin URI:        https://nxtwebsite.com/wordpress/nxt-floating-chat/
 * Description:       A lightweight WhatsApp floating chat button with NXT Cloud Chat profile integration.
 * Version:           1.0.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            NXTWEBSITE
 * Author URI:        https://nxtwebsite.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nxt-floating-chat-widget
 * Domain Path:       /languages
 *
 * @package NXTFCW
 */

defined( 'ABSPATH' ) || exit;

define( 'NXTFCW_VERSION', '1.0.1' );
define( 'NXTFCW_DIR', plugin_dir_path( __FILE__ ) );
define( 'NXTFCW_URL', plugin_dir_url( __FILE__ ) );

require_once NXTFCW_DIR . 'includes/class-nxtfcw-settings-dao.php';
require_once NXTFCW_DIR . 'includes/class-nxtfcw-cloud-chat.php';
require_once NXTFCW_DIR . 'includes/class-nxtfcw-frontend.php';
require_once NXTFCW_DIR . 'admin/model/class-nxtfcw-admin.php';

NXTFCW_Frontend::init();
NXTFCW_Admin::init();
