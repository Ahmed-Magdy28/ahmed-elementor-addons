<?php
/**
 * Plugin Name: Ahmed Elementor Addons
 * Description: Lightweight, modular, and secure custom Elementor widgets.
 * Version: 2.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Ahmed Magdy
 * Text Domain: aea
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AEA_VERSION', '2.1.0' );
define( 'AEA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AEA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once AEA_PLUGIN_DIR . 'includes/class-plugin.php';

add_action(
	'plugins_loaded',
	static function (): void {
		\AEA\Plugin::instance()->init();
	}
);