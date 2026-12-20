<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Accessible Progress Bar / Skill Bar widget using pure CSS.
 */
final class Progress_Bar extends Widget_Base {

	public function get_name(): string { return 'aea_progress_bar'; }
	public function get_title(): string { return esc_html__( 'AEA Progress Bar', 'aea' ); }
	public function get_icon(): string { return 'eicon-skill-bar'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register title, percentage, and bar color controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Progress Bar', 'aea' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'WordPress Development' ] );
		$this->add_control( 'percent', [ 'label' => esc_html__( 'Percentage', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ], 'default' => [ 'size' => 85 ] ] );
		$this->add_control( 'inner_text', [ 'label' => esc_html__( 'Inner Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'bar_color', [ 'label' => esc_html__( 'Bar Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'default' => '#2563eb', 'selectors' => [ '{{WRAPPER}} .aea-progress-fill' => 'background-color: {{VALUE}};' ] ] );
		$this->end_controls_section();
	}

	/**
	 * Render the ARIA-compliant progressbar markup.
	 */
	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$percent = max( 0, min( 100, absint( $s['percent']['size'] ?? 0 ) ) );
		$title   = (string) ( $s['title'] ?? '' );
		$inner   = (string) ( $s['inner_text'] ?? '' );
		?>
		<div class="aea-progress">
			<div class="aea-progress-head">
				<span class="aea-progress-title"><?php echo esc_html( $title ); ?></span>
				<span class="aea-progress-val"><?php echo esc_html( $percent . '%' ); ?></span>
			</div>
			<div class="aea-progress-track" role="progressbar" aria-valuenow="<?php echo esc_attr( (string) $percent ); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo esc_attr( $title ); ?>">
				<div class="aea-progress-fill" style="width: <?php echo esc_attr( $percent . '%' ); ?>;">
					<?php if ( '' !== $inner ) : ?>
						<span><?php echo esc_html( $inner ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
