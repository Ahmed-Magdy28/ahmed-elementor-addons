<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * RTL/LTR-safe Vertical Milestone / Roadmap Timeline widget.
 */
final class Timeline extends Widget_Base {

	public function get_name(): string { return 'aea_timeline'; }
	public function get_title(): string { return esc_html__( 'AEA Timeline', 'aea' ); }
	public function get_icon(): string { return 'eicon-time-line'; }
	public function get_categories(): array { return [ 'aea-general' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register timeline items repeater.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_timeline', [ 'label' => esc_html__( 'Milestones', 'aea' ) ] );
		$r = new Repeater();
		$r->add_control( 'date', [ 'label' => esc_html__( 'Date / Step', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '2026 Q1' ] );
		$r->add_control( 'title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Milestone' ] );
		$r->add_control( 'desc', [ 'label' => esc_html__( 'Description', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Milestone summary here.' ] );
		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Items', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [
					[ 'date' => 'Step 1', 'title' => 'Plan', 'desc' => 'Define architecture and goals.' ],
					[ 'date' => 'Step 2', 'title' => 'Launch', 'desc' => 'Ship clean, fast code.' ],
				],
				'title_field' => '{{{ title }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the vertical timeline markup.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = ( isset( $s['items'] ) && is_array( $s['items'] ) ) ? $s['items'] : [];
		if ( empty( $items ) ) {
			return;
		}
		?>
		<ol class="aea-timeline">
			<?php foreach ( $items as $item ) : ?>
				<li class="aea-tl-item">
					<span class="aea-tl-dot" aria-hidden="true"></span>
					<div class="aea-tl-content">
						<?php if ( ! empty( $item['date'] ) ) : ?>
							<span class="aea-tl-date"><?php echo esc_html( (string) $item['date'] ); ?></span>
						<?php endif; ?>
						<h3 class="aea-tl-title"><?php echo esc_html( (string) ( $item['title'] ?? '' ) ); ?></h3>
						<?php if ( ! empty( $item['desc'] ) ) : ?>
							<p class="aea-tl-desc"><?php echo esc_html( (string) $item['desc'] ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php
	}
}
