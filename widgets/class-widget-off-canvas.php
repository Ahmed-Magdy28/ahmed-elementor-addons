<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Accessible Off-Canvas slide-in panel with trigger button, backdrop, and Escape close.
 */
final class Off_Canvas extends Widget_Base {

	public function get_name(): string { return 'aea_off_canvas'; }
	public function get_title(): string { return esc_html__( 'AEA Off-Canvas', 'aea' ); }
	public function get_icon(): string { return 'eicon-off-canvas'; }
	public function get_categories(): array { return [ 'pro-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }
	public function get_script_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register trigger, side, title, and content controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_oc', [ 'label' => esc_html__( 'Off-Canvas Panel', 'aea' ) ] );
		$this->add_control( 'trigger_text', [ 'label' => esc_html__( 'Trigger Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Open Panel' ] );
		$this->add_control( 'side', [ 'label' => esc_html__( 'Side', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ 'start' => 'Inline Start', 'end' => 'Inline End' ], 'default' => 'end' ] );
		$this->add_control( 'panel_title', [ 'label' => esc_html__( 'Panel Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Menu / Details' ] );
		$this->add_control( 'content', [ 'label' => esc_html__( 'Content', 'aea' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '<p>Add links, notes, or offer details here.</p>' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the off-canvas trigger button and accessible dialog drawer.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$id    = 'aea-oc-' . $this->get_id();
		$side  = ( 'start' === ( $s['side'] ?? 'end' ) ) ? 'start' : 'end';
		$title = (string) ( $s['panel_title'] ?? '' );
		?>
		<button type="button" class="aea-btn aea-oc-trigger" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>">
			<?php echo esc_html( (string) ( $s['trigger_text'] ?? __( 'Open Panel', 'aea' ) ) ); ?>
		</button>
		<div id="<?php echo esc_attr( $id ); ?>" class="aea-oc aea-oc-<?php echo esc_attr( $side ); ?>" role="dialog" aria-modal="true" aria-labelledby="<?php echo esc_attr( $id . '-title' ); ?>" hidden>
			<div class="aea-oc-backdrop" data-aea-oc-close></div>
			<aside class="aea-oc-panel" tabindex="-1">
				<button type="button" class="aea-oc-close" data-aea-oc-close aria-label="<?php esc_attr_e( 'Close panel', 'aea' ); ?>">&times;</button>
				<?php if ( '' !== $title ) : ?>
					<h3 id="<?php echo esc_attr( $id . '-title' ); ?>" class="aea-oc-title"><?php echo esc_html( $title ); ?></h3>
				<?php endif; ?>
				<div class="aea-oc-body"><?php echo wp_kses_post( (string) ( $s['content'] ?? '' ) ); ?></div>
			</aside>
		</div>
		<?php
	}
}
