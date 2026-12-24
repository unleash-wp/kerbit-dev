<?php
/**
 * Block: Questions and answers.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/questions',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Questions and answers', 'kerbit-dev' ),
	'description'  => __( 'A heading beside up to eight questions. Each opens to show its answer, and search engines read them as questions and answers.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'editor-help',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'    => 'panel',
	'easy_fields'  => uwp_kerbit_content_fields()
	+ uwp_kerbit_question_fields(),
	'example'      => array(
		'attributes' => array(
			'heading'    => __( 'Good to know', 'kerbit-dev' ),
			'question_1' => __( 'Are children welcome?', 'kerbit-dev' ),
			'answer_1'   => __( 'Yes, at every table. We have high chairs and smaller plates.', 'kerbit-dev' ),
			'question_2' => __( 'Do you cook for allergies?', 'kerbit-dev' ),
			'answer_2'   => __( 'Call us the day before, so the kitchen has time to prepare.', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-words', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
