<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight floating WhatsApp chat button (zero tracking scripts).
 */
final class WhatsApp_FAB extends Widget_Base {

	public function get_name(): string { return 'aea_whatsapp_fab'; }
	public function get_title(): string { return esc_html__( 'AEA WhatsApp Button', 'aea' ); }
	public function get_icon(): string { return 'eicon-comments'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register phone number, pre-filled message, and label controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_wa', [ 'label' => esc_html__( 'WhatsApp Chat', 'aea' ) ] );
		$this->add_control( 'phone', [ 'label' => esc_html__( 'Phone (digits with country code)', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'message', [ 'label' => esc_html__( 'Pre-filled Message', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Hello! I would like to ask a question.' ] );
		$this->add_control( 'label', [ 'label' => esc_html__( 'Aria Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Chat on WhatsApp' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the floating WhatsApp action link.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$phone = preg_replace( '/\D+/', '', (string) ( $s['phone'] ?? '' ) ) ?? '';
		if ( '' === $phone ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'Enter a WhatsApp phone number with country code.', 'aea' ) . '</p>';
			}
			return;
		}
		$msg = rawurlencode( (string) ( $s['message'] ?? '' ) );
		$url = "https://wa.me/{$phone}" . ( '' !== $msg ? "?text={$msg}" : '' );
		?>
		<a href="<?php echo esc_url( $url ); ?>" class="aea-wa-fab" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( (string) ( $s['label'] ?? 'Chat on WhatsApp' ) ); ?>">
			<span aria-hidden="true">&#128172;</span>
		</a>
		<?php
	}
}
