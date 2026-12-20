<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dual Color Heading widget with split color styling and allowlisted HTML tag.
 */
final class Dual_Heading extends Widget_Base {

	public function get_name(): string { return 'aea_dual_heading'; }
	public function get_title(): string { return esc_html__( 'AEA Dual Color Heading', 'aea' ); }
	public function get_icon(): string { return 'eicon-heading'; }
	public function get_categories(): array { return [ 'aea-general' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register heading text, tag, and dual color controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_heading', [ 'label' => esc_html__( 'Dual Heading', 'aea' ) ] );
		$this->add_control( 'part_one', [ 'label' => esc_html__( 'First Part', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Build Faster' ] );
		$this->add_control( 'part_two', [ 'label' => esc_html__( 'Second Part', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'With Less Bloat' ] );
		$this->add_control( 'tag', [ 'label' => esc_html__( 'HTML Tag', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ], 'default' => 'h2' ] );
		$this->add_control( 'color_one', [ 'label' => esc_html__( 'First Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'default' => '#111827', 'selectors' => [ '{{WRAPPER}} .aea-dh-one' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'color_two', [ 'label' => esc_html__( 'Second Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'default' => '#2563eb', 'selectors' => [ '{{WRAPPER}} .aea-dh-two' => 'color: {{VALUE}};' ] ] );
		$this->end_controls_section();
	}

	/**
	 * Render the split-color heading.
	 */
	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$allowed = [ 'h1', 'h2', 'h3', 'h4', 'div' ];
		$tag     = in_array( $s['tag'] ?? 'h2', $allowed, true ) ? (string) $s['tag'] : 'h2';
		?>
		<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Allowlisted tag. ?> class="aea-dual-heading">
			<span class="aea-dh-one"><?php echo esc_html( (string) ( $s['part_one'] ?? '' ) ); ?></span>
			<span class="aea-dh-two"><?php echo esc_html( (string) ( $s['part_two'] ?? '' ) ); ?></span>
		</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php
	}
}
