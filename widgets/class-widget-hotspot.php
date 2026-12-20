<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Interactive Image Hotspot widget with CSS-positioned pins and accessible tooltips.
 */
final class Hotspot extends Widget_Base {

	public function get_name(): string { return 'aea_hotspot'; }
	public function get_title(): string { return esc_html__( 'AEA Hotspot', 'aea' ); }
	public function get_icon(): string { return 'eicon-image-hotspot'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register base image and hotspot pin repeater controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_hotspot', [ 'label' => esc_html__( 'Hotspot Image', 'aea' ) ] );
		$this->add_control( 'image', [ 'label' => esc_html__( 'Image', 'aea' ), 'type' => Controls_Manager::MEDIA ] );

		$r = new Repeater();
		$r->add_control( 'label', [ 'label' => esc_html__( 'Pin Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '1' ] );
		$r->add_control( 'tooltip', [ 'label' => esc_html__( 'Tooltip Text', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Feature detail here.' ] );
		$r->add_control( 'pos_x', [ 'label' => esc_html__( 'X Position (%)', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ], 'default' => [ 'size' => 50 ] ] );
		$r->add_control( 'pos_y', [ 'label' => esc_html__( 'Y Position (%)', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ], 'default' => [ 'size' => 50 ] ] );

		$this->add_control(
			'pins',
			[
				'label'       => esc_html__( 'Pins', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [ [ 'label' => '1', 'tooltip' => 'Key feature highlight', 'pos_x' => [ 'size' => 35 ], 'pos_y' => [ 'size' => 40 ] ] ],
				'title_field' => '{{{ label }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the image with hover/focus tooltip pins.
	 */
	protected function render(): void {
		$s   = $this->get_settings_for_display();
		$img = ! empty( $s['image']['url'] ) ? esc_url( $s['image']['url'] ) : '';
		if ( '' === $img ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'Select an image for hotspots.', 'aea' ) . '</p>';
			}
			return;
		}
		$pins = ( isset( $s['pins'] ) && is_array( $s['pins'] ) ) ? $s['pins'] : [];
		?>
		<div class="aea-hotspot">
			<img src="<?php echo $img; ?>" alt="" class="aea-hotspot-img" loading="lazy" decoding="async">
			<?php foreach ( $pins as $pin ) :
				$x = max( 0, min( 100, (float) ( $pin['pos_x']['size'] ?? 50 ) ) );
				$y = max( 0, min( 100, (float) ( $pin['pos_y']['size'] ?? 50 ) ) );
				?>
				<button type="button" class="aea-pin" style="inset-inline-start: <?php echo esc_attr( $x . '%' ); ?>; top: <?php echo esc_attr( $y . '%' ); ?>;" aria-label="<?php echo esc_attr( (string) ( $pin['tooltip'] ?? '' ) ); ?>">
					<span class="aea-pin-dot"><?php echo esc_html( (string) ( $pin['label'] ?? '+' ) ); ?></span>
					<span class="aea-pin-tip" role="tooltip"><?php echo esc_html( (string) ( $pin['tooltip'] ?? '' ) ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
