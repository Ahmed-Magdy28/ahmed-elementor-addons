<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight YouTube/Vimeo Video Playlist switcher using vanilla JS.
 */
final class Video_Playlist extends Widget_Base {

	public function get_name(): string { return 'aea_video_playlist'; }
	public function get_title(): string { return esc_html__( 'AEA Video Playlist', 'aea' ); }
	public function get_icon(): string { return 'eicon-video-playlist'; }
	public function get_categories(): array { return [ 'pro-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }
	public function get_script_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Convert a YouTube or Vimeo URL into a safe embed URL.
	 *
	 * @param string $url Raw video URL.
	 * @return string Safe embed URL or empty string.
	 */
	private function to_embed_url( string $url ): string {
		if ( preg_match( '/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([A-Za-z0-9_-]{6,15})/', $url, $m ) ) {
			return 'https://www.youtube-nocookie.com/embed/' . $m[1];
		}
		if ( preg_match( '/vimeo\.com\/(?:video\/)?(\d+)/', $url, $m ) ) {
			return 'https://player.vimeo.com/video/' . $m[1];
		}
		return '';
	}

	/**
	 * Register playlist items repeater control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_videos', [ 'label' => esc_html__( 'Playlist', 'aea' ) ] );
		$r = new Repeater();
		$r->add_control( 'title', [ 'label' => esc_html__( 'Video Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Sample Video' ] );
		$r->add_control( 'url', [ 'label' => esc_html__( 'YouTube / Vimeo URL', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ' ] );
		$this->add_control(
			'videos',
			[
				'label'       => esc_html__( 'Videos', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'default'     => [ [ 'title' => 'Intro Video', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ' ] ],
				'title_field' => '{{{ title }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the video player iframe and selectable playlist buttons.
	 */
	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$videos = ( isset( $s['videos'] ) && is_array( $s['videos'] ) ) ? array_values( $s['videos'] ) : [];
		$first  = '';
		$items  = [];

		foreach ( $videos as $v ) {
			$embed = $this->to_embed_url( (string) ( $v['url'] ?? '' ) );
			if ( '' === $embed ) {
				continue;
			}
			if ( '' === $first ) {
				$first = $embed;
			}
			$items[] = [ 'title' => (string) ( $v['title'] ?? '' ), 'embed' => $embed ];
		}
		if ( '' === $first ) {
			return;
		}
		?>
		<div class="aea-vp">
			<div class="aea-vp-frame">
				<iframe src="<?php echo esc_url( $first ); ?>" title="<?php echo esc_attr( $items[0]['title'] ); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
			</div>
			<div class="aea-vp-list" role="listbox">
				<?php foreach ( $items as $i => $item ) : ?>
					<button type="button" class="aea-vp-item<?php echo 0 === $i ? ' is-active' : ''; ?>" data-embed="<?php echo esc_url( $item['embed'] ); ?>" data-title="<?php echo esc_attr( $item['title'] ); ?>"><?php echo esc_html( $item['title'] ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
