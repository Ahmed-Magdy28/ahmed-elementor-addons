<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Pricing_Table extends Widget_Base {

	public function get_name(): string { return 'aea_pricing_table'; }
	public function get_title(): string { return esc_html__( 'AEA Pricing Table', 'aea' ); }
	public function get_icon(): string { return 'eicon-price-table'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-widgets' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Plan Details', 'aea' ) ] );

		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Pro Plan' ] );
		$this->add_control( 'badge', [ 'label' => esc_html__( 'Badge', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Popular' ] );
		$this->add_control( 'currency', [ 'label' => esc_html__( 'Currency', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '$' ] );
		$this->add_control( 'price', [ 'label' => esc_html__( 'Price', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '49' ] );
		$this->add_control( 'period', [ 'label' => esc_html__( 'Period', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '/month' ] );

		$repeater = new Repeater();
		$repeater->add_control( 'feature_text', [ 'label' => esc_html__( 'Feature', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Custom Feature' ] );

		$this->add_control(
			'features',
			[
				'label'       => esc_html__( 'Features', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'feature_text' => 'Responsive Design' ],
					[ 'feature_text' => 'Fast Support' ],
					[ 'feature_text' => 'SEO Optimized' ],
				],
				'title_field' => '{{{ feature_text }}}',
			]
		);

		$this->add_control( 'button_text', [ 'label' => esc_html__( 'Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Get Started' ] );
		$this->add_control( 'button_link', [ 'label' => esc_html__( 'Button Link', 'aea' ), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ] );

		$this->end_controls_section();
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$url    = ! empty( $s['button_link']['url'] ) ? $s['button_link']['url'] : '#';
		$target = ! empty( $s['button_link']['is_external'] ) ? ' target="_blank"' : '';
		$rels   = [];
		if ( ! empty( $s['button_link']['is_external'] ) ) {
			$rels[] = 'noopener';
			$rels[] = 'noreferrer';
		}
		if ( ! empty( $s['button_link']['nofollow'] ) ) {
			$rels[] = 'nofollow';
		}
		$rel_attr = ! empty( $rels ) ? ' rel="' . esc_attr( implode( ' ', $rels ) ) . '"' : '';
		?>
		<div class="aea-card aea-pricing">
			<?php if ( ! empty( $s['badge'] ) ) : ?>
				<span class="aea-badge"><?php echo esc_html( (string) $s['badge'] ); ?></span>
			<?php endif; ?>
			<h3 class="aea-pricing-title"><?php echo esc_html( (string) ( $s['title'] ?? '' ) ); ?></h3>
			<div class="aea-pricing-amount">
				<span class="aea-currency"><?php echo esc_html( (string) ( $s['currency'] ?? '' ) ); ?></span>
				<span class="aea-price"><?php echo esc_html( (string) ( $s['price'] ?? '' ) ); ?></span>
				<span class="aea-period"><?php echo esc_html( (string) ( $s['period'] ?? '' ) ); ?></span>
			</div>
			<?php if ( ! empty( $s['features'] ) && is_array( $s['features'] ) ) : ?>
				<ul class="aea-pricing-features">
					<?php foreach ( $s['features'] as $item ) : ?>
						<li><?php echo esc_html( (string) ( $item['feature_text'] ?? '' ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<a href="<?php echo esc_url( $url ); ?>" class="aea-btn"<?php echo $target . $rel_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) ( $s['button_text'] ?? '' ) ); ?></a>
		</div>
		<?php
	}
}