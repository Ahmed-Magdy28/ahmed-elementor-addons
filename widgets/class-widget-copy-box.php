<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Copy-to-Clipboard box for promo codes, IBANs, or short snippets.
 */
final class Copy_Box extends Widget_Base {

	public function get_name(): string { return 'aea_copy_box'; }
	public function get_title(): string { return esc_html__( 'AEA Copy Box', 'aea' ); }
	public function get_icon(): string { return 'eicon-copy'; }
	public function get_categories(): array { return [ 'aea-general' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }
	public function get_script_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register copy value, label, and button text controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_copy', [ 'label' => esc_html__( 'Copy Box', 'aea' ) ] );
		$this->add_control( 'label', [ 'label' => esc_html__( 'Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Promo Code' ] );
		$this->add_control( 'value', [ 'label' => esc_html__( 'Text to Copy', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'SAVE20' ] );
		$this->add_control( 'btn_text', [ 'label' => esc_html__( 'Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Copy' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the copyable value box with feedback button.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$value = (string) ( $s['value'] ?? '' );
		?>
		<div class="aea-copy-box">
			<?php if ( ! empty( $s['label'] ) ) : ?>
				<span class="aea-copy-label"><?php echo esc_html( (string) $s['label'] ); ?></span>
			<?php endif; ?>
			<div class="aea-copy-row">
				<code class="aea-copy-val"><?php echo esc_html( $value ); ?></code>
				<button type="button" class="aea-btn aea-copy-btn" data-copy-text="<?php echo esc_attr( $value ); ?>" data-copied="<?php esc_attr_e( 'Copied!', 'aea' ); ?>">
					<?php echo esc_html( (string) ( $s['btn_text'] ?? 'Copy' ) ); ?>
				</button>
			</div>
		</div>
		<?php
	}
}
