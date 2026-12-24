<?php
/**
 * Title: About page
 * Slug: uwp-kerbit/page-about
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
		'heading' => __( 'About us', 'kerbit-dev' ),
		'text'    => __( 'Say who runs the place and how it started.', 'kerbit-dev' ),
		'height'  => 'short',
	),
	''
);
?>
<!-- wp:pattern {"slug":"uwp-kerbit/section-story"} /-->
<!-- wp:pattern {"slug":"uwp-kerbit/section-team"} /-->
<!-- wp:pattern {"slug":"uwp-kerbit/section-quote"} /-->
<!-- wp:pattern {"slug":"uwp-kerbit/section-questions"} /-->
<!-- wp:pattern {"slug":"uwp-kerbit/section-cta"} /-->
