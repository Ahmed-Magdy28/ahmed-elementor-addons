<?php
declare( strict_types=1 );

namespace AEA\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads and registers core and conditional WooCommerce Elementor widgets.
 */
final class Widget_Registry {

	/**
	 * Register all active AEA widgets with Elementor's Widgets_Manager.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_all( \Elementor\Widgets_Manager $widgets_manager ): void {
		$core_widgets = [
			'class-widget-nav-menu.php'             => '\AEA\Widgets\Nav_Menu',
			'class-widget-pricing-table.php'        => '\AEA\Widgets\Pricing_Table',
			'class-widget-testimonials.php'         => '\AEA\Widgets\Testimonials',
			'class-widget-post-grid.php'            => '\AEA\Widgets\Post_Grid',
			'class-widget-flip-box.php'             => '\AEA\Widgets\Flip_Box',
			'class-widget-cta-banner.php'           => '\AEA\Widgets\CTA_Banner',
			'class-widget-team-member.php'          => '\AEA\Widgets\Team_Member',
			'class-widget-price-list.php'           => '\AEA\Widgets\Price_List',
			'class-widget-accordion.php'            => '\AEA\Widgets\Accordion',
			'class-widget-hero-slides.php'          => '\AEA\Widgets\Hero_Slides',
			'class-widget-before-after.php'         => '\AEA\Widgets\Before_After',
			'class-widget-animated-headline.php'    => '\AEA\Widgets\Animated_Headline',
			'class-widget-countdown.php'            => '\AEA\Widgets\Countdown',
			'class-widget-breadcrumbs.php'          => '\AEA\Widgets\Breadcrumbs',
			'class-widget-contact-form.php'         => '\AEA\Widgets\Contact_Form',
			'class-widget-popup-modal.php'          => '\AEA\Widgets\Popup_Modal',
			'class-widget-live-search.php'          => '\AEA\Widgets\Live_Search',
			'class-widget-icon-box.php'             => '\AEA\Widgets\Icon_Box',
			'class-widget-progress-bar.php'         => '\AEA\Widgets\Progress_Bar',
			'class-widget-counter.php'              => '\AEA\Widgets\Counter',
			'class-widget-gallery.php'              => '\AEA\Widgets\Gallery',
			'class-widget-tabs.php'                 => '\AEA\Widgets\Tabs',
			'class-widget-divider.php'              => '\AEA\Widgets\Divider',
			'class-widget-social-icons.php'         => '\AEA\Widgets\Social_Icons',
			'class-widget-alert.php'                => '\AEA\Widgets\Alert',
			'class-widget-back-to-top.php'          => '\AEA\Widgets\Back_To_Top',
			'class-widget-blockquote.php'           => '\AEA\Widgets\Blockquote',
			'class-widget-progress-tracker.php'     => '\AEA\Widgets\Progress_Tracker',
			'class-widget-toc.php'                  => '\AEA\Widgets\TOC',
			'class-widget-off-canvas.php'           => '\AEA\Widgets\Off_Canvas',
			'class-widget-share-buttons.php'        => '\AEA\Widgets\Share_Buttons',
			'class-widget-login.php'                => '\AEA\Widgets\Login',
			'class-widget-hotspot.php'              => '\AEA\Widgets\Hotspot',
			'class-widget-video-playlist.php'       => '\AEA\Widgets\Video_Playlist',
			'class-widget-template-embed.php'       => '\AEA\Widgets\Template_Embed',
			'class-widget-code-highlight.php'       => '\AEA\Widgets\Code_Highlight',
			'class-widget-paypal-button.php'        => '\AEA\Widgets\PayPal_Button',
			'class-widget-stripe-button.php'        => '\AEA\Widgets\Stripe_Button',
			'class-widget-lottie.php'               => '\AEA\Widgets\Lottie',
			'class-widget-facebook-embed.php'       => '\AEA\Widgets\Facebook_Embed',
			'class-widget-post-meta.php'            => '\AEA\Widgets\Post_Meta',
			'class-widget-author-box.php'           => '\AEA\Widgets\Author_Box',
			'class-widget-post-navigation.php'      => '\AEA\Widgets\Post_Navigation',
			'class-widget-sitemap.php'              => '\AEA\Widgets\Sitemap',
			'class-widget-reviews.php'              => '\AEA\Widgets\Reviews',
			'class-widget-testimonial-carousel.php' => '\AEA\Widgets\Testimonial_Carousel',
			'class-widget-media-carousel.php'       => '\AEA\Widgets\Media_Carousel',
			'class-widget-dual-heading.php'         => '\AEA\Widgets\Dual_Heading',
			'class-widget-content-toggle.php'       => '\AEA\Widgets\Content_Toggle',
			'class-widget-timeline.php'             => '\AEA\Widgets\Timeline',
			'class-widget-info-list.php'            => '\AEA\Widgets\Info_List',
			'class-widget-logo-marquee.php'         => '\AEA\Widgets\Logo_Marquee',
			'class-widget-whatsapp-fab.php'         => '\AEA\Widgets\WhatsApp_FAB',
			'class-widget-copy-box.php'             => '\AEA\Widgets\Copy_Box',
			'class-widget-reading-mode.php'         => '\AEA\Widgets\Reading_Mode',
		];

		$this->load_map( $widgets_manager, 'widgets/', $core_widgets );

		if ( class_exists( 'WooCommerce' ) ) {
			$woo_widgets = [
				'class-widget-wc-product-grid.php'  => '\AEA\Widgets\WooCommerce\WC_Product_Grid',
				'class-widget-wc-categories.php'    => '\AEA\Widgets\WooCommerce\WC_Categories',
				'class-widget-wc-mini-cart.php'     => '\AEA\Widgets\WooCommerce\WC_Mini_Cart',
				'class-widget-wc-add-to-cart.php'   => '\AEA\Widgets\WooCommerce\WC_Add_To_Cart',
				'class-widget-wc-product-card.php'  => '\AEA\Widgets\WooCommerce\WC_Product_Card',
				'class-widget-wc-featured-sale.php' => '\AEA\Widgets\WooCommerce\WC_Featured_Sale',
				'class-woo-archive-products.php'    => '\AEA\Widgets\Woo\Archive_Products',
				'class-woo-archive-description.php' => '\AEA\Widgets\Woo\Archive_Description',
				'class-woo-breadcrumbs.php'         => '\AEA\Widgets\Woo\Woo_Breadcrumbs',
				'class-woo-pages.php'               => '\AEA\Widgets\Woo\Woo_Pages',
				'class-woo-product-title.php'       => '\AEA\Widgets\Woo\Product_Title',
				'class-woo-product-images.php'      => '\AEA\Widgets\Woo\Product_Images',
				'class-woo-product-price.php'       => '\AEA\Widgets\Woo\Product_Price',
				'class-woo-add-to-cart.php'         => '\AEA\Widgets\Woo\Add_To_Cart',
				'class-woo-product-rating.php'      => '\AEA\Widgets\Woo\Product_Rating',
				'class-woo-product-stock.php'       => '\AEA\Widgets\Woo\Product_Stock',
				'class-woo-product-meta.php'        => '\AEA\Widgets\Woo\Product_Meta',
				'class-woo-short-description.php'   => '\AEA\Widgets\Woo\Short_Description',
				'class-woo-product-data-tabs.php'   => '\AEA\Widgets\Woo\Product_Data_Tabs',
				'class-woo-additional-info.php'     => '\AEA\Widgets\Woo\Additional_Info',
				'class-woo-product-related.php'     => '\AEA\Widgets\Woo\Product_Related',
				'class-woo-upsells.php'             => '\AEA\Widgets\Woo\Upsells',
				'class-woo-checkout.php'            => '\AEA\Widgets\Woo\Checkout',
				'class-woo-cart.php'                => '\AEA\Widgets\Woo\Cart',
				'class-woo-my-account.php'          => '\AEA\Widgets\Woo\My_Account',
				'class-woo-purchase-summary.php'    => '\AEA\Widgets\Woo\Purchase_Summary',
				'class-woo-notices.php'             => '\AEA\Widgets\Woo\Woo_Notices',
			];
			$this->load_map( $widgets_manager, 'widgets/woocommerce/', $woo_widgets );
		}
	}

	/**
	 * Safely require and register each widget class in the provided map.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @param string                     $relative_dir    Directory relative to plugin root.
	 * @param array<string, string>      $map             Filename to FQCN map.
	 */
	private function load_map( \Elementor\Widgets_Manager $widgets_manager, string $relative_dir, array $map ): void {
		foreach ( $map as $file => $class_name ) {
			$path = AEA_PLUGIN_DIR . $relative_dir . $file;
			if ( is_readable( $path ) ) {
				require_once $path;
				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}
}
