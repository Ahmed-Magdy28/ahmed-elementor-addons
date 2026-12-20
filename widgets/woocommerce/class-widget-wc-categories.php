<?php
declare( strict_types=1 );

namespace AEA\Widgets\WooCommerce;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Categories Grid widget.
 */
final class WC_Categories extends Widget_Base {

	public function get_name(): string { return 'aea_wc_categories'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Categories', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-categories'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register category query and layout controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_query', [ 'label' => esc_html__( 'Categories', 'aea' ) ] );
		$this->add_control( 'limit', [ 'label' => esc_html__( 'Max Categories', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 16, 'default' => 4 ] );
		$this->add_control( 'hide_empty', [ 'label' => esc_html__( 'Hide Empty', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_count', [ 'label' => esc_html__( 'Show Product Count', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_responsive_control(
			'columns',
			[
				'label'     => esc_html__( 'Columns', 'aea' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [ '2' => '2', '3' => '3', '4' => '4' ],
				'default'   => '4',
				'selectors' => [ '{{WRAPPER}} .aea-wc-cats' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the WooCommerce product category cards.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		$s     = $this->get_settings_for_display();
		$terms = get_terms(
			[
				'taxonomy'   => 'product_cat',
				'hide_empty' => ( 'yes' === ( $s['hide_empty'] ?? 'yes' ) ),
				'number'     => max( 1, min( 16, absint( $s['limit'] ?? 4 ) ) ),
			]
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return;
		}
		?>
		<div class="aea-wc-cats">
			<?php foreach ( $terms as $term ) :
				if ( ! $term instanceof \WP_Term ) {
					continue;
				}
				$link     = get_term_link( $term );
				$thumb_id = absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
				$img_url  = $thumb_id > 0 ? (string) wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' ) : '';
				if ( is_wp_error( $link ) ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( (string) $link ); ?>" class="aea-wc-cat-card">
					<?php if ( '' !== $img_url ) : ?>
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" loading="lazy" decoding="async">
					<?php endif; ?>
					<strong class="aea-wc-cat-name"><?php echo esc_html( $term->name ); ?></strong>
					<?php if ( 'yes' === ( $s['show_count'] ?? 'yes' ) ) : ?>
						<span class="aea-wc-cat-count"><?php echo esc_html( sprintf( __( '%d products', 'aea' ), (int) $term->count ) ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
