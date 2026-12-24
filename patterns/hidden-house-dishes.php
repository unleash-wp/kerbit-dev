<?php
/**
 * Title: More house dishes
 * Slug: uwp-kerbit/hidden-house-dishes
 * Categories: uwp-kerbit
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/house-dishes',
	array(
		'align'   => 'full',
		'heading' => __( 'More house dishes', 'kerbit-dev' ),
	),
	''
);
