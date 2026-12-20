<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use AEA\Includes\Link_Attributes;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Social Icons widget with safe external links and accessible labels.
 */
final class Social_Icons extends Widget_Base {

	use Link_Attributes;

	public function get_name(): string { return 'aea_social_icons'; }
	public function get_title(): string { return esc_html__( 'AEA Social Icons', 'aea' ); }
	public function get_icon(): string { return 'eicon-social-icons'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register social link repeater and alignment controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_links', [ 'label' => esc_html__( 'Social Links', 'aea' ) ] );
		$r = new Repeater();
		$r->add_control( 'label', [ 'label' => esc_html__( 'Label (Aria)', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'GitHub' ] );
		$r->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'aea' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'fab fa-github', 'library' => 'fa-brands' ] ] );
		$r->add_control( 'link', [ 'label' => esc_html__( 'URL', 'aea' ), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#', 'is_external' => true ] ] );

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Icons', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [
					[ 'label' => 'GitHub', 'icon' => [ 'value' => 'fab fa-github', 'library' => 'fa-brands' ] ],
					[ 'label' => 'LinkedIn', 'icon' => [ 'value' => 'fab fa-linkedin', 'library' => 'fa-brands' ] ],
				],
				'title_field' => '{{{ label }}}',
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'aea' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => esc_html__( 'Start', 'aea' ), 'icon' => 'eicon-text-align-left' ],
					'center'     => [ 'title' => esc_html__( 'Center', 'aea' ), 'icon' => 'eicon-text-align-center' ],
					'flex-end'   => [ 'title' => esc_html__( 'End', 'aea' ), 'icon' => 'eicon-text-align-right' ],
				],
				'default'   => 'center',
				'selectors' => [ '{{WRAPPER}} .aea-socials' => 'justify-content: {{VALUE}};' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the list of social icon links.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = ( isset( $s['items'] ) && is_array( $s['items'] ) ) ? $s['items'] : [];
		if ( empty( $items ) ) {
			return;
		}
		?>
		<div class="aea-socials">
			<?php foreach ( $items as $item ) :
				$url   = ! empty( $item['link']['url'] ) ? (string) $item['link']['url'] : '#';
				$label = (string) ( $item['label'] ?? '' );
				$attrs = $this->get_link_attrs( is_array( $item['link'] ?? null ) ? $item['link'] : [] );
				?>
				<a href="<?php echo esc_url( $url ); ?>" class="aea-social-link" aria-label="<?php echo esc_attr( $label ); ?>"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php if ( ! empty( $item['icon']['value'] ) ) : ?>
						<?php Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
