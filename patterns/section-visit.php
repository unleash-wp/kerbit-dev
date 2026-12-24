<?php
/**
 * Title: Address and opening hours
 * Slug: uwp-kerbit/section-visit
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/visit',
	array(
		'align'   => 'full',
		'heading' => __( 'Find us', 'kerbit-dev' ),
		'text'    => __( 'Name the nearest stop and say whether the entrance is step free.', 'kerbit-dev' ),
		'action'  => 'reserve',
	),
	''
);
