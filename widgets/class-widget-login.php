<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Secure frontend Login Form wrapping core wp_login_form() with redirect and logout state.
 */
final class Login extends Widget_Base {

	public function get_name(): string { return 'aea_login'; }
	public function get_title(): string { return esc_html__( 'AEA Login Form', 'aea' ); }
	public function get_icon(): string { return 'eicon-lock-user'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register redirect URL, labels, and remember-me controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_login', [ 'label' => esc_html__( 'Login Settings', 'aea' ) ] );
		$this->add_control( 'redirect_url', [ 'label' => esc_html__( 'Redirect After Login', 'aea' ), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '' ] ] );
		$this->add_control( 'label_username', [ 'label' => esc_html__( 'Username Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Username or Email' ] );
		$this->add_control( 'label_password', [ 'label' => esc_html__( 'Password Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Password' ] );
		$this->add_control( 'label_submit', [ 'label' => esc_html__( 'Submit Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Log In' ] );
		$this->add_control( 'show_remember', [ 'label' => esc_html__( 'Show Remember Me', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the login form or logged-in greeting with logout link.
	 */
	protected function render(): void {
		$s = $this->get_settings_for_display();

		if ( is_user_logged_in() && ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			$user = wp_get_current_user();
			?>
			<div class="aea-login-state">
				<p><?php echo esc_html( sprintf( __( 'Signed in as %s.', 'aea' ), $user->display_name ) ); ?></p>
				<a href="<?php echo esc_url( wp_logout_url( get_permalink() ?: home_url( '/' ) ) ); ?>" class="aea-btn"><?php esc_html_e( 'Log Out', 'aea' ); ?></a>
			</div>
			<?php
			return;
		}

		$redirect = ! empty( $s['redirect_url']['url'] ) ? esc_url_raw( (string) $s['redirect_url']['url'] ) : ( get_permalink() ?: home_url( '/' ) );
		?>
		<div class="aea-login-form">
			<?php
			wp_login_form(
				[
					'redirect'       => $redirect,
					'label_username' => (string) ( $s['label_username'] ?? __( 'Username or Email', 'aea' ) ),
					'label_password' => (string) ( $s['label_password'] ?? __( 'Password', 'aea' ) ),
					'label_log_in'   => (string) ( $s['label_submit'] ?? __( 'Log In', 'aea' ) ),
					'remember'       => ( 'yes' === ( $s['show_remember'] ?? 'yes' ) ),
				]
			);
			?>
		</div>
		<?php
	}
}
