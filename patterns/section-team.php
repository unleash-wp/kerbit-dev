<?php
/**
 * Title: Team
 * Slug: uwp-kerbit/section-team
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/team',
	array(
		'align'   => 'full',
		'heading' => __( 'The people who cook for you', 'kerbit-dev' ),
		'text'    => __( 'Say in one or two sentences who looks after your guests.', 'kerbit-dev' ),
		'name_1'  => __( 'First name', 'kerbit-dev' ),
		'role_1'  => __( 'Job', 'kerbit-dev' ),
		'line_1'  => __( 'One personal sentence about this person.', 'kerbit-dev' ),
		'name_2'  => __( 'Second name', 'kerbit-dev' ),
		'role_2'  => __( 'Job', 'kerbit-dev' ),
		'line_2'  => __( 'One personal sentence about this person.', 'kerbit-dev' ),
	),
	''
);
