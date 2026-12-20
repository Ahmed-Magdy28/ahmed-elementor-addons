<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lazy-loaded Lottie animation container (injects player script only when widget scrolls into view).
 */
final class Lottie extends Widget_Base {

	public function get_name(): string { return 'aea_lottie'; }
	public function get_title(): string { return esc_html__( 'AEA Lottie', 'aea' ); }
	public function get_icon(): string { return 'eicon-lottie'; }
	public function get_categories(): array { return [ 'pro-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }
	public function get_script_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register Lottie JSON URL, loop, autoplay, and sizing controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_lottie', [ 'label' => esc_html__( 'Lottie Animation', 'aea' ) ] );
		$this->add_control( 'json_url', [ 'label' => esc_html__( 'JSON URL', 'aea' ), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '' ] ] );
		$this->add_control( 'loop', [ 'label' => esc_html__( 'Loop', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'autoplay', [ 'label' => esc_html__( 'Autoplay', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_responsive_control(
			'width',
			[
				'label'      => esc_html__( 'Max Width (px)', 'aea' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [ 'px' => [ 'min' => 40, 'max' => 800 ], '%' => [ 'min' => 10, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 280 ],
				'selectors'  => [ '{{WRAPPER}} .aea-lottie' => 'max-width: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the lazy Lottie placeholder container.
	 */
	protected function render(): void {
		$s   = $this->get_settings_for_display();
		$url = ! empty( $s['json_url']['url'] ) ? (string) $s['json_url']['url'] : '';
		if ( '' === $url ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'Enter a Lottie JSON URL.', 'aea' ) . '</p>';
			}
			return;
		}
		?>
		<div class="aea-lottie" data-lottie-src="<?php echo esc_url( $url ); ?>" data-lottie-loop="<?php echo 'yes' === ( $s['loop'] ?? 'yes' ) ? '1' : '0'; ?>" data-lottie-autoplay="<?php echo 'yes' === ( $s['autoplay'] ?? 'yes' ) ? '1' : '0'; ?>" aria-hidden="true"></div>
		<?php
	}
}
