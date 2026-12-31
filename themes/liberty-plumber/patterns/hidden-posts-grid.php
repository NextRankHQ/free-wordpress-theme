<?php
/**
 * Title: Posts Grid
 * Slug: liberty-plumber/hidden-posts-grid
 * Inserter: no
 *
 * @package LibertyPlumber
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"align":"wide"} -->
<div class="wp-block-query alignwide">
	<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3}} -->
		<!-- wp:group {"style":{"spacing":{"padding":{"top":"1.75rem","bottom":"1.75rem","left":"1.6rem","right":"1.6rem"}}},"className":"is-style-libertyplumber-card-interactive","layout":{"type":"constrained"}} -->
		<div class="wp-block-group is-style-libertyplumber-card-interactive" style="padding-top:1.75rem;padding-right:1.6rem;padding-bottom:1.75rem;padding-left:1.6rem">
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","style":{"border":{"radius":"8px"},"spacing":{"margin":{"bottom":"1rem"}}}} /-->
			<!-- wp:post-terms {"term":"category","style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.04em"}},"fontSize":"xs"} /-->
			<!-- wp:post-title {"level":2,"isLink":true,"style":{"spacing":{"margin":{"top":"0.55rem","bottom":"0.65rem"}}},"fontSize":"x-large"} /-->
			<!-- wp:post-excerpt {"moreText":"<?php esc_attr_e( 'Read more', 'liberty-plumber' ); ?>","excerptLength":24,"textColor":"slate-muted","fontSize":"small"} /-->
			<!-- wp:post-date {"isLink":true,"textColor":"slate-muted","fontSize":"xs"} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Nothing has been published here yet.', 'liberty-plumber' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->

	<!-- wp:query-pagination {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} -->
		<!-- wp:query-pagination-previous /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next /-->
	<!-- /wp:query-pagination -->
</div>
<!-- /wp:query -->
