<?php
/**
 * Title: Visit page
 * Slug: uwp-kerbit/page-visit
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
		'heading' => __( 'Visit', 'kerbit-dev' ),
		'text'    => __( 'Say where guests find you.', 'kerbit-dev' ),
		'height'  => 'short',
	),
	''
);
?>
<!-- wp:pattern {"slug":"uwp-kerbit/section-visit"} /-->
