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
 * Structured Review Cards widget with platform badge and star rating.
 */
final class Reviews extends Widget_Base {

	public function get_name(): string { return 'aea_reviews'; }
	public function get_title(): string { return esc_html__( 'AEA Reviews', 'aea' ); }
	public function get_icon(): string { return 'eicon-review'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register reviews repeater control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_reviews', [ 'label' => esc_html__( 'Reviews', 'aea' ) ] );
		$r = new Repeater();
		$r->add_control( 'name', [ 'label' => esc_html__( 'Reviewer', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Omar Ali' ] );
		$r->add_control( 'platform', [ 'label' => esc_html__( 'Platform Badge', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Google' ] );
		$r->add_control( 'rating', [ 'label' => esc_html__( 'Stars (1-5)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 5, 'default' => 5 ] );
		$r->add_control( 'text', [ 'label' => esc_html__( 'Review Text', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Excellent quality and fast delivery!' ] );
		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Items', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [ [ 'name' => 'Omar Ali', 'platform' => 'Google', 'rating' => 5, 'text' => 'Highly recommended!' ] ],
				'title_field' => '{{{ name }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the review cards grid.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = ( isset( $s['items'] ) && is_array( $s['items'] ) ) ? $s['items'] : [];
		if ( empty( $items ) ) {
			return;
		}
		?>
		<div class="aea-reviews-grid">
			<?php foreach ( $items as $item ) :
				$stars = max( 1, min( 5, absint( $item['rating'] ?? 5 ) ) );
				?>
				<article class="aea-review-card">
					<div class="aea-review-head">
						<strong><?php echo esc_html( (string) ( $item['name'] ?? '' ) ); ?></strong>
						<?php if ( ! empty( $item['platform'] ) ) : ?>
							<span class="aea-review-badge"><?php echo esc_html( (string) $item['platform'] ); ?></span>
						<?php endif; ?>
					</div>
					<div class="aea-review-stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'aea' ), $stars ) ); ?>"><?php echo esc_html( str_repeat( '★', $stars ) . str_repeat( '☆', 5 - $stars ) ); ?></div>
					<p class="aea-review-text"><?php echo esc_html( (string) ( $item['text'] ?? '' ) ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
