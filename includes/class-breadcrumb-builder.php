<?php
declare( strict_types=1 );

namespace AEA\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds SEO-friendly breadcrumb trail items for standard WordPress contexts.
 */
final class Breadcrumb_Builder {

	/**
	 * Build an ordered array of breadcrumb items for the current request.
	 *
	 * @param string $home_text    Label for the home item.
	 * @param bool   $show_current Whether to include the current page/term item.
	 * @return array<int, array{label: string, url: string}>
	 */
	public static function build( string $home_text, bool $show_current ): array {
		$items = [
			[
				'label' => $home_text,
				'url'   => home_url( '/' ),
			],
		];

		if ( is_front_page() ) {
			return $items;
		}

		if ( is_home() && $show_current ) {
			$blog_id = (int) get_option( 'page_for_posts' );
			$items[] = [ 'label' => $blog_id > 0 ? get_the_title( $blog_id ) : __( 'Blog', 'aea' ), 'url' => '' ];
		} elseif ( is_single() ) {
			self::append_single( $items, $show_current );
		} elseif ( is_page() ) {
			self::append_page( $items, $show_current );
		} elseif ( ( is_category() || is_tag() || is_tax() ) && $show_current ) {
			$term = get_queried_object();
			if ( $term instanceof \WP_Term ) {
				$items[] = [ 'label' => $term->name, 'url' => '' ];
			}
		} elseif ( is_search() && $show_current ) {
			$items[] = [ 'label' => sprintf( __( 'Search: %s', 'aea' ), get_search_query() ), 'url' => '' ];
		} elseif ( is_404() && $show_current ) {
			$items[] = [ 'label' => __( '404 Not Found', 'aea' ), 'url' => '' ];
		} elseif ( is_archive() && $show_current ) {
			$items[] = [ 'label' => wp_strip_all_tags( get_the_archive_title() ), 'url' => '' ];
		}

		return $items;
	}

	/**
	 * Append category/CPT archive and current single post items.
	 *
	 * @param array<int, array{label: string, url: string}> $items        Trail array passed by reference.
	 * @param bool                                          $show_current Include current post title.
	 */
	private static function append_single( array &$items, bool $show_current ): void {
		$post = get_queried_object();
		if ( ! $post instanceof \WP_Post ) {
			return;
		}

		if ( 'post' === $post->post_type ) {
			$cats = get_the_category( $post->ID );
			if ( ! empty( $cats ) && $cats[0] instanceof \WP_Term ) {
				$link = get_category_link( $cats[0]->term_id );
				if ( ! is_wp_error( $link ) ) {
					$items[] = [ 'label' => $cats[0]->name, 'url' => (string) $link ];
				}
			}
		} else {
			$pt_obj  = get_post_type_object( $post->post_type );
			$archive = get_post_type_archive_link( $post->post_type );
			if ( $pt_obj && $archive ) {
				$items[] = [ 'label' => $pt_obj->labels->name, 'url' => (string) $archive ];
			}
		}

		if ( $show_current ) {
			$items[] = [ 'label' => get_the_title( $post->ID ), 'url' => '' ];
		}
	}

	/**
	 * Append ancestor pages and current page title.
	 *
	 * @param array<int, array{label: string, url: string}> $items        Trail array passed by reference.
	 * @param bool                                          $show_current Include current page title.
	 */
	private static function append_page( array &$items, bool $show_current ): void {
		$post = get_queried_object();
		if ( ! $post instanceof \WP_Post ) {
			return;
		}

		foreach ( array_reverse( get_post_ancestors( $post->ID ) ) as $ancestor_id ) {
			$items[] = [ 'label' => get_the_title( $ancestor_id ), 'url' => (string) get_permalink( $ancestor_id ) ];
		}

		if ( $show_current ) {
			$items[] = [ 'label' => get_the_title( $post->ID ), 'url' => '' ];
		}
	}
}
