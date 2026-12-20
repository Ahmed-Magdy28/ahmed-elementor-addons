<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reading Progress Tracker bar powered by lightweight passive scroll JS.
 */
final class Progress_Tracker extends Widget_Base {

	public function get_name(): string { return 'aea_progress_tracker'; }
	public function get_title(): string { return esc_html__( 'AEA Progress Tracker', 'aea' ); }
	public function get_icon(): string { return 'eicon-progress-tracker'; }
	public function get_categories(): array { return [ 'theme-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }
	public function get_script_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register tracker placement, height, and color controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_tracker', [ 'label' => esc_html__( 'Progress Tracker', 'aea' ) ] );
		$this->add_control(
			'position',
			[
				'label'   => esc_html__( 'Position', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [ 'fixed-top' => 'Fixed Top', 'inline' => 'Inline' ],
				'default' => 'fixed-top',
			]
		);
		$this->add_control( 'height', [ 'label' => esc_html__( 'Height (px)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 2, 'max' => 16, 'default' => 4, 'selectors' => [ '{{WRAPPER}} .aea-pt' => 'height: {{VALUE}}px;' ] ] );
		$this->add_control( 'color', [ 'label' => esc_html__( 'Bar Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'default' => '#2563eb', 'selectors' => [ '{{WRAPPER}} .aea-pt-bar' => 'background-color: {{VALUE}};' ] ] );
		$this->add_control( 'show_pct', [ 'label' => esc_html__( 'Show Percentage', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'no' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the reading progress tracker bar.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$fixed = ( 'fixed-top' === ( $s['position'] ?? 'fixed-top' ) );
		?>
		<div class="aea-pt<?php echo $fixed ? ' is-fixed' : ''; ?>" role="progressbar" aria-label="<?php esc_attr_e( 'Reading progress', 'aea' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
			<div class="aea-pt-bar"></div>
			<?php if ( 'yes' === ( $s['show_pct'] ?? 'no' ) ) : ?>
				<span class="aea-pt-pct">0%</span>
			<?php endif; ?>
		</div>
		<?php
	}
}
