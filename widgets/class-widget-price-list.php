<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Price_List extends Widget_Base {

	public function get_name(): string { return 'aea_price_list'; }
	public function get_title(): string { return esc_html__( 'AEA Price List (Menu)', 'aea' ); }
	public function get_icon(): string { return 'eicon-price-list'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-widgets' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'Menu Items', 'aea' ) ] );

		$repeater = new Repeater();
		$repeater->add_control( 'item_title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Spanish Latte' ] );
		$repeater->add_control( 'item_price', [ 'label' => esc_html__( 'Price', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '18 SAR' ] );
		$repeater->add_control( 'item_desc', [ 'label' => esc_html__( 'Description', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Fresh espresso with sweetened milk.' ] );
		$repeater->add_control( 'item_image', [ 'label' => esc_html__( 'Thumbnail', 'aea' ), 'type' => Controls_Manager::MEDIA ] );

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Items', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [ [ 'item_title' => 'Espresso', 'item_price' => '12 SAR', 'item_desc' => 'Single shot rich roast.' ] ],
				'title_field' => '{{{ item_title }}}',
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
		<ul class="aea-price-list">
			<?php foreach ( $s['items'] as $item ) :
				$img = ! empty( $item['item_image']['url'] ) ? esc_url( $item['item_image']['url'] ) : '';
				?>
				<li class="aea-price-item">
					<?php if ( $img ) : ?>
						<img src="<?php echo $img; ?>" alt="<?php echo esc_attr( $item['item_title'] ?? '' ); ?>" class="aea-price-thumb" loading="lazy">
					<?php endif; ?>
					<div class="aea-price-body">
						<div class="aea-price-head">
							<span class="aea-price-name"><?php echo esc_html( $item['item_title'] ?? '' ); ?></span>
							<span class="aea-price-sep"></span>
							<span class="aea-price-val"><?php echo esc_html( $item['item_price'] ?? '' ); ?></span>
						</div>
						<?php if ( ! empty( $item['item_desc'] ) ) : ?>
							<p class="aea-price-desc"><?php echo esc_html( $item['item_desc'] ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}