<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Floating Back to Top button with optional top reading-progress bar.
 */
final class Back_To_Top extends Widget_Base {

	public function get_name(): string { return 'aea_back_to_top'; }
	public function get_title(): string { return esc_html__( 'AEA Back to Top', 'aea' ); }
	public function get_icon(): string { return 'eicon-arrow-up'; }
	public function get_categories(): array { return [ 'theme-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }
	public function get_script_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register threshold and scroll-progress toggle controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Back to Top', 'aea' ) ] );
		$this->add_control( 'show_progress', [ 'label' => esc_html__( 'Show Top Scroll Progress Bar', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'threshold', [ 'label' => esc_html__( 'Show After Scroll (px)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 50, 'max' => 1500, 'default' => 250 ] );
		$this->add_control( 'label', [ 'label' => esc_html__( 'Aria Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Back to top' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the optional scroll progress bar and floating button.
	 */
	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$threshold = max( 50, min( 1500, absint( $s['threshold'] ?? 250 ) ) );
		$label     = (string) ( $s['label'] ?? __( 'Back to top', 'aea' ) );
		?>
		<?php if ( 'yes' === ( $s['show_progress'] ?? 'yes' ) ) : ?>
			<div class="aea-scroll-progress" aria-hidden="true"><span></span></div>
		<?php endif; ?>
		<button type="button" class="aea-btt" data-threshold="<?php echo esc_attr( (string) $threshold ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" hidden>&#8593;</button>
		<?php
	}
}
