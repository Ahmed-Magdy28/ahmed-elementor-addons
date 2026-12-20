<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Horizontal Divider widget with optional centered text or icon.
 */
final class Divider extends Widget_Base {

	public function get_name(): string { return 'aea_divider'; }
	public function get_title(): string { return esc_html__( 'AEA Divider', 'aea' ); }
	public function get_icon(): string { return 'eicon-divider'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register divider content, style, and color controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Divider', 'aea' ) ] );
		$this->add_control( 'text', [ 'label' => esc_html__( 'Label Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'aea' ), 'type' => Controls_Manager::ICONS ] );
		$this->add_control(
			'line_style',
			[
				'label'     => esc_html__( 'Style', 'aea' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [ 'solid' => 'Solid', 'dashed' => 'Dashed', 'dotted' => 'Dotted' ],
				'default'   => 'solid',
				'selectors' => [ '{{WRAPPER}} .aea-divider::before, {{WRAPPER}} .aea-divider::after' => 'border-top-style: {{VALUE}};' ],
			]
		);
		$this->add_control(
			'line_color',
			[
				'label'     => esc_html__( 'Color', 'aea' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#d1d5db',
				'selectors' => [ '{{WRAPPER}} .aea-divider::before, {{WRAPPER}} .aea-divider::after' => 'border-top-color: {{VALUE}};' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the divider markup.
	 */
	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$text     = (string) ( $s['text'] ?? '' );
		$has_icon = ! empty( $s['icon']['value'] );
		?>
		<div class="aea-divider" role="separator">
			<?php if ( '' !== $text || $has_icon ) : ?>
				<span class="aea-divider-inner">
					<?php if ( $has_icon ) : ?>
						<?php Icons_Manager::render_icon( $s['icon'], [ 'aria-hidden' => 'true' ] ); ?>
					<?php endif; ?>
					<?php if ( '' !== $text ) : ?>
						<span><?php echo esc_html( $text ); ?></span>
					<?php endif; ?>
				</span>
			<?php endif; ?>
		</div>
		<?php
	}
}
