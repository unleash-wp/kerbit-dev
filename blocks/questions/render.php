<?php
/**
 * Questions and answers: the output. The accordion of WordPress opens and closes the answers.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$root  = 'wp-block-uwp-kerbit-questions';
$items = '';
for ( $number = 1; $number <= UWP_KERBIT_QUESTIONS; $number++ ) {
	$question = trim( uwp_kerbit_text( "question_$number", $block ) );
	$answer   = trim( uwp_kerbit_text( "answer_$number", $block ) );
	if ( '' === $question || '' === $answer ) {
		continue;
	}
	uwp_kerbit_seen( 'question', array( 'question' => uwp_kerbit_words_of( $question ), 'answer' => uwp_kerbit_words_of( $answer ) ) );
	$items .= sprintf(
		'<!-- wp:accordion-item --><div class="wp-block-accordion-item">
		<!-- wp:accordion-heading --><h3 class="wp-block-accordion-heading has-icon has-icon-right uwp-title uwp-title--card"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">%1$s</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3><!-- /wp:accordion-heading -->
		<!-- wp:accordion-panel --><div role="region" class="wp-block-accordion-panel">%2$s</div><!-- /wp:accordion-panel -->
		</div><!-- /wp:accordion-item -->',
		esc_html( $question ),
		wpautop( esc_html( $answer ) )
	);
}

$heading = uwp_kerbit_text( 'heading', $block );
if ( '' === $heading . $items ) {
	return;
}

$copy = uwp_kerbit_element( 'h2', $heading, 'uwp-title uwp-title--section' ) . uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'uwp-text uwp-text--quiet' );
$copy = '' === $copy ? '' : uwp_kerbit_words( $copy, '', 'uwp-reveal' );
if ( '' !== $items ) {
	$items = do_blocks( '<!-- wp:accordion --><div role="group" class="wp-block-accordion">' . $items . '</div><!-- /wp:accordion -->' );
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' ) ); ?>>
	<?php echo $copy . uwp_kerbit_box( $items, "{$root}__list uwp-reveal" ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers and WordPress. ?>
</section>
