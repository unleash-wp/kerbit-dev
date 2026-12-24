<?php
/**
 * Title: Quote
 * Slug: uwp-kerbit/section-quote
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/quote',
	array(
		'align'  => 'full',
		'quote'  => __( 'Put a sentence here that a guest really said.', 'kerbit-dev' ),
		'author' => __( 'Name of the guest', 'kerbit-dev' ),
	),
	''
);
