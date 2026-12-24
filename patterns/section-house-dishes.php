<?php
/**
 * Title: House dishes to slide through
 * Slug: uwp-kerbit/section-house-dishes
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/house-dishes',
	array(
		'align'   => 'full',
		'heading' => __( 'Dishes of the house', 'kerbit-dev' ),
		'text'    => __( 'Mark a dish as house dish and give it a photo. It then shows up here.', 'kerbit-dev' ),
	),
	''
);
