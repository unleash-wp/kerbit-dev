<?php
/**
 * Title: Menu page
 * Slug: uwp-kerbit/page-menu
 * Categories: uwp-kerbit-pages
 * Block Types: core/post-content
 * Post Types: page
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/hero',
	array(
		'align'   => 'full',
		'heading' => __( 'Menu', 'kerbit-dev' ),
		'text'    => __( 'Say how often the menu changes.', 'kerbit-dev' ),
		'height'  => 'short',
	),
	''
);
?>
<!-- wp:pattern {"slug":"uwp-kerbit/section-menu"} /-->
<!-- wp:pattern {"slug":"uwp-kerbit/section-cta"} /-->
