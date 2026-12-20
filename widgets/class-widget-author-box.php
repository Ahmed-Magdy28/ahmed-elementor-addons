<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Displays the current post Author Box (avatar, name, bio, and archive link).
 */
final class Author_Box extends Widget_Base {

	public function get_name(): string { return 'aea_author_box'; }
	public function get_title(): string { return esc_html__( 'AEA Author Box', 'aea' ); }
	public function get_icon(): string { return 'eicon-person'; }
	public function get_categories(): array { return [ 'theme-elements-single' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register display controls for the author box.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_author', [ 'label' => esc_html__( 'Author Box', 'aea' ) ] );
		$this->add_control( 'show_avatar', [ 'label' => esc_html__( 'Show Avatar', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'avatar_size', [ 'label' => esc_html__( 'Avatar Size (px)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 32, 'max' => 160, 'default' => 72 ] );
		$this->add_control( 'link_text', [ 'label' => esc_html__( 'Archive Link Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'View all posts' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the author biography card.
	 */
	protected function render(): void {
		$post      = get_post();
		$author_id = $post instanceof \WP_Post ? (int) $post->post_author : get_current_user_id();
		if ( $author_id <= 0 ) {
			return;
		}
		$s    = $this->get_settings_for_display();
		$size = max( 32, min( 160, absint( $s['avatar_size'] ?? 72 ) ) );
		$name = (string) get_the_author_meta( 'display_name', $author_id );
		$bio  = (string) get_the_author_meta( 'description', $author_id );
		$url  = get_author_posts_url( $author_id );
		?>
		<div class="aea-author-box">
			<?php if ( 'yes' === ( $s['show_avatar'] ?? 'yes' ) ) : ?>
				<?php echo get_avatar( $author_id, $size, '', $name, [ 'class' => 'aea-author-box-avatar', 'loading' => 'lazy' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<div class="aea-author-box-body">
				<h3 class="aea-author-box-name"><?php echo esc_html( $name ); ?></h3>
				<?php if ( '' !== $bio ) : ?>
					<p class="aea-author-box-bio"><?php echo esc_html( $bio ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $s['link_text'] ) ) : ?>
					<a href="<?php echo esc_url( $url ); ?>" class="aea-link"><?php echo esc_html( (string) $s['link_text'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
