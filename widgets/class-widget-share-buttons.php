<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Privacy-friendly Share Buttons widget (pure share URLs + Copy Link, zero tracking scripts).
 */
final class Share_Buttons extends Widget_Base {

	public function get_name(): string { return 'aea_share_buttons'; }
	public function get_title(): string { return esc_html__( 'AEA Share Buttons', 'aea' ); }
	public function get_icon(): string { return 'eicon-share'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }
	public function get_script_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register network toggles.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_share', [ 'label' => esc_html__( 'Networks', 'aea' ) ] );
		$this->add_control( 'whatsapp', [ 'label' => 'WhatsApp', 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'twitter', [ 'label' => 'X / Twitter', 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'facebook', [ 'label' => 'Facebook', 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'linkedin', [ 'label' => 'LinkedIn', 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'copy', [ 'label' => 'Copy Link', 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->end_controls_section();
	}

	/**
	 * Render share links targeting the current page URL.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$url   = get_permalink() ?: home_url( '/' );
		$title = get_the_title() ?: get_bloginfo( 'name' );
		$enc_u = rawurlencode( (string) $url );
		$enc_t = rawurlencode( (string) $title );

		$links = [
			'whatsapp' => [ 'label' => 'WhatsApp', 'href' => "https://wa.me/?text={$enc_t}%20{$enc_u}" ],
			'twitter'  => [ 'label' => 'X', 'href' => "https://x.com/intent/tweet?url={$enc_u}&text={$enc_t}" ],
			'facebook' => [ 'label' => 'Facebook', 'href' => "https://www.facebook.com/sharer/sharer.php?u={$enc_u}" ],
			'linkedin' => [ 'label' => 'LinkedIn', 'href' => "https://www.linkedin.com/sharing/share-offsite/?url={$enc_u}" ],
		];
		?>
		<div class="aea-share-btns" role="group" aria-label="<?php esc_attr_e( 'Share this page', 'aea' ); ?>">
			<?php foreach ( $links as $key => $info ) :
				if ( 'yes' !== ( $s[ $key ] ?? 'yes' ) ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( $info['href'] ); ?>" class="aea-share-btn aea-share-<?php echo esc_attr( $key ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $info['label'] ); ?></a>
			<?php endforeach; ?>
			<?php if ( 'yes' === ( $s['copy'] ?? 'yes' ) ) : ?>
				<button type="button" class="aea-share-btn aea-share-copy" data-copy-url="<?php echo esc_url( (string) $url ); ?>" data-copied="<?php esc_attr_e( 'Copied!', 'aea' ); ?>"><?php esc_html_e( 'Copy Link', 'aea' ); ?></button>
			<?php endif; ?>
		</div>
		<?php
	}
}
