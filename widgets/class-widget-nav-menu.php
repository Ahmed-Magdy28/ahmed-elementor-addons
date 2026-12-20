<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Responsive WordPress navigation menu widget with mobile toggle and RTL/LTR dropdown support.
 */
final class Nav_Menu extends Widget_Base {

	public function get_name(): string { return 'aea_nav_menu'; }
	public function get_title(): string { return esc_html__( 'AEA Nav Menu', 'aea' ); }
	public function get_icon(): string { return 'eicon-nav-menu'; }
	public function get_categories(): array { return [ 'theme-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-nav-menu' ]; }
	public function get_script_depends(): array { return [ 'aea-nav-menu' ]; }

	/**
	 * Fetch registered WordPress navigation menus as slug => name options.
	 *
	 * @return array<string, string>
	 */
	private function get_available_menus(): array {
		$options = [ '' => esc_html__( '— Select Menu —', 'aea' ) ];
		foreach ( wp_get_nav_menus() as $menu ) {
			$options[ $menu->slug ] = $menu->name;
		}
		return $options;
	}

	/**
	 * Register menu selection, alignment, and link style controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Menu Settings', 'aea' ) ] );
		$this->add_control(
			'menu_slug',
			[
				'label'   => esc_html__( 'Select Menu', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $this->get_available_menus(),
				'default' => '',
			]
		);
		$this->add_responsive_control(
			'alignment',
			[
				'label'     => esc_html__( 'Alignment', 'aea' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => esc_html__( 'Start', 'aea' ), 'icon' => 'eicon-text-align-left' ],
					'center'     => [ 'title' => esc_html__( 'Center', 'aea' ), 'icon' => 'eicon-text-align-center' ],
					'flex-end'   => [ 'title' => esc_html__( 'End', 'aea' ), 'icon' => 'eicon-text-align-right' ],
				],
				'default'   => 'flex-end',
				'selectors' => [ '{{WRAPPER}} .aea-nav-list' => 'justify-content: {{VALUE}};' ],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_style', [ 'label' => esc_html__( 'Link Style', 'aea' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'text_color', [ 'label' => esc_html__( 'Text Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .aea-nav-list a' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'hover_color', [ 'label' => esc_html__( 'Hover Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .aea-nav-list a:hover' => 'color: {{VALUE}};' ] ] );
		$this->add_responsive_control(
			'item_spacing',
			[
				'label'      => esc_html__( 'Item Spacing (px)', 'aea' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [ '{{WRAPPER}} .aea-nav-list' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the accessible navigation menu with mobile toggle button.
	 */
	protected function render(): void {
		$settings  = $this->get_settings_for_display();
		$menu_slug = sanitize_text_field( (string) ( $settings['menu_slug'] ?? '' ) );

		if ( '' === $menu_slug ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-nav-empty">' . esc_html__( 'Please select a WordPress menu from the widget settings.', 'aea' ) . '</p>';
			}
			return;
		}

		$toggle_id = 'aea-nav-' . $this->get_id();
		?>
		<nav class="aea-nav-wrapper" aria-label="<?php esc_attr_e( 'Main Navigation', 'aea' ); ?>">
			<button type="button" class="aea-nav-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $toggle_id ); ?>" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'aea' ); ?>">
				<span class="aea-nav-toggle-bar" aria-hidden="true"></span>
				<span class="aea-nav-toggle-bar" aria-hidden="true"></span>
				<span class="aea-nav-toggle-bar" aria-hidden="true"></span>
			</button>
			<?php
			wp_nav_menu(
				[
					'menu'        => $menu_slug,
					'container'   => false,
					'menu_id'     => $toggle_id,
					'menu_class'  => 'aea-nav-list',
					'fallback_cb' => false,
					'depth'       => 2,
				]
			);
			?>
		</nav>
		<?php
	}
}
