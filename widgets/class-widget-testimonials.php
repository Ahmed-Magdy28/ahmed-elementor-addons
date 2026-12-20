<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Testimonials extends Widget_Base {

	public function get_name(): string { return 'aea_testimonials'; }
	public function get_title(): string { return esc_html__( 'AEA Testimonials', 'aea' ); }
	public function get_icon(): string { return 'eicon-testimonial'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-widgets' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Testimonials', 'aea' ) ] );

		$repeater = new Repeater();
		$repeater->add_control( 'name', [ 'label' => esc_html__( 'Name', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Client Name' ] );
		$repeater->add_control( 'role', [ 'label' => esc_html__( 'Role', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'CEO' ] );
		$repeater->add_control( 'quote', [ 'label' => esc_html__( 'Quote', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Great service and fast delivery!' ] );
		$repeater->add_control( 'rating', [ 'label' => esc_html__( 'Stars (1-5)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 5, 'default' => 5 ] );
		$repeater->add_control( 'avatar', [ 'label' => esc_html__( 'Avatar', 'aea' ), 'type' => Controls_Manager::MEDIA ] );

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Items', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [ [ 'name' => 'Sara Ahmed', 'role' => 'Founder', 'quote' => 'Clean work and great communication.' ] ],
				'title_field' => '{{{ name }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		if ( empty( $s['items'] ) || ! is_array( $s['items'] ) ) {
			return;
		}
		?>
		<div class="aea-grid">
			<?php foreach ( $s['items'] as $item ) :
				$stars = max( 1, min( 5, absint( $item['rating'] ?? 5 ) ) );
				$img   = ! empty( $item['avatar']['url'] ) ? esc_url( $item['avatar']['url'] ) : '';
				?>
				<div class="aea-card aea-testimonial">
					<div class="aea-stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'aea' ), $stars ) ); ?>">
						<?php echo esc_html( str_repeat( '★', $stars ) . str_repeat( '☆', 5 - $stars ) ); ?>
					</div>
					<p class="aea-quote">"<?php echo esc_html( $item['quote'] ?? '' ); ?>"</p>
					<div class="aea-author">
						<?php if ( $img ) : ?>
							<img src="<?php echo $img; ?>" alt="<?php echo esc_attr( $item['name'] ?? '' ); ?>" class="aea-avatar" loading="lazy">
						<?php endif; ?>
						<div>
							<strong><?php echo esc_html( $item['name'] ?? '' ); ?></strong>
							<span><?php echo esc_html( $item['role'] ?? '' ); ?></span>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}