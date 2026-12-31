<?php
/**
 * Title: Post Tags & Navigation
 * Slug: liberty-plumber/hidden-post-footer
 * Inserter: no
 *
 * @package LibertyPlumber
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:post-terms {"term":"post_tag","prefix":"<?php esc_attr_e( 'Topics:', 'liberty-plumber' ); ?> ","style":{"spacing":{"margin":{"top":"2rem"}}},"fontSize":"small"} /-->

<!-- wp:group {"tagName":"nav","ariaLabel":"<?php esc_attr_e( 'Post navigation', 'liberty-plumber' ); ?>","style":{"spacing":{"margin":{"top":"2.5rem"},"padding":{"top":"1.5rem","bottom":"1.5rem"}},"border":{"top":{"color":"var:preset|color|hairline","width":"1px"},"bottom":{"color":"var:preset|color|hairline","width":"1px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<nav class="wp-block-group" aria-label="<?php esc_attr_e( 'Post navigation', 'liberty-plumber' ); ?>" style="border-top-color:var(--wp--preset--color--hairline);border-top-width:1px;border-bottom-color:var(--wp--preset--color--hairline);border-bottom-width:1px;margin-top:2.5rem;padding-top:1.5rem;padding-bottom:1.5rem">
	<!-- wp:post-navigation-link {"type":"previous","showTitle":true,"arrow":"arrow"} /-->
	<!-- wp:post-navigation-link {"showTitle":true,"arrow":"arrow"} /-->
</nav>
<!-- /wp:group -->
