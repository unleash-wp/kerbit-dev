<?php
/**
 * Title: Index of courses
 * Slug: uwp-kerbit/section-courses
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/courses',
	array(
		'align'   => 'full',
		'heading' => __( 'What we serve', 'kerbit-dev' ),
	),
	''
);
