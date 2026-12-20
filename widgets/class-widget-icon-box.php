<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use AEA\Includes\Link_Attributes;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon Box / Feature Box widget with optional link wrapper.
 */
final class Icon_Box extends Widget_Base {

	use Link_Attributes;

	public function get_name(): string { return 'aea_icon_box'; }
	public function get_title(): string { return esc_html__( 'AEA Icon Box', 'aea' ); }
	public function get_icon(): string { return 'eicon-icon-box'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register icon, title, description, and alignment controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Feature Box', 'aea' ) ] );
		$this->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'aea' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'fas fa-rocket', 'library' => 'fa-solid' ] ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Fast Performance' ] );
		$this->add_control( 'description', [ 'label' => esc_html__( 'Description', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Lightweight widgets built for Core Web Vitals.' ] );
		$this->add_control( 'link', [ 'label' => esc_html__( 'Link', 'aea' ), 'type' => Controls_Manager::URL ] );
		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'aea' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'  => [ 'title' => esc_html__( 'Start', 'aea' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => esc_html__( 'Center', 'aea' ), 'icon' => 'eicon-text-align-center' ],
					'end'    => [ 'title' => esc_html__( 'End', 'aea' ), 'icon' => 'eicon-text-align-right' ],
				],
				'default'   => 'center',
				'selectors' => [ '{{WRAPPER}} .aea-icon-box' => 'text-align: {{VALUE}};' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the icon box markup.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$url   = ! empty( $s['link']['url'] ) ? (string) $s['link']['url'] : '';
		$attrs = '' !== $url ? $this->get_link_attrs( is_array( $s['link'] ?? null ) ? $s['link'] : [] ) : '';
		?>
		<div class="aea-icon-box">
			<div class="aea-icon-box-icon" aria-hidden="true">
				<?php if ( ! empty( $s['icon']['value'] ) ) : ?>
					<?php Icons_Manager::render_icon( $s['icon'], [ 'aria-hidden' => 'true' ] ); ?>
				<?php endif; ?>
			</div>
			<h3 class="aea-icon-box-title">
				<?php if ( '' !== $url ) : ?>
					<a href="<?php echo esc_url( $url ); ?>"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) ( $s['title'] ?? '' ) ); ?></a>
				<?php else : ?>
					<?php echo esc_html( (string) ( $s['title'] ?? '' ) ); ?>
				<?php endif; ?>
			</h3>
			<?php if ( ! empty( $s['description'] ) ) : ?>
				<p class="aea-icon-box-desc"><?php echo esc_html( (string) $s['description'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
