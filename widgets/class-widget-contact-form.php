<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Contact_Form extends Widget_Base {

	public function get_name(): string { return 'aea_contact_form'; }
	public function get_title(): string { return esc_html__( 'AEA Contact Form', 'aea' ); }
	public function get_icon(): string { return 'eicon-form-horizontal'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }
	public function get_script_depends(): array { return [ 'aea-interactive' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_form', [ 'label' => esc_html__( 'Form Settings', 'aea' ) ] );
		$this->add_control( 'show_phone', [ 'label' => esc_html__( 'Show Phone Field', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'no' ] );
		$this->add_control( 'submit_text', [ 'label' => esc_html__( 'Submit Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Send Message' ] );
		$this->add_control( 'success_message', [ 'label' => esc_html__( 'Success Message', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Thank you! Your message has been sent.' ] );
		$this->add_control( 'error_message', [ 'label' => esc_html__( 'Error Message', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Something went wrong. Please check your entries and try again.' ] );
		$this->add_control(
			'recipient_notice',
			[
				'type' => Controls_Manager::RAW_HTML,
				'raw'  => esc_html__( 'For security (open-relay prevention), submissions are sent to the WordPress Admin Email (filterable via aea_contact_form_recipient).', 'aea' ),
			]
		);
		$this->end_controls_section();
	}

	protected function render(): void {
		$s           = $this->get_settings_for_display();
		$form_id     = 'aea-cf-' . $this->get_id();
		$show_phone  = ( 'yes' === ( $s['show_phone'] ?? 'no' ) );
		$submit_text = (string) ( $s['submit_text'] ?? __( 'Send Message', 'aea' ) );
		$success_msg = (string) ( $s['success_message'] ?? __( 'Thank you! Your message has been sent.', 'aea' ) );
		$error_msg   = (string) ( $s['error_message'] ?? __( 'Something went wrong. Please try again.', 'aea' ) );
		?>
		<form
			id="<?php echo esc_attr( $form_id ); ?>"
			class="aea-contact-form"
			data-success="<?php echo esc_attr( $success_msg ); ?>"
			data-error="<?php echo esc_attr( $error_msg ); ?>"
			novalidate
		>
			<?php wp_nonce_field( 'aea_contact_nonce', 'aea_contact_nonce_field' ); ?>

			<div class="aea-cf-row">
				<label for="<?php echo esc_attr( $form_id . '-name' ); ?>"><?php esc_html_e( 'Name', 'aea' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $form_id . '-name' ); ?>" name="name" required autocomplete="name">
			</div>

			<div class="aea-cf-row">
				<label for="<?php echo esc_attr( $form_id . '-email' ); ?>"><?php esc_html_e( 'Email', 'aea' ); ?></label>
				<input type="email" id="<?php echo esc_attr( $form_id . '-email' ); ?>" name="email" required autocomplete="email">
			</div>

			<?php if ( $show_phone ) : ?>
				<div class="aea-cf-row">
					<label for="<?php echo esc_attr( $form_id . '-phone' ); ?>"><?php esc_html_e( 'Phone', 'aea' ); ?></label>
					<input type="tel" id="<?php echo esc_attr( $form_id . '-phone' ); ?>" name="phone" autocomplete="tel">
				</div>
			<?php endif; ?>

			<div class="aea-cf-row">
				<label for="<?php echo esc_attr( $form_id . '-message' ); ?>"><?php esc_html_e( 'Message', 'aea' ); ?></label>
				<textarea id="<?php echo esc_attr( $form_id . '-message' ); ?>" name="message" rows="5" required></textarea>
			</div>

			<div class="aea-cf-hp" aria-hidden="true">
				<label for="<?php echo esc_attr( $form_id . '-website' ); ?>"><?php esc_html_e( 'Leave this field empty', 'aea' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $form_id . '-website' ); ?>" name="website" tabindex="-1" autocomplete="off">
			</div>

			<button type="submit" class="aea-btn aea-cf-submit"><?php echo esc_html( $submit_text ); ?></button>
			<div class="aea-cf-status" role="status" aria-live="polite" hidden></div>
		</form>
		<?php
	}
}
