<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use AEA\Includes\Breadcrumb_Builder;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SEO-friendly Breadcrumbs widget with Schema.org BreadcrumbList microdata.
 */
final class Breadcrumbs extends Widget_Base {

	public function get_name(): string { return 'aea_breadcrumbs'; }
	public function get_title(): string { return esc_html__( 'AEA Breadcrumbs', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-breadcrumbs'; }
	public function get_categories(): array { return [ 'theme-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }

	/**
	 * Register breadcrumb label, separator, alignment, and color controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Breadcrumbs', 'aea' ) ] );
		$this->add_control( 'home_text', [ 'label' => esc_html__( 'Home Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Home' ] );
		$this->add_control( 'separator', [ 'label' => esc_html__( 'Separator', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '/' ] );
		$this->add_control( 'show_current', [ 'label' => esc_html__( 'Show Current Page', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_responsive_control(
			'alignment',
			[
				'label'     => esc_html__( 'Alignment', 'aea' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => esc_html__( 'Start', 'aea' ), 'icon' => 'eicon-text-align-left' ],
					'center'     => [ 'title' => esc_html__( 'Center', 'aea' ), 'icon' => 'eicon-text-align-center' ],
					'flex-end'   => [ 'title' => esc_html__( 'End', 'aea' ), 'icon' => 'eicon-text-align-right' ],
				],
				'default'   => 'flex-start',
				'selectors' => [ '{{WRAPPER}} .aea-breadcrumbs-list' => 'justify-content: {{VALUE}};' ],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_style', [ 'label' => esc_html__( 'Style', 'aea' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'link_color', [ 'label' => esc_html__( 'Link Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .aea-breadcrumbs a' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'active_color', [ 'label' => esc_html__( 'Current Item Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .aea-breadcrumbs-current' => 'color: {{VALUE}};' ] ] );
		$this->end_controls_section();
	}

	/**
	 * Render the structured breadcrumb list.
	 */
	protected function render(): void {
		$s          = $this->get_settings_for_display();
		$home_text  = (string) ( $s['home_text'] ?? __( 'Home', 'aea' ) );
		$separator  = (string) ( $s['separator'] ?? '/' );
		$items      = Breadcrumb_Builder::build( $home_text, 'yes' === ( $s['show_current'] ?? 'yes' ) );
		$last_index = count( $items ) - 1;
		?>
		<nav class="aea-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aea' ); ?>">
			<ol class="aea-breadcrumbs-list" itemscope itemtype="https://schema.org/BreadcrumbList">
				<?php foreach ( $items as $idx => $item ) :
					$is_last = ( $idx === $last_index );
					?>
					<li class="aea-breadcrumbs-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
						<?php if ( ! $is_last && '' !== $item['url'] ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>" itemprop="item"><span itemprop="name"><?php echo esc_html( $item['label'] ); ?></span></a>
						<?php else : ?>
							<span class="aea-breadcrumbs-current" itemprop="name"<?php echo $is_last ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?></span>
						<?php endif; ?>
						<meta itemprop="position" content="<?php echo esc_attr( (string) ( $idx + 1 ) ); ?>">
						<?php if ( ! $is_last ) : ?>
							<span class="aea-breadcrumbs-sep" aria-hidden="true"><?php echo esc_html( $separator ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</nav>
		<?php
	}
}
