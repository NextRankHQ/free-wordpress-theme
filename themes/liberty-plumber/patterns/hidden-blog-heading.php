<?php
/**
 * Title: Blog Heading
 * Slug: liberty-plumber/hidden-blog-heading
 * Inserter: no
 *
 * @package LibertyPlumber
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"0.65rem"}}}} -->
<h1 class="wp-block-heading" style="margin-top:0;margin-bottom:0.65rem"><?php esc_html_e( 'Plumbing tips and company news', 'liberty-plumber' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"slate-muted"} -->
<p class="has-slate-muted-color has-text-color"><?php esc_html_e( 'Maintenance advice, project stories, and updates from our team.', 'liberty-plumber' ); ?></p>
<!-- /wp:paragraph -->
