<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Accessible Content Toggle / Monthly vs. Yearly Pricing Switcher using vanilla JS.
 */
final class Content_Toggle extends Widget_Base {

	public function get_name(): string { return 'aea_content_toggle'; }
	public function get_title(): string { return esc_html__( 'AEA Content Toggle', 'aea' ); }
	public function get_icon(): string { return 'eicon-dual-button'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }
	public function get_script_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register toggle labels and two WYSIWYG content panels.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_toggle', [ 'label' => esc_html__( 'Toggle Switcher', 'aea' ) ] );
		$this->add_control( 'label_a', [ 'label' => esc_html__( 'Primary Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Monthly' ] );
		$this->add_control( 'content_a', [ 'label' => esc_html__( 'Primary Content', 'aea' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '<p><strong>$19 / month</strong> — Cancel anytime.</p>' ] );
		$this->add_control( 'label_b', [ 'label' => esc_html__( 'Secondary Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Yearly (Save 20%)' ] );
		$this->add_control( 'content_b', [ 'label' => esc_html__( 'Secondary Content', 'aea' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '<p><strong>$180 / year</strong> — 2 months free.</p>' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the accessible toggle switch and dual content panels.
	 */
	protected function render(): void {
		$s   = $this->get_settings_for_display();
		$uid = 'aea-ct-' . $this->get_id();
		?>
		<div class="aea-ct">
			<div class="aea-ct-switch" role="tablist">
				<button type="button" class="aea-ct-btn is-active" role="tab" aria-selected="true" aria-controls="<?php echo esc_attr( $uid . '-a' ); ?>"><?php echo esc_html( (string) ( $s['label_a'] ?? 'Monthly' ) ); ?></button>
				<button type="button" class="aea-ct-btn" role="tab" aria-selected="false" aria-controls="<?php echo esc_attr( $uid . '-b' ); ?>"><?php echo esc_html( (string) ( $s['label_b'] ?? 'Yearly' ) ); ?></button>
			</div>
			<div id="<?php echo esc_attr( $uid . '-a' ); ?>" class="aea-ct-panel" role="tabpanel"><?php echo wp_kses_post( (string) ( $s['content_a'] ?? '' ) ); ?></div>
			<div id="<?php echo esc_attr( $uid . '-b' ); ?>" class="aea-ct-panel" role="tabpanel" hidden><?php echo wp_kses_post( (string) ( $s['content_b'] ?? '' ) ); ?></div>
		</div>
		<?php
	}
}
