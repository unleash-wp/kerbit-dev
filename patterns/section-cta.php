<?php
/**
 * Title: Call to action
 * Slug: uwp-kerbit/section-cta
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/cta',
	array(
		'align'   => 'full',
		'heading' => __( 'Reserve your table', 'kerbit-dev' ),
		'text'    => __( 'Say how guests reach you at short notice.', 'kerbit-dev' ),
		'action'  => 'reserve',
	),
	''
);
