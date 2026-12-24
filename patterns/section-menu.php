<?php
/**
 * Title: Menu on a panel
 * Slug: uwp-kerbit/section-menu
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/menu',
	array(
		'align'       => 'full',
		'background'  => 'var:preset|color|paper',
		'heading'     => __( 'Our menu', 'kerbit-dev' ),
		'note'        => __( 'Ask us about allergens before you order.', 'kerbit-dev' ),
		'show_filter' => true,
	),
	''
);
