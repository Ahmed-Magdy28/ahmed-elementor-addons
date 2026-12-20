<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight PayPal checkout redirect button (zero heavy payment SDKs).
 */
final class PayPal_Button extends Widget_Base {

	public function get_name(): string { return 'aea_paypal_button'; }
	public function get_title(): string { return esc_html__( 'AEA PayPal Button', 'aea' ); }
	public function get_icon(): string { return 'eicon-paypal-button'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register merchant email, item details, currency, and label controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_pp', [ 'label' => esc_html__( 'PayPal Settings', 'aea' ) ] );
		$this->add_control( 'email', [ 'label' => esc_html__( 'PayPal Email', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'item_name', [ 'label' => esc_html__( 'Item Name', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Premium Service' ] );
		$this->add_control( 'amount', [ 'label' => esc_html__( 'Price', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 0.01, 'step' => 0.01, 'default' => 29.00 ] );
		$this->add_control( 'currency', [ 'label' => esc_html__( 'Currency', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ 'USD' => 'USD', 'EUR' => 'EUR', 'GBP' => 'GBP', 'SAR' => 'SAR', 'EGP' => 'EGP' ], 'default' => 'USD' ] );
		$this->add_control( 'label', [ 'label' => esc_html__( 'Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Pay with PayPal' ] );
		$this->end_controls_section();
	}

	/**
	 * Render a clean standard PayPal checkout form redirecting to PayPal.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$email = sanitize_email( (string) ( $s['email'] ?? '' ) );
		if ( ! is_email( $email ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'Enter a valid PayPal merchant email.', 'aea' ) . '</p>';
			}
			return;
		}
		$allowed_cur = [ 'USD', 'EUR', 'GBP', 'SAR', 'EGP' ];
		$currency    = in_array( $s['currency'] ?? 'USD', $allowed_cur, true ) ? (string) $s['currency'] : 'USD';
		$amount      = number_format( max( 0.01, (float) ( $s['amount'] ?? 0 ) ), 2, '.', '' );
		?>
		<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_blank" rel="noopener noreferrer" class="aea-pay-form">
			<input type="hidden" name="cmd" value="_xclick">
			<input type="hidden" name="business" value="<?php echo esc_attr( $email ); ?>">
			<input type="hidden" name="item_name" value="<?php echo esc_attr( (string) ( $s['item_name'] ?? '' ) ); ?>">
			<input type="hidden" name="amount" value="<?php echo esc_attr( $amount ); ?>">
			<input type="hidden" name="currency_code" value="<?php echo esc_attr( $currency ); ?>">
			<button type="submit" class="aea-btn aea-btn-paypal"><?php echo esc_html( (string) ( $s['label'] ?? 'Pay with PayPal' ) ); ?></button>
		</form>
		<?php
	}
}
