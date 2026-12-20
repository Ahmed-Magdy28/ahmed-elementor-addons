<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pure CSS infinite Logo Marquee (pause-on-hover) for client and brand logos.
 */
final class Logo_Marquee extends Widget_Base {

	public function get_name(): string { return 'aea_logo_marquee'; }
	public function get_title(): string { return esc_html__( 'AEA Logo Marquee', 'aea' ); }
	public function get_icon(): string { return 'eicon-carousel'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register logo gallery and animation speed controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_logos', [ 'label' => esc_html__( 'Logos', 'aea' ) ] );
		$this->add_control( 'logos', [ 'label' => esc_html__( 'Client Logos', 'aea' ), 'type' => Controls_Manager::GALLERY, 'default' => [] ] );
		$this->add_control( 'speed', [ 'label' => esc_html__( 'Duration (seconds)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 8, 'max' => 60, 'default' => 24 ] );
		$this->end_controls_section();
	}

	/**
	 * Render the duplicated track for seamless pure-CSS scrolling.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$logos = ( isset( $s['logos'] ) && is_array( $s['logos'] ) ) ? $s['logos'] : [];
		if ( empty( $logos ) ) {
			return;
		}
		$speed = max( 8, min( 60, absint( $s['speed'] ?? 24 ) ) );
		?>
		<div class="aea-marquee" style="--aea-marquee-dur: <?php echo esc_attr( $speed . 's' ); ?>;" aria-label="<?php esc_attr_e( 'Client logos', 'aea' ); ?>">
			<div class="aea-marquee-track">
				<?php for ( $pass = 0; $pass < 2; $pass++ ) : ?>
					<?php foreach ( $logos as $logo ) :
						$url = ! empty( $logo['url'] ) ? esc_url( (string) $logo['url'] ) : '';
						if ( '' === $url ) {
							continue;
						}
						?>
						<img src="<?php echo $url; ?>" alt="" class="aea-marquee-logo" loading="lazy" decoding="async"<?php echo 1 === $pass ? ' aria-hidden="true"' : ''; ?>>
					<?php endforeach; ?>
				<?php endfor; ?>
			</div>
		</div>
		<?php
	}
}
