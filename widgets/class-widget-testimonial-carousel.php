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
 * Lightweight Testimonial Carousel powered by vanilla JS.
 */
final class Testimonial_Carousel extends Widget_Base {

	public function get_name(): string { return 'aea_testimonial_carousel'; }
	public function get_title(): string { return esc_html__( 'AEA Testimonial Carousel', 'aea' ); }
	public function get_icon(): string { return 'eicon-testimonial-carousel'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }
	public function get_script_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register testimonial slide repeater controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_slides', [ 'label' => esc_html__( 'Testimonials', 'aea' ) ] );
		$r = new Repeater();
		$r->add_control( 'quote', [ 'label' => esc_html__( 'Quote', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Outstanding work and support.' ] );
		$r->add_control( 'name', [ 'label' => esc_html__( 'Name', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Mona Hassan' ] );
		$r->add_control( 'role', [ 'label' => esc_html__( 'Role', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Product Manager' ] );
		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Slides', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [
					[ 'quote' => 'Fast, reliable, and clean code.', 'name' => 'Mona Hassan', 'role' => 'Product Manager' ],
					[ 'quote' => 'Best lightweight Elementor addon.', 'name' => 'Karim Said', 'role' => 'Founder' ],
				],
				'title_field' => '{{{ name }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the accessible vanilla JS testimonial carousel.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = ( isset( $s['items'] ) && is_array( $s['items'] ) ) ? array_values( $s['items'] ) : [];
		if ( empty( $items ) ) {
			return;
		}
		?>
		<div class="aea-mini-carousel" role="region" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Testimonials', 'aea' ); ?>">
			<div class="aea-mc-track">
				<?php foreach ( $items as $i => $item ) : ?>
					<div class="aea-mc-slide<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>">
						<p class="aea-mc-quote">"<?php echo esc_html( (string) ( $item['quote'] ?? '' ) ); ?>"</p>
						<strong><?php echo esc_html( (string) ( $item['name'] ?? '' ) ); ?></strong>
						<span class="aea-mc-role"><?php echo esc_html( (string) ( $item['role'] ?? '' ) ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $items ) > 1 ) : ?>
				<div class="aea-mc-nav">
					<button type="button" class="aea-mc-prev" aria-label="<?php esc_attr_e( 'Previous', 'aea' ); ?>">&#10094;</button>
					<button type="button" class="aea-mc-next" aria-label="<?php esc_attr_e( 'Next', 'aea' ); ?>">&#10095;</button>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
