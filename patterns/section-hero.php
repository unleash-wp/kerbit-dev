<?php
/**
 * Title: Opening with a large picture
 * Slug: uwp-kerbit/section-hero
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/hero',
	array(
		'align'       => 'full',
		'heading'     => __( 'A table is waiting for you', 'kerbit-dev' ),
		'text'        => __( 'Say in one sentence what guests can expect.', 'kerbit-dev' ),
		'action'      => 'reserve',
		'second_link' => array( 'title' => __( 'See the menu', 'kerbit-dev' ), 'url' => get_post_type_archive_link( 'uwp_dish' ) ),
		'show_status' => true,
	),
	''
);
