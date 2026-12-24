<?php
/**
 * Title: Story beside a picture
 * Slug: uwp-kerbit/section-story
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/media-text',
	array(
		'align'   => 'full',
		'heading' => __( 'Where we cook', 'kerbit-dev' ),
		'text'    => __( 'Tell guests what makes your kitchen yours, and who stands in it.', 'kerbit-dev' ),
	),
	''
);
