<?php
declare( strict_types=1 );

namespace AEA;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {

	private static ?Plugin $instance = null;

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	public function init(): void {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'notice_missing_elementor' ] );
			return;
		}

		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
	}

	public function register_category( \Elementor\Elements_Manager $elements_manager ): void {
		$elements_manager->add_category(
			'ahmed-addons',
			[
				'title' => esc_html__( 'Ahmed Addons', 'aea' ),
				'icon'  => 'eicon-plug',
			]
		);
	}

	public function register_widgets( \Elementor\Widgets_Manager $widgets_manager ): void {
		$widgets = [
			'class-widget-nav-menu.php'      => '\AEA\Widgets\Nav_Menu',
			'class-widget-pricing-table.php' => '\AEA\Widgets\Pricing_Table',
			'class-widget-testimonials.php'  => '\AEA\Widgets\Testimonials',
			'class-widget-post-grid.php'     => '\AEA\Widgets\Post_Grid',
			'class-widget-flip-box.php'      => '\AEA\Widgets\Flip_Box',
			'class-widget-cta-banner.php'    => '\AEA\Widgets\CTA_Banner',
			'class-widget-team-member.php'   => '\AEA\Widgets\Team_Member',
			'class-widget-price-list.php'    => '\AEA\Widgets\Price_List',
			'class-widget-accordion.php'     => '\AEA\Widgets\Accordion',
		];

		foreach ( $widgets as $file => $class_name ) {
			$path = AEA_PLUGIN_DIR . 'widgets/' . $file;
			if ( is_readable( $path ) ) {
				require_once $path;
				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}

	public function register_assets(): void {
		wp_register_style(
			'aea-nav-menu',
			AEA_PLUGIN_URL . 'assets/css/nav-menu.css',
			[],
			AEA_VERSION
		);
		wp_register_script(
			'aea-nav-menu',
			AEA_PLUGIN_URL . 'assets/js/nav-menu.js',
			[],
			AEA_VERSION,
			true
		);
		wp_register_style(
			'aea-widgets',
			AEA_PLUGIN_URL . 'assets/css/aea-widgets.css',
			[],
			AEA_VERSION
		);
		wp_register_script(
			'aea-widgets',
			AEA_PLUGIN_URL . 'assets/js/aea-widgets.js',
			[],
			AEA_VERSION,
			true
		);
	}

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