<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Before_After extends Widget_Base {

	public function get_name(): string { return 'aea_before_after'; }
	public function get_title(): string { return esc_html__( 'AEA Before / After', 'aea' ); }
	public function get_icon(): string { return 'eicon-image-before-after'; }
	public function get_categories(): array { return [ 'pro-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }
	public function get_script_depends(): array { return [ 'aea-interactive' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_images', [ 'label' => esc_html__( 'Images', 'aea' ) ] );
		$this->add_control( 'before_image', [ 'label' => esc_html__( 'Before Image', 'aea' ), 'type' => Controls_Manager::MEDIA ] );
		$this->add_control( 'after_image', [ 'label' => esc_html__( 'After Image', 'aea' ), 'type' => Controls_Manager::MEDIA ] );
		$this->add_control( 'before_label', [ 'label' => esc_html__( 'Before Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Before' ] );
		$this->add_control( 'after_label', [ 'label' => esc_html__( 'After Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'After' ] );
		$this->add_control(
			'start_position',
			[
				'label'   => esc_html__( 'Initial Split (%)', 'aea' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default' => [ 'size' => 50 ],
			]
		);
		$this->end_controls_section();
	}

	protected function render(): void {
		$s            = $this->get_settings_for_display();
		$before_url   = ! empty( $s['before_image']['url'] ) ? esc_url( $s['before_image']['url'] ) : '';
		$after_url    = ! empty( $s['after_image']['url'] ) ? esc_url( $s['after_image']['url'] ) : '';
		$before_label = (string) ( $s['before_label'] ?? '' );
		$after_label  = (string) ( $s['after_label'] ?? '' );
		$pos          = isset( $s['start_position']['size'] ) ? max( 0, min( 100, absint( $s['start_position']['size'] ) ) ) : 50;

		if ( '' === $before_url || '' === $after_url ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'Please select both Before and After images.', 'aea' ) . '</p>';
			}
			return;
		}
		?>
		<div class="aea-ba" style="--aea-ba-pos: <?php echo esc_attr( (string) $pos ); ?>%;">
			<img src="<?php echo $after_url; ?>" alt="<?php echo esc_attr( $after_label ?: __( 'After image', 'aea' ) ); ?>" class="aea-ba-img aea-ba-after" loading="lazy">
			<div class="aea-ba-before-wrap">
				<img src="<?php echo $before_url; ?>" alt="<?php echo esc_attr( $before_label ?: __( 'Before image', 'aea' ) ); ?>" class="aea-ba-img aea-ba-before" loading="lazy">
			</div>
			<?php if ( '' !== $before_label ) : ?>
				<span class="aea-ba-label aea-ba-label-before"><?php echo esc_html( $before_label ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $after_label ) : ?>
				<span class="aea-ba-label aea-ba-label-after"><?php echo esc_html( $after_label ); ?></span>
			<?php endif; ?>
			<div class="aea-ba-handle" aria-hidden="true">
				<span class="aea-ba-knob">&#8596;</span>
			</div>
			<input
				type="range"
				class="aea-ba-range"
				min="0"
				max="100"
				value="<?php echo esc_attr( (string) $pos ); ?>"
				aria-label="<?php esc_attr_e( 'Comparison slider position', 'aea' ); ?>"
			>
		</div>
		<?php
	}
}
