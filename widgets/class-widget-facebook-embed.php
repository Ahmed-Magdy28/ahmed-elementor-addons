<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Unified lightweight wrapper for Facebook Button, Comments, Embed, and Page widgets.
 * Lazily loads the Facebook SDK via vanilla JS only when this widget is rendered on screen.
 */
final class Facebook_Embed extends Widget_Base {

	public function get_name(): string { return 'aea_facebook_embed'; }
	public function get_title(): string { return esc_html__( 'AEA Facebook Embed', 'aea' ); }
	public function get_icon(): string { return 'eicon-facebook-like-box'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }
	public function get_script_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register embed mode, target URL, and width/posts controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_fb', [ 'label' => esc_html__( 'Facebook Widget', 'aea' ) ] );
		$this->add_control(
			'mode',
			[
				'label'   => esc_html__( 'Type', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'like'     => esc_html__( 'Like / Share Button', 'aea' ),
					'comments' => esc_html__( 'Comments', 'aea' ),
					'embed'    => esc_html__( 'Post Embed', 'aea' ),
					'page'     => esc_html__( 'Page Plugin', 'aea' ),
				],
				'default' => 'page',
			]
		);
		$this->add_control( 'target_url', [ 'label' => esc_html__( 'Facebook URL', 'aea' ), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '' ] ] );
		$this->add_control( 'width', [ 'label' => esc_html__( 'Width (px)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 180, 'max' => 1000, 'default' => 340 ] );
		$this->add_control( 'num_posts', [ 'label' => esc_html__( 'Comments Count', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 50, 'default' => 5, 'condition' => [ 'mode' => 'comments' ] ] );
		$this->end_controls_section();
	}

	/**
	 * Render the lazy Facebook social plugin markup.
	 */
	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$allowed = [ 'like', 'comments', 'embed', 'page' ];
		$mode    = in_array( $s['mode'] ?? 'page', $allowed, true ) ? (string) $s['mode'] : 'page';
		$url     = ! empty( $s['target_url']['url'] ) ? (string) $s['target_url']['url'] : ( get_permalink() ?: home_url( '/' ) );
		$width   = max( 180, min( 1000, absint( $s['width'] ?? 340 ) ) );
		$posts   = max( 1, min( 50, absint( $s['num_posts'] ?? 5 ) ) );

		$class_map = [ 'like' => 'fb-like', 'comments' => 'fb-comments', 'embed' => 'fb-post', 'page' => 'fb-page' ];
		?>
		<div class="aea-fb-lazy" data-fb-sdk="1">
			<div
				class="<?php echo esc_attr( $class_map[ $mode ] ); ?>"
				data-href="<?php echo esc_url( $url ); ?>"
				data-width="<?php echo esc_attr( (string) $width ); ?>"
				<?php if ( 'comments' === $mode ) : ?>
					data-numposts="<?php echo esc_attr( (string) $posts ); ?>"
				<?php elseif ( 'like' === $mode ) : ?>
					data-layout="button_count" data-action="like" data-share="true"
				<?php elseif ( 'page' === $mode ) : ?>
					data-tabs="timeline" data-small-header="false" data-adapt-container-width="true"
				<?php endif; ?>
			></div>
		</div>
		<?php
	}
}
