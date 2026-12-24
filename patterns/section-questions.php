<?php
/**
 * Title: Questions
 * Slug: uwp-kerbit/section-questions
 * Categories: uwp-kerbit
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
echo get_comment_delimited_block_content(
	'uwp-kerbit/questions',
	array(
		'align'      => 'full',
		'heading'    => __( 'Good to know', 'kerbit-dev' ),
		'question_1' => __( 'What do guests ask you most?', 'kerbit-dev' ),
		'answer_1'   => __( 'Answer it here in one or two sentences.', 'kerbit-dev' ),
		'question_2' => __( 'What should they know before they come?', 'kerbit-dev' ),
		'answer_2'   => __( 'Write it the way you would say it at the door.', 'kerbit-dev' ),
	),
	''
);
