<?php
/**
 * Theme Setup, Block Pattern Categories, and Custom Block Styles.
 *
 * @package LibertyPlumber
 * @since   1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up theme defaults and registers support for WordPress features.
 *
 * @return void
 */
function libertyplumber_setup(): void {
	load_theme_textdomain( 'liberty-plumber', LIBERTYPLUMBER_DIR . '/languages' );

	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 76,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_editor_style(
		array(
			'assets/css/main.css',
			'assets/css/editor.css',
		)
	);
}
add_action( 'after_setup_theme', 'libertyplumber_setup' );

/**
 * Registers custom block pattern categories for plumbing contractors.
 *
 * @return void
 */
function libertyplumber_register_pattern_categories(): void {
	$categories = array(
		'liberty-plumber-pages'      => array(
			'label'       => __( 'Liberty Plumber: Full Page Layouts', 'liberty-plumber' ),
			'description' => __( 'Complete plumbing contractor page layouts ready to customize.', 'liberty-plumber' ),
		),
		'liberty-plumber-heroes'     => array(
			'label'       => __( 'Liberty Plumber: Heroes & Dispatch Banners', 'liberty-plumber' ),
			'description' => __( 'High-trust plumbing hero sections and 24/7 emergency dispatch callouts.', 'liberty-plumber' ),
		),
		'liberty-plumber-services'   => array(
			'label'       => __( 'Liberty Plumber: Services, Techs & Projects', 'liberty-plumber' ),
			'description' => __( 'Plumbing service grids, technician profiles, and before/after repipe comparisons.', 'liberty-plumber' ),
		),
		'liberty-plumber-conversion' => array(
			'label'       => __( 'Liberty Plumber: Coupons, Membership & Booking', 'liberty-plumber' ),
			'description' => __( 'Service specials, water heater comparisons, membership plans, FAQs, and dispatch CTAs.', 'liberty-plumber' ),
		),
	);

	foreach ( $categories as $slug => $args ) {
		register_block_pattern_category( $slug, $args );
	}
}
add_action( 'init', 'libertyplumber_register_pattern_categories', 9 );

/**
 * Registers custom block style variations used across plumbing patterns.
 *
 * @return void
 */
function libertyplumber_register_block_styles(): void {
	register_block_style(
		'core/group',
		array(
			'name'  => 'libertyplumber-card',
			'label' => __( 'Service Card', 'liberty-plumber' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'libertyplumber-card-interactive',
			'label' => __( 'Interactive Lift Card', 'liberty-plumber' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'libertyplumber-coupon',
			'label' => __( 'Dashed Coupon Card', 'liberty-plumber' ),
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'  => 'libertyplumber-checks',
			'label' => __( 'Plumbing Checkmarks', 'liberty-plumber' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'libertyplumber-soft',
			'label' => __( 'Soft Copper Pill', 'liberty-plumber' ),
		)
	);

	register_block_style(
		'core/details',
		array(
			'name'  => 'libertyplumber-faq',
			'label' => __( 'Plumbing FAQ Card', 'liberty-plumber' ),
		)
	);
}
add_action( 'init', 'libertyplumber_register_block_styles' );

/**
 * Displays a "Comments are closed." notice when a post has existing comments
 * and comments are subsequently closed (Theme Unit Test 7.16).
 *
 * @return void
 */
function libertyplumber_comments_closed_notice(): void {
	if ( is_single() && ! post_password_required() && get_comments_number() > 0 ) {
		echo '<p class="no-comments has-slate-muted-color has-text-color has-small-font-size">' . esc_html__( 'Comments are closed.', 'liberty-plumber' ) . '</p>';
	}
}
add_action( 'comment_form_comments_closed', 'libertyplumber_comments_closed_notice' );

/**
 * Ensures classic multi-page posts using <!--nextpage--> render pagination links
 * cleanly inside the Block Theme post-content block (Theme Unit Test 7.1).
 *
 * @param string $block_content The block content.
 * @return string
 */
function libertyplumber_classic_multipage_links( string $block_content ): string {
	if ( ! is_singular() || post_password_required() || str_contains( $block_content, 'page-links' ) || str_contains( $block_content, 'post-nav-links' ) ) {
		return $block_content;
	}

	$pagination = wp_link_pages(
		array(
			'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Content pages', 'liberty-plumber' ) . '"><span class="page-links-title">' . esc_html__( 'Pages:', 'liberty-plumber' ) . '</span>',
			'after'  => '</nav>',
			'echo'   => false,
		)
	);

	return $block_content . $pagination;
}
add_filter( 'render_block_core/post-content', 'libertyplumber_classic_multipage_links' );
