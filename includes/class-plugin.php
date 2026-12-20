<?php
declare( strict_types=1 );

namespace AEA;

use AEA\Includes\Ajax_Handlers;
use AEA\Includes\Custom_CSS;
use AEA\Includes\Widget_Registry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin bootstrap singleton. Coordinates Elementor hooks, assets, and AJAX handlers.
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
	 * Initialize plugin hooks once Elementor is loaded.
	 */
	public function init(): void {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'notice_missing_elementor' ] );
			return;
		}

		require_once AEA_PLUGIN_DIR . 'includes/trait-link-attributes.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-breadcrumb-builder.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-widget-registry.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-ajax-handlers.php';
		require_once AEA_PLUGIN_DIR . 'includes/class-custom-css.php';

		$registry = new Widget_Registry();
		( new Ajax_Handlers() )->register();
		( new Custom_CSS() )->register();

		add_action( 'elementor/elements/categories_registered', [ $this, 'register_categories' ] );
		add_action( 'elementor/widgets/register', [ $registry, 'register_all' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
	}

	/**
	 * Register custom Elementor widget categories (adds Woo category only when WooCommerce is active).
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_categories( \Elementor\Elements_Manager $elements_manager ): void {
		$elements_manager->add_category(
			'ahmed-addons',
			[
				'title' => esc_html__( 'Ahmed Addons', 'aea' ),
				'icon'  => 'eicon-plug',
			]
		);

		if ( class_exists( 'WooCommerce' ) ) {
			$elements_manager->add_category(
				'ahmed-addons-woo',
				[
					'title' => esc_html__( 'Ahmed Addons — Woo', 'aea' ),
					'icon'  => 'eicon-woocommerce',
				]
			);
		}
	}

	/**
	 * Register CSS/JS assets on-demand (loaded only by widgets declaring them).
	 */
	public function register_assets(): void {
		$assets = [
			'aea-nav-menu'    => [ 'assets/css/nav-menu.css', 'assets/js/nav-menu.js' ],
			'aea-widgets'     => [ 'assets/css/aea-widgets.css', 'assets/js/aea-widgets.js' ],
			'aea-interactive' => [ 'assets/css/aea-interactive.css', 'assets/js/aea-interactive.js' ],
			'aea-extra'       => [ 'assets/css/aea-extra.css', 'assets/js/aea-extra.js' ],
			'aea-pro'         => [ 'assets/css/aea-pro.css', 'assets/js/aea-pro.js' ],
		];

		foreach ( $assets as $handle => [ $css, $js ] ) {
			wp_register_style( $handle, AEA_PLUGIN_URL . $css, [], AEA_VERSION );
			wp_register_script( $handle, AEA_PLUGIN_URL . $js, [], AEA_VERSION, true );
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
