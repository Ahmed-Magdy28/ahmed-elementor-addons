<?php
declare( strict_types=1 );

namespace AEA\Widgets\WooCommerce;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Sale or Featured Products Grid widget.
 */
final class WC_Featured_Sale extends Widget_Base {

	public function get_name(): string { return 'aea_wc_featured_sale'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Sale / Featured', 'aea' ); }
	public function get_icon(): string { return 'eicon-products-archive'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }

	/**
	 * Register mode (sale/featured) and count controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_query', [ 'label' => esc_html__( 'Query', 'aea' ) ] );
		$this->add_control(
			'mode',
			[
				'label'   => esc_html__( 'Show', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [ 'sale' => esc_html__( 'On Sale Products', 'aea' ), 'featured' => esc_html__( 'Featured Products', 'aea' ) ],
				'default' => 'sale',
			]
		);
		$this->add_control( 'limit', [ 'label' => esc_html__( 'Products Count', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 12, 'default' => 4 ] );
		$this->end_controls_section();
	}

	/**
	 * Render the sale or featured products grid using wc_get_products().
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_products' ) ) {
			return;
		}

		$s    = $this->get_settings_for_display();
		$mode = ( 'featured' === ( $s['mode'] ?? 'sale' ) ) ? 'featured' : 'sale';
		$args = [
			'status' => 'publish',
			'limit'  => max( 1, min( 12, absint( $s['limit'] ?? 4 ) ) ),
		];

		if ( 'featured' === $mode ) {
			$args['featured'] = true;
		} elseif ( function_exists( 'wc_get_product_ids_on_sale' ) ) {
			$sale_ids        = wc_get_product_ids_on_sale();
			$args['include'] = ! empty( $sale_ids ) ? $sale_ids : [ 0 ];
		}

		$products = wc_get_products( $args );
		if ( empty( $products ) ) {
			return;
		}
		?>
		<div class="aea-wc-grid">
			<?php foreach ( $products as $product ) :
				if ( ! $product instanceof \WC_Product ) {
					continue;
				}
				$permalink = (string) get_permalink( $product->get_id() );
				?>
				<article class="aea-card aea-wc-card">
					<a href="<?php echo esc_url( $permalink ); ?>" class="aea-wc-thumb">
						<?php if ( 'sale' === $mode || $product->is_on_sale() ) : ?>
							<span class="aea-wc-sale"><?php esc_html_e( 'Sale', 'aea' ); ?></span>
						<?php endif; ?>
						<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', [ 'loading' => 'lazy' ] ) ); ?>
					</a>
					<h3 class="aea-wc-title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
					<div class="aea-wc-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
					<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="aea-btn aea-wc-btn"><?php echo esc_html( $product->add_to_cart_text() ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
