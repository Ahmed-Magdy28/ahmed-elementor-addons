<?php
declare( strict_types=1 );

namespace AEA;

use AEA\Includes\Ajax_Handlers;
use AEA\Includes\Custom_CSS;
use AEA\Includes\Sticky_Display;
use AEA\Includes\Widget_Registry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin bootstrap singleton. Coordinates Elementor hooks, assets, updater, and AJAX.
 */
final class Plugin {

	private static ?Plugin $instance = null;

	/**
	 * Return the singleton Plugin instance.
	 */
	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	/**
	 * Initialize updater (admin/cron) and Elementor integration hooks.
	 */
	public function init(): void {
		if ( is_admin() || wp_doing_cron() ) {
			require_once AEA_PLUGIN_DIR . 'includes/class-updater.php';
			( new Updater() )->register();
		}

		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'notice_missing_elementor' ] );
			return;
		}

		require_once AEA_PLUGIN_DIR . 'includes/trait-link-attributes.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-breadcrumb-builder.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-widget-registry.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-ajax-handlers.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-custom-css.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-sticky-display.php';

		if ( class_exists( 'WooCommerce' ) ) {
			require_once AEA_PLUGIN_DIR . 'includes/class-woo-helper.php';
		}

		$registry = new Widget_Registry();
		( new Ajax_Handlers() )->register();
		( new Custom_CSS() )->register();
		( new Sticky_Display() )->register();

		add_action( 'elementor/elements/categories_registered', [ $this, 'register_categories' ] );
		add_action( 'elementor/widgets/register', [ $registry, 'register_all' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
	}

	/**
	 * Register organized Elementor widget panel categories (Woo added conditionally).
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_categories( \Elementor\Elements_Manager $elements_manager ): void {
		$categories = [
			'aea-general'   => [ esc_html__( 'AEA General', 'aea' ), 'eicon-apps' ],
			'aea-theme'     => [ esc_html__( 'AEA Theme & Layout', 'aea' ), 'eicon-site-identity' ],
			'aea-marketing' => [ esc_html__( 'AEA Marketing & Conversion', 'aea' ), 'eicon-price-table' ],
			'aea-media'     => [ esc_html__( 'AEA Media & Interactive', 'aea' ), 'eicon-slides' ],
		];

		if ( class_exists( 'WooCommerce' ) ) {
			$categories['aea-woocommerce'] = [ esc_html__( 'AEA WooCommerce', 'aea' ), 'eicon-woocommerce' ];
		}

		foreach ( $categories as $slug => [ $title, $icon ] ) {
			$elements_manager->add_category( $slug, [ 'title' => $title, 'icon' => $icon ] );
		}
	}

	/**
	 * Register split CSS/JS bundles on-demand (loaded only when widgets render).
	 */
	public function register_assets(): void {
		$assets = [
			'aea-nav-menu'    => [ 'assets/css/nav-menu.css', 'assets/js/nav-menu.js' ],
			'aea-widgets'     => [ 'assets/css/aea-widgets.css', 'assets/js/aea-widgets.js' ],
			'aea-interactive' => [ 'assets/css/aea-interactive.css', 'assets/js/aea-interactive.js' ],
			'aea-extra'       => [ 'assets/css/aea-extra.css', 'assets/js/aea-extra.js' ],
			'aea-pro'         => [ 'assets/css/aea-pro.css', 'assets/js/aea-pro.js' ],
			'aea-suite'       => [ 'assets/css/aea-suite.css', 'assets/js/aea-suite.js' ],
		];

		foreach ( $assets as $handle => [ $css, $js ] ) {
			wp_register_style( $handle, AEA_PLUGIN_URL . $css, [], AEA_VERSION );
			wp_register_script( $handle, AEA_PLUGIN_URL . $js, [], AEA_VERSION, true );
		}

		if ( class_exists( 'WooCommerce' ) ) {
			wp_register_style( 'aea-woocommerce', AEA_PLUGIN_URL . 'assets/css/aea-woocommerce.css', [], AEA_VERSION );
		}

		wp_localize_script(
			'aea-interactive',
			'aeaConfig',
			[
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'contactNonce' => wp_create_nonce( 'aea_contact_nonce' ),
				'searchNonce'  => wp_create_nonce( 'aea_search_nonce' ),
				'searching'    => esc_html__( 'Searching...', 'aea' ),
				'sending'      => esc_html__( 'Sending...', 'aea' ),
			]
		);
	}

	/**
	 * Show an admin warning when Elementor is not active.
	 */
	public function notice_missing_elementor(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			esc_html__( 'Ahmed Elementor Addons requires Elementor to be installed and activated.', 'aea' )
		);
	}
}
