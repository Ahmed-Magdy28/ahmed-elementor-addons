<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Displays dynamic Post Meta info (Author, Date, Reading Time, Comments count).
 */
final class Post_Meta extends Widget_Base {

	public function get_name(): string { return 'aea_post_meta'; }
	public function get_title(): string { return esc_html__( 'AEA Post Meta & Reading Time', 'aea' ); }
	public function get_icon(): string { return 'eicon-post-info'; }
	public function get_categories(): array { return [ 'theme-elements-single' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register meta item visibility controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_meta', [ 'label' => esc_html__( 'Meta Items', 'aea' ) ] );
		$this->add_control( 'show_author', [ 'label' => esc_html__( 'Show Author', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_date', [ 'label' => esc_html__( 'Show Date', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_reading', [ 'label' => esc_html__( 'Show Reading Time', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_comments', [ 'label' => esc_html__( 'Show Comments', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'wpm', [ 'label' => esc_html__( 'Words Per Minute', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 100, 'max' => 400, 'default' => 200 ] );
		$this->end_controls_section();
	}

	/**
	 * Render the post metadata bar.
	 */
	protected function render(): void {
		$post = get_post();
		if ( ! $post instanceof \WP_Post ) {
			return;
		}
		$s       = $this->get_settings_for_display();
		$wpm     = max( 100, min( 400, absint( $s['wpm'] ?? 200 ) ) );
		$words   = str_word_count( wp_strip_all_tags( (string) $post->post_content ) );
		$minutes = max( 1, (int) ceil( $words / $wpm ) );
		?>
		<ul class="aea-post-meta">
			<?php if ( 'yes' === ( $s['show_author'] ?? 'yes' ) ) : ?>
				<li><?php echo esc_html( get_the_author_meta( 'display_name', (int) $post->post_author ) ); ?></li>
			<?php endif; ?>
			<?php if ( 'yes' === ( $s['show_date'] ?? 'yes' ) ) : ?>
				<li><time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( '', $post ) ); ?></time></li>
			<?php endif; ?>
			<?php if ( 'yes' === ( $s['show_reading'] ?? 'yes' ) ) : ?>
				<li><?php echo esc_html( sprintf( __( '%d min read', 'aea' ), $minutes ) ); ?></li>
			<?php endif; ?>
			<?php if ( 'yes' === ( $s['show_comments'] ?? 'yes' ) ) : ?>
				<li><?php echo esc_html( sprintf( _n( '%d Comment', '%d Comments', (int) $post->comment_count, 'aea' ), (int) $post->comment_count ) ); ?></li>
			<?php endif; ?>
		</ul>
		<?php
	}
}
