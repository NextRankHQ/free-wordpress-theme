<?php
/**
 * Title: Licensing, Warranty & Financing Bar
 * Slug: liberty-plumber/trust-credentials-bar
 * Categories: liberty-plumber-conversion
 * Viewport Width: 1400
 * Description: Contractor licensing, code compliance, warranty, and homeowner payment option pills.
 *
 * @package LibertyPlumber
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"clamp(1.25rem, 4vw, 2.5rem)","right":"clamp(1.25rem, 4vw, 2.5rem)"},"margin":{"top":"0","bottom":"0"}},"border":{"top":{"color":"var:preset|color|hairline","width":"1px"},"bottom":{"color":"var:preset|color|hairline","width":"1px"}}},"backgroundColor":"linen","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-linen-background-color has-background" style="border-top-color:var(--wp--preset--color--hairline);border-top-width:1px;border-bottom-color:var(--wp--preset--color--hairline);border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:clamp(1.25rem, 4vw, 2.5rem);padding-bottom:var(--wp--preset--spacing--60);padding-left:clamp(1.25rem, 4vw, 2.5rem)">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"align":"center","textColor":"slate-muted","fontSize":"small"} -->
		<p class="has-text-align-center has-slate-muted-color has-text-color has-small-font-size"><strong><?php esc_html_e( 'LICENSED, BONDED & CODE-COMPLIANT', 'liberty-plumber' ); ?></strong> — <?php esc_html_e( 'Permit-ready installations, written workmanship warranties & flexible monthly payment options', 'liberty-plumber' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:columns {"isStackedOnMobile":false,"className":"libertyplumber-badges","style":{"spacing":{"margin":{"top":"1.35rem","bottom":"1.25rem"},"blockGap":{"top":"0.85rem","left":"0.85rem"}}}} -->
		<div class="wp-block-columns is-not-stacked-on-mobile libertyplumber-badges" style="margin-top:1.35rem;margin-bottom:1.25rem">
			<!-- wp:column -->
			<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"libertyplumber-badge-pill"} --><p class="has-text-align-center libertyplumber-badge-pill"><?php esc_html_e( 'State Licensed (#000000)', 'liberty-plumber' ); ?></p><!-- /wp:paragraph --></div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"libertyplumber-badge-pill"} --><p class="has-text-align-center libertyplumber-badge-pill"><?php esc_html_e( 'Fully Bonded & Insured', 'liberty-plumber' ); ?></p><!-- /wp:paragraph --></div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"libertyplumber-badge-pill"} --><p class="has-text-align-center libertyplumber-badge-pill"><?php esc_html_e( 'Upfront Written Pricing', 'liberty-plumber' ); ?></p><!-- /wp:paragraph --></div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"libertyplumber-badge-pill"} --><p class="has-text-align-center libertyplumber-badge-pill"><?php esc_html_e( 'Code-Compliant Permits', 'liberty-plumber' ); ?></p><!-- /wp:paragraph --></div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"libertyplumber-badge-pill"} --><p class="has-text-align-center libertyplumber-badge-pill"><?php esc_html_e( 'Major Cards Accepted', 'liberty-plumber' ); ?></p><!-- /wp:paragraph --></div>
			<!-- /wp:column -->
			<!-- wp:column -->
			<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"libertyplumber-badge-pill"} --><p class="has-text-align-center libertyplumber-badge-pill"><?php esc_html_e( 'Monthly Payment Plans', 'liberty-plumber' ); ?></p><!-- /wp:paragraph --></div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
		<p class="has-text-align-center has-small-font-size"><?php esc_html_e( 'Want annual water heater flushing and priority dispatch? Explore our', 'liberty-plumber' ); ?> <a href="#"><strong><?php esc_html_e( 'Home Plumbing Care Membership Plan ($19/mo equivalent)', 'liberty-plumber' ); ?></strong></a> <?php esc_html_e( 'with annual 65-point inspection included.', 'liberty-plumber' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
