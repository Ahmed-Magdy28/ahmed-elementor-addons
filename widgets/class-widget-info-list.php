<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vertical Info List / Feature Checklist widget with icons, titles, and subtitles.
 */
final class Info_List extends Widget_Base {

	public function get_name(): string { return 'aea_info_list'; }
	public function get_title(): string { return esc_html__( 'AEA Info List', 'aea' ); }
	public function get_icon(): string { return 'eicon-bullet-list'; }
	public function get_categories(): array { return [ 'aea-general' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register info list items repeater.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_list', [ 'label' => esc_html__( 'Checklist Items', 'aea' ) ] );
		$r = new Repeater();
		$r->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'aea' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ] ] );
		$r->add_control( 'title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Zero Bloat' ] );
		$r->add_control( 'subtitle', [ 'label' => esc_html__( 'Subtitle', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Assets load strictly on demand.' ] );
		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Items', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [
					[ 'title' => 'Fast & Lightweight', 'subtitle' => 'Pure vanilla JS, zero heavy libraries.' ],
					[ 'title' => 'RTL Ready', 'subtitle' => 'Built with CSS logical properties.' ],
				],
				'title_field' => '{{{ title }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the vertical feature checklist.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = ( isset( $s['items'] ) && is_array( $s['items'] ) ) ? $s['items'] : [];
		if ( empty( $items ) ) {
			return;
		}
		?>
		<ul class="aea-info-list">
			<?php foreach ( $items as $item ) : ?>
				<li class="aea-il-item">
					<span class="aea-il-icon" aria-hidden="true">
						<?php if ( ! empty( $item['icon']['value'] ) ) : ?>
							<?php Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
						<?php endif; ?>
					</span>
					<div>
						<strong class="aea-il-title"><?php echo esc_html( (string) ( $item['title'] ?? '' ) ); ?></strong>
						<?php if ( ! empty( $item['subtitle'] ) ) : ?>
							<span class="aea-il-sub"><?php echo esc_html( (string) $item['subtitle'] ); ?></span>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
