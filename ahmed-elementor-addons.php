<?php
/**
 * Plugin Name: Ahmed Elementor Addons
 * Description: All-in-one lightweight Elementor & WooCommerce toolkit featuring native-tab widgets, Custom CSS, Custom Attributes, Motion Effects (Scrolling, Mouse & Sticky), and automated GitHub updates—built with strict security and on-demand performance.
 * Version: 2.6.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Ahmed Magdy
 * Text Domain: aea
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AEA_VERSION', '2.6.0' );
define( 'AEA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AEA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once AEA_PLUGIN_DIR . 'includes/class-plugin.php';

add_action(
	'plugins_loaded',
	static function (): void {
		\AEA\Plugin::instance()->init();
	}
);