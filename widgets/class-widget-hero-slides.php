<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use AEA\Includes\Link_Attributes;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight, accessible Hero Slides / Carousel widget using vanilla JS.
 */
final class Hero_Slides extends Widget_Base {

	use Link_Attributes;

	public function get_name(): string { return 'aea_hero_slides'; }
	public function get_title(): string { return esc_html__( 'AEA Hero Slides', 'aea' ); }
	public function get_icon(): string { return 'eicon-slides'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }
	public function get_script_depends(): array { return [ 'aea-interactive' ]; }

	/**
	 * Register slide repeater and slider option controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_slides', [ 'label' => esc_html__( 'Slides', 'aea' ) ] );
		$r = new Repeater();
		$r->add_control( 'title', [ 'label' => esc_html__( 'Heading', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Welcome' ] );
		$r->add_control( 'subtitle', [ 'label' => esc_html__( 'Subtitle', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Fast, clean WordPress sites.' ] );
		$r->add_control( 'btn_text', [ 'label' => esc_html__( 'Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Explore Now' ] );
		$r->add_control( 'btn_url', [ 'label' => esc_html__( 'Button Link', 'aea' ), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ] );
		$r->add_control( 'bg_image', [ 'label' => esc_html__( 'Background Image', 'aea' ), 'type' => Controls_Manager::MEDIA ] );
		$r->add_control( 'bg_color', [ 'label' => esc_html__( 'Fallback Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'default' => '#111827' ] );
		$r->add_control( 'overlay_opacity', [ 'label' => esc_html__( 'Overlay Opacity', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 0, 'max' => 0.9, 'step' => 0.05 ] ], 'default' => [ 'size' => 0.45 ] ] );

		$this->add_control(
			'slides',
			[
				'label'       => esc_html__( 'Slides', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [
					[ 'title' => 'Build Faster with Elementor', 'subtitle' => 'Lightweight custom widgets.', 'btn_text' => 'Get Started', 'bg_color' => '#111827' ],
					[ 'title' => 'Clean Code, Zero Bloat', 'subtitle' => 'Assets load only when used.', 'btn_text' => 'Learn More', 'bg_color' => '#1e3a8a' ],
				],
				'title_field' => '{{{ title }}}',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_options', [ 'label' => esc_html__( 'Slider Options', 'aea' ) ] );
		$this->add_control( 'autoplay', [ 'label' => esc_html__( 'Autoplay', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'autoplay_speed', [ 'label' => esc_html__( 'Autoplay Speed (ms)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 2000, 'max' => 15000, 'step' => 500, 'default' => 5000 ] );
		$this->add_control( 'show_arrows', [ 'label' => esc_html__( 'Show Arrows', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_dots', [ 'label' => esc_html__( 'Show Dots', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_responsive_control(
			'min_height',
			[
				'label'      => esc_html__( 'Min Height', 'aea' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 240, 'max' => 900 ], 'vh' => [ 'min' => 30, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 420 ],
				'selectors'  => [ '{{WRAPPER}} .aea-slide' => 'min-height: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the accessible hero slider markup.
	 */
	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$slides = ( isset( $s['slides'] ) && is_array( $s['slides'] ) ) ? array_values( $s['slides'] ) : [];
		if ( empty( $slides ) ) {
			return;
		}

		$autoplay = ( 'yes' === ( $s['autoplay'] ?? '' ) ) ? 'true' : 'false';
		$speed    = max( 2000, min( 15000, absint( $s['autoplay_speed'] ?? 5000 ) ) );
		$total    = count( $slides );
		?>
		<section class="aea-slider" role="region" aria-roledescription="<?php esc_attr_e( 'carousel', 'aea' ); ?>" aria-label="<?php esc_attr_e( 'Hero Slides', 'aea' ); ?>" data-autoplay="<?php echo esc_attr( $autoplay ); ?>" data-speed="<?php echo esc_attr( (string) $speed ); ?>">
			<div class="aea-slider-track">
				<?php foreach ( $slides as $idx => $slide ) :
					$active   = ( 0 === $idx );
					$bg_color = sanitize_hex_color( (string) ( $slide['bg_color'] ?? '#111827' ) ) ?: '#111827';
					$img_url  = ! empty( $slide['bg_image']['url'] ) ? esc_url( $slide['bg_image']['url'] ) : '';
					$opacity  = max( 0.0, min( 0.9, (float) ( $slide['overlay_opacity']['size'] ?? 0.45 ) ) );
					$btn_url  = ! empty( $slide['btn_url']['url'] ) ? $slide['btn_url']['url'] : '#';
					$attrs    = $this->get_link_attrs( is_array( $slide['btn_url'] ?? null ) ? $slide['btn_url'] : [] );
					?>
					<div class="aea-slide<?php echo $active ? ' is-active' : ''; ?>" role="group" aria-roledescription="<?php esc_attr_e( 'slide', 'aea' ); ?>" aria-label="<?php echo esc_attr( sprintf( __( '%1$d of %2$d', 'aea' ), $idx + 1, $total ) ); ?>" aria-hidden="<?php echo $active ? 'false' : 'true'; ?>" style="background-color: <?php echo esc_attr( $bg_color ); ?>;">
						<?php if ( $img_url ) : ?>
							<img src="<?php echo $img_url; ?>" alt="" class="aea-slide-bg" loading="<?php echo $active ? 'eager' : 'lazy'; ?>" decoding="async">
						<?php endif; ?>
						<span class="aea-slide-overlay" style="opacity: <?php echo esc_attr( (string) $opacity ); ?>;" aria-hidden="true"></span>
						<div class="aea-slide-content">
							<?php if ( ! empty( $slide['title'] ) ) : ?>
								<h2 class="aea-slide-title"><?php echo esc_html( (string) $slide['title'] ); ?></h2>
							<?php endif; ?>
							<?php if ( ! empty( $slide['subtitle'] ) ) : ?>
								<p class="aea-slide-subtitle"><?php echo esc_html( (string) $slide['subtitle'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $slide['btn_text'] ) ) : ?>
								<a href="<?php echo esc_url( $btn_url ); ?>" class="aea-slide-btn"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $slide['btn_text'] ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( $total > 1 && 'yes' === ( $s['show_arrows'] ?? '' ) ) : ?>
				<button type="button" class="aea-slider-arrow aea-slider-prev" aria-label="<?php esc_attr_e( 'Previous slide', 'aea' ); ?>">&#10094;</button>
				<button type="button" class="aea-slider-arrow aea-slider-next" aria-label="<?php esc_attr_e( 'Next slide', 'aea' ); ?>">&#10095;</button>
			<?php endif; ?>

			<?php if ( $total > 1 && 'yes' === ( $s['show_dots'] ?? '' ) ) : ?>
				<div class="aea-slider-dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide pagination', 'aea' ); ?>">
					<?php for ( $i = 0; $i < $total; $i++ ) : ?>
						<button type="button" class="aea-slider-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide="<?php echo esc_attr( (string) $i ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'aea' ), $i + 1 ) ); ?>" aria-current="<?php echo 0 === $i ? 'true' : 'false'; ?>"></button>
					<?php endfor; ?>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
