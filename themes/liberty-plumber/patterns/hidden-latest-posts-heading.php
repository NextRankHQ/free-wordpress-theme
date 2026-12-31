<?php
/**
 * Title: Latest Posts Heading
 * Slug: liberty-plumber/hidden-latest-posts-heading
 * Inserter: no
 *
 * @package LibertyPlumber
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:heading {"align":"wide","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|50"}}}} -->
<h2 class="wp-block-heading alignwide" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e( 'Tips and news', 'liberty-plumber' ); ?></h2>
<!-- /wp:heading -->
