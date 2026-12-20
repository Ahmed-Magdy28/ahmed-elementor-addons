<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Live_Search extends Widget_Base {

	public function get_name(): string { return 'aea_live_search'; }
	public function get_title(): string { return esc_html__( 'AEA AJAX Live Search', 'aea' ); }
	public function get_icon(): string { return 'eicon-search'; }
	public function get_categories(): array { return [ 'theme-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }
	public function get_script_depends(): array { return [ 'aea-interactive' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_search', [ 'label' => esc_html__( 'Search Settings', 'aea' ) ] );
		$this->add_control( 'placeholder', [ 'label' => esc_html__( 'Placeholder', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Search...' ] );
		$this->add_control(
			'post_type',
			[
				'label'   => esc_html__( 'Content Type', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'any'     => esc_html__( 'All Content', 'aea' ),
					'post'    => esc_html__( 'Posts', 'aea' ),
					'page'    => esc_html__( 'Pages', 'aea' ),
					'product' => esc_html__( 'WooCommerce Products', 'aea' ),
				],
				'default' => 'any',
			]
		);
		$this->add_control( 'max_results', [ 'label' => esc_html__( 'Max Results', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 10, 'default' => 5 ] );
		$this->add_control( 'no_results_text', [ 'label' => esc_html__( 'No Results Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'No results found.' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s           = $this->get_settings_for_display();
		$allowed_pt  = [ 'any', 'post', 'page', 'product' ];
		$post_type   = in_array( $s['post_type'] ?? 'any', $allowed_pt, true ) ? (string) $s['post_type'] : 'any';
		$max_results = max( 1, min( 10, absint( $s['max_results'] ?? 5 ) ) );
		$placeholder = (string) ( $s['placeholder'] ?? __( 'Search...', 'aea' ) );
		$no_results  = (string) ( $s['no_results_text'] ?? __( 'No results found.', 'aea' ) );
		$input_id    = 'aea-ls-' . $this->get_id();
		?>
		<div
			class="aea-live-search"
			data-post-type="<?php echo esc_attr( $post_type ); ?>"
			data-limit="<?php echo esc_attr( (string) $max_results ); ?>"
			data-empty="<?php echo esc_attr( $no_results ); ?>"
		>
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="aea-ls-form">
				<label class="aea-sr-only" for="<?php echo esc_attr( $input_id ); ?>"><?php esc_html_e( 'Search', 'aea' ); ?></label>
				<input
					type="search"
					id="<?php echo esc_attr( $input_id ); ?>"
					name="s"
					class="aea-ls-input"
					placeholder="<?php echo esc_attr( $placeholder ); ?>"
					autocomplete="off"
					aria-autocomplete="list"
					aria-controls="<?php echo esc_attr( $input_id . '-results' ); ?>"
					aria-expanded="false"
				>
				<button type="submit" class="aea-ls-submit" aria-label="<?php esc_attr_e( 'Submit search', 'aea' ); ?>">&#128269;</button>
			</form>
			<div id="<?php echo esc_attr( $input_id . '-results' ); ?>" class="aea-ls-results" role="listbox" hidden></div>
		</div>
		<?php
	}
}
