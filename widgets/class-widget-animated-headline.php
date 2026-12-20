<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Animated_Headline extends Widget_Base {

	public function get_name(): string { return 'aea_animated_headline'; }
	public function get_title(): string { return esc_html__( 'AEA Animated Headline', 'aea' ); }
	public function get_icon(): string { return 'eicon-animated-headline'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Headline', 'aea' ) ] );

		$this->add_control(
			'effect',
			[
				'label'   => esc_html__( 'Effect', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'rotate'    => esc_html__( 'Rotating Words', 'aea' ),
					'highlight' => esc_html__( 'Highlighted Text', 'aea' ),
				],
				'default' => 'rotate',
			]
		);

		$this->add_control( 'prefix_text', [ 'label' => esc_html__( 'Before Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Build websites that are' ] );

		$this->add_control(
			'rotating_words',
			[
				'label'       => esc_html__( 'Rotating Words (one per line)', 'aea' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => "Fast\nSecure\nModern",
				'condition'   => [ 'effect' => 'rotate' ],
			]
		);

		$this->add_control(
			'highlight_text',
			[
				'label'     => esc_html__( 'Highlighted Text', 'aea' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Unforgettable',
				'condition' => [ 'effect' => 'highlight' ],
			]
		);

		$this->add_control( 'suffix_text', [ 'label' => esc_html__( 'After Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );

		$this->add_control(
			'html_tag',
			[
				'label'   => esc_html__( 'HTML Tag', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'div' => 'div',
					'p'   => 'p',
				],
				'default' => 'h2',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			[
				'label' => esc_html__( 'Style', 'aea' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Accent Color', 'aea' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#2563eb',
				'selectors' => [
					'{{WRAPPER}} .aea-headline-accent' => 'color: {{VALUE}};',
					'{{WRAPPER}} .aea-headline-highlight::after' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function render(): void {
		$s            = $this->get_settings_for_display();
		$allowed_tags = [ 'h1', 'h2', 'h3', 'h4', 'div', 'p' ];
		$tag          = in_array( $s['html_tag'] ?? 'h2', $allowed_tags, true ) ? (string) $s['html_tag'] : 'h2';
		$effect       = ( 'highlight' === ( $s['effect'] ?? 'rotate' ) ) ? 'highlight' : 'rotate';
		$prefix       = (string) ( $s['prefix_text'] ?? '' );
		$suffix       = (string) ( $s['suffix_text'] ?? '' );

		echo '<' . $tag . ' class="aea-headline">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Allowlisted tag.
		if ( '' !== $prefix ) {
			echo '<span class="aea-headline-static">' . esc_html( $prefix ) . '</span> ';
		}

		if ( 'highlight' === $effect ) {
			echo '<span class="aea-headline-highlight">' . esc_html( (string) ( $s['highlight_text'] ?? '' ) ) . '</span>';
		} else {
			$raw_words = (string) ( $s['rotating_words'] ?? '' );
			$words     = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw_words ) ?: [] ) ) );
			if ( ! empty( $words ) ) {
				$count    = count( $words );
				$duration = max( 3, $count * 2 );
				echo '<span class="aea-headline-rotate" style="--aea-rotate-dur: ' . esc_attr( (string) $duration ) . 's;" aria-live="polite">';
				foreach ( $words as $idx => $word ) {
					$delay = $idx * ( $duration / $count );
					echo '<span class="aea-headline-word aea-headline-accent" style="animation-delay: ' . esc_attr( sprintf( '%.2fs', $delay ) ) . ';">' . esc_html( $word ) . '</span>';
				}
				echo '<span class="aea-headline-sizer" aria-hidden="true">' . esc_html( $words[0] ) . '</span>';
				echo '</span>';
			}
		}

		if ( '' !== $suffix ) {
			echo ' <span class="aea-headline-static">' . esc_html( $suffix ) . '</span>';
		}
		echo '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Allowlisted tag.
	}
}
