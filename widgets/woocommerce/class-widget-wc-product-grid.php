<?php
declare( strict_types=1 );

namespace AEA\Widgets\WooCommerce;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Grid with category filter, sorting, and optimized WP_Query.
 */
final class WC_Product_Grid extends Widget_Base {

	public function get_name(): string { return 'aea_wc_product_grid'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Product Grid', 'aea' ); }
	public function get_icon(): string { return 'eicon-products'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }

	/**
	 * Fetch product categories as slug => name options.
	 *
	 * @return array<string, string>
	 */
	private function get_cat_options(): array {
		$options = [ '' => esc_html__( 'All Categories', 'aea' ) ];
		$terms   = get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => false ] );
		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( $term instanceof \WP_Term ) {
					$options[ $term->slug ] = $term->name;
				}
			}
		}
		return $options;
	}

	/**
	 * Register query, category, and display controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_query', [ 'label' => esc_html__( 'Product Query', 'aea' ) ] );
		$this->add_control( 'category', [ 'label' => esc_html__( 'Category', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => $this->get_cat_options(), 'default' => '' ] );
		$this->add_control( 'posts_per_page', [ 'label' => esc_html__( 'Products Count', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 12, 'default' => 4 ] );
		$this->add_responsive_control(
			'columns',
			[
				'label'     => esc_html__( 'Columns', 'aea' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ],
				'default'   => '4',
				'selectors' => [ '{{WRAPPER}} .aea-wc-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ],
			]
		);
		$this->add_control(
			'orderby',
			[
				'label'   => esc_html__( 'Order By', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [ 'date' => 'Newest', 'price' => 'Price', 'popularity' => 'Popularity', 'rating' => 'Rating', 'title' => 'Title' ],
				'default' => 'date',
			]
		);
		$this->add_control( 'order', [ 'label' => esc_html__( 'Order', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ 'DESC' => 'DESC', 'ASC' => 'ASC' ], 'default' => 'DESC' ] );
		$this->add_control( 'show_price', [ 'label' => esc_html__( 'Show Price', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_button', [ 'label' => esc_html__( 'Show Add to Cart', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the WooCommerce product grid.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
			return;
		}

		$s       = $this->get_settings_for_display();
		$count   = max( 1, min( 12, absint( $s['posts_per_page'] ?? 4 ) ) );
		$order   = ( 'ASC' === strtoupper( (string) ( $s['order'] ?? 'DESC' ) ) ) ? 'ASC' : 'DESC';
		$orderby = (string) ( $s['orderby'] ?? 'date' );
		$cat     = sanitize_title( (string) ( $s['category'] ?? '' ) );

		$args = [
			'post_type'           => 'product',
			'posts_per_page'      => $count,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'order'               => $order,
		];

		$meta_map = [ 'price' => '_price', 'popularity' => 'total_sales', 'rating' => '_wc_average_rating' ];
		if ( isset( $meta_map[ $orderby ] ) ) {
			$args['meta_key'] = $meta_map[ $orderby ];
			$args['orderby']  = 'meta_value_num';
		} else {
			$args['orderby'] = ( 'title' === $orderby ) ? 'title' : 'date';
		}

		if ( '' !== $cat ) {
			$args['tax_query'] = [ [ 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $cat ] ]; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		}

		$query = new \WP_Query( $args );
		if ( ! $query->have_posts() ) {
			return;
		}
		?>
		<div class="aea-wc-grid">
			<?php while ( $query->have_posts() ) : $query->the_post();
				$product = wc_get_product( get_the_ID() );
				if ( ! $product instanceof \WC_Product ) {
					continue;
				}
				$permalink = (string) get_permalink( $product->get_id() );
				?>
				<article class="aea-card aea-wc-card">
					<a href="<?php echo esc_url( $permalink ); ?>" class="aea-wc-thumb">
						<?php if ( $product->is_on_sale() ) : ?>
							<span class="aea-wc-sale"><?php esc_html_e( 'Sale', 'aea' ); ?></span>
						<?php endif; ?>
						<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', [ 'loading' => 'lazy' ] ) ); ?>
					</a>
					<h3 class="aea-wc-title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
					<?php if ( 'yes' === ( $s['show_price'] ?? 'yes' ) ) : ?>
						<div class="aea-wc-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
					<?php endif; ?>
					<?php if ( 'yes' === ( $s['show_button'] ?? 'yes' ) ) : ?>
						<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="aea-btn aea-wc-btn"><?php echo esc_html( $product->add_to_cart_text() ); ?></a>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>
		</div>
		<?php
		wp_reset_postdata();
	}
}
