<?php
/**
 * Title: Plumbing Hero with Upfront Pricing & Tankless Illustration
 * Slug: liberty-plumber/hero-dispatch
 * Categories: liberty-plumber-heroes, banner
 * Viewport Width: 1400
 * Description: Dark plumbing contractor hero with two calls to action, an installation illustration, and a three-column facts row.
 *
 * @package LibertyPlumber
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"libertyplumber-hero","style":{"spacing":{"padding":{"top":"clamp(3rem, 6vw, 5rem)","bottom":"2rem","left":"clamp(1.25rem, 4vw, 2.5rem)","right":"clamp(1.25rem, 4vw, 2.5rem)"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"navy","textColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull libertyplumber-hero has-surface-color has-navy-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:clamp(3rem, 6vw, 5rem);padding-right:clamp(1.25rem, 4vw, 2.5rem);padding-bottom:2rem;padding-left:clamp(1.25rem, 4vw, 2.5rem)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"2.5rem","left":"3.5rem"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"56%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%">
			<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"1.15rem"}}},"textColor":"surface"} -->
			<h1 class="wp-block-heading has-surface-color has-text-color" style="margin-top:0;margin-bottom:1.15rem"><?php esc_html_e( 'Plumbing repairs, priced in writing before we start.', 'liberty-plumber' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"linen","fontSize":"large"} -->
			<p class="has-linen-color has-text-color has-large-font-size"><?php esc_html_e( 'Burst pipes, blocked drains, water heaters, and whole-home repiping. You see every option and its price before any work begins.', 'liberty-plumber' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"1.85rem"},"blockGap":"0.85rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
			<div class="wp-block-buttons" style="margin-top:1.85rem">
				<!-- wp:button {"backgroundColor":"copper","textColor":"surface"} -->
				<div class="wp-block-button"><a class="wp-block-button__link has-surface-color has-copper-background-color has-text-color has-background wp-element-button" href="#"><?php esc_html_e( 'Request an estimate', 'liberty-plumber' ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"textColor":"navy","className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-navy-color has-text-color wp-element-button" href="#"><?php esc_html_e( 'Call (000) 000-0000', 'liberty-plumber' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"8px"}}} -->
			<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/plumber-hero.svg' ); ?>" alt="<?php esc_attr_e( 'Illustration of a tankless water heater connected to a copper manifold', 'liberty-plumber' ); ?>" style="border-radius:8px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"align":"wide","className":"libertyplumber-hero-facts","style":{"spacing":{"margin":{"top":"clamp(2.5rem, 5vw, 4rem)","bottom":"0"},"padding":{"top":"1.5rem"},"blockGap":{"top":"1rem","left":"2.5rem"}}}} -->
	<div class="wp-block-columns alignwide libertyplumber-hero-facts" style="margin-top:clamp(2.5rem, 5vw, 4rem);margin-bottom:0;padding-top:1.5rem">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><strong><?php esc_html_e( 'Flat-rate pricing', 'liberty-plumber' ); ?></strong><br><?php esc_html_e( 'You approve the estimate before work begins.', 'liberty-plumber' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><strong><?php esc_html_e( 'Stocked trucks', 'liberty-plumber' ); ?></strong><br><?php esc_html_e( 'Parts on board for common drain, valve, and heater repairs.', 'liberty-plumber' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><strong><?php esc_html_e( 'Clean work areas', 'liberty-plumber' ); ?></strong><br><?php esc_html_e( 'Shoe covers, drop cloths, and a full cleanup.', 'liberty-plumber' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
