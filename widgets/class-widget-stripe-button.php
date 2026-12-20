<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight Stripe Payment Link button (external redirect, zero Stripe.js bloat).
 */
final class Stripe_Button extends Widget_Base {

	public function get_name(): string { return 'aea_stripe_button'; }
	public function get_title(): string { return esc_html__( 'AEA Stripe Button', 'aea' ); }
	public function get_icon(): string { return 'eicon-stripe-button'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register Stripe payment link URL and button label controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_stripe', [ 'label' => esc_html__( 'Stripe Payment Link', 'aea' ) ] );
		$this->add_control( 'payment_url', [ 'label' => esc_html__( 'Stripe Payment Link URL', 'aea' ), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '' ], 'description' => esc_html__( 'Paste your https://buy.stripe.com/... link.', 'aea' ) ] );
		$this->add_control( 'label', [ 'label' => esc_html__( 'Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Pay with Stripe' ] );
		$this->end_controls_section();
	}

	/**
	 * Render a safe external link button to Stripe Checkout.
	 */
	protected function render(): void {
		$s   = $this->get_settings_for_display();
		$url = ! empty( $s['payment_url']['url'] ) ? (string) $s['payment_url']['url'] : '';
		if ( '' === $url || 0 !== strpos( $url, 'https://' ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'Enter a valid HTTPS Stripe Payment Link URL.', 'aea' ) . '</p>';
			}
			return;
		}
		?>
		<a href="<?php echo esc_url( $url ); ?>" class="aea-btn aea-btn-stripe" target="_blank" rel="noopener noreferrer">
			<?php echo esc_html( (string) ( $s['label'] ?? 'Pay with Stripe' ) ); ?>
		</a>
		<?php
	}
}
