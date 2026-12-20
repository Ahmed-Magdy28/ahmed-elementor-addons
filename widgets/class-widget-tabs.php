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
 * Accessible ARIA Tabs widget with keyboard arrow navigation.
 */
final class Tabs extends Widget_Base {

	public function get_name(): string { return 'aea_tabs'; }
	public function get_title(): string { return esc_html__( 'AEA Tabs', 'aea' ); }
	public function get_icon(): string { return 'eicon-tabs'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }
	public function get_script_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register tabs repeater control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_tabs', [ 'label' => esc_html__( 'Tabs', 'aea' ) ] );
		$r = new Repeater();
		$r->add_control( 'tab_title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Tab Title' ] );
		$r->add_control( 'tab_content', [ 'label' => esc_html__( 'Content', 'aea' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '<p>Tab content goes here.</p>' ] );

		$this->add_control(
			'tabs',
			[
				'label'       => esc_html__( 'Tab Items', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [
					[ 'tab_title' => 'Overview', 'tab_content' => '<p>Clean modular WordPress widgets.</p>' ],
					[ 'tab_title' => 'Features', 'tab_content' => '<p>Fast, secure, and RTL-ready out of the box.</p>' ],
				],
				'title_field' => '{{{ tab_title }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the ARIA tablist and panels.
	 */
	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$tabs = ( isset( $s['tabs'] ) && is_array( $s['tabs'] ) ) ? array_values( $s['tabs'] ) : [];
		if ( empty( $tabs ) ) {
			return;
		}
		$uid = 'aea-tabs-' . $this->get_id();
		?>
		<div class="aea-tabs">
			<div class="aea-tabs-nav" role="tablist">
				<?php foreach ( $tabs as $i => $tab ) :
					$active = ( 0 === $i );
					?>
					<button type="button" class="aea-tab-btn<?php echo $active ? ' is-active' : ''; ?>" role="tab" id="<?php echo esc_attr( "{$uid}-tab-{$i}" ); ?>" aria-controls="<?php echo esc_attr( "{$uid}-panel-{$i}" ); ?>" aria-selected="<?php echo $active ? 'true' : 'false'; ?>" tabindex="<?php echo $active ? '0' : '-1'; ?>">
						<?php echo esc_html( (string) ( $tab['tab_title'] ?? '' ) ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $tabs as $i => $tab ) :
				$active = ( 0 === $i );
				?>
				<div class="aea-tab-panel" role="tabpanel" id="<?php echo esc_attr( "{$uid}-panel-{$i}" ); ?>" aria-labelledby="<?php echo esc_attr( "{$uid}-tab-{$i}" ); ?>"<?php echo $active ? '' : ' hidden'; ?>>
					<?php echo wp_kses_post( (string) ( $tab['tab_content'] ?? '' ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
