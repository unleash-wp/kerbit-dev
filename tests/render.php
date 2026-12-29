<?php
/**
 * Behaviour checks, run with `wp eval-file` on a test copy, never on a site someone uses.
 * Everything runs in one transaction. The database takes it back at the end, also when the test breaks off.
 * With --skip-plugins=easy-fields the same file checks the site without the plugin.
 */

global $wpdb;
$engines = $wpdb->get_col( "SELECT DISTINCT engine FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name LIKE '{$wpdb->prefix}%'" );
if ( array( 'InnoDB' ) !== $engines ) {
	echo "The tables need InnoDB, otherwise this test would leave its values behind.\n";
	exit( 1 );
}
$own_options = static fn() => $wpdb->get_results( "SELECT option_name, option_value FROM $wpdb->options WHERE option_name LIKE '%uwp\\_ember\\_%' ORDER BY option_name", OBJECT_K );
$before      = $own_options();
$wpdb->query( 'SET autocommit = 0' );

// A value that did not exist is deleted again. Easy Fields locks a field whose option is there without its mark.
$restore = static function ( array $values ) {
	foreach ( $values as $name => $value ) {
		null === $value ? delete_option( $name ) : update_option( $name, $value );
	}
};

$fails  = 0;
$with   = defined( 'EASY_FIELDS_VERSION' );
$check  = static function ( $ok, $label ) use ( &$fails ) {
	if ( ! $ok ) {
		++$fails;
		echo "FAIL $label\n";
	}
};
$render = static fn( $name, $attrs = array() ) => render_block(
	array( 'blockName' => "uwp-kerbit/$name", 'attrs' => $attrs, 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() )
);
// Phone and email are written in code against collectors. A browser reads them like this.
$read   = static fn( $html ) => html_entity_decode( $html, ENT_QUOTES );
$evil   = '"><script>alert(1)</script>';
$bad    = array( 'url' => 'javascript:alert(1)', 'title' => 'Bad' );
$good   = array( 'url' => 'https://example.com/x', 'title' => 'Good ' . $evil, 'opensInNewTab' => true );

foreach ( array_map( 'basename', glob( get_template_directory() . '/blocks/*', GLOB_ONLYDIR ) ) as $name ) {
	$definition = require get_theme_file_path( "blocks/$name/block.php" );
	if ( isset( $definition['extends'] ) ) {
		$fields = array_diff_key( $definition['easy_fields'], WP_Block_Type_Registry::get_instance()->get_registered( $definition['extends'] )->attributes );
		$check( ! $with || ! $fields, "$name adds its fields to {$definition['extends']}" );
		continue;
	}
	$type = WP_Block_Type_Registry::get_instance()->get_registered( "uwp-kerbit/$name" );
	$check( $type && preg_grep( "/^uwp-kerbit-$name-style/", $type->style_handles ), "$name registered with its own style" );
	$check( $type && 'uwp_kerbit_render_block' === $type->render_callback || $with, "$name has a named render function" );
}

// A custom property that points to a preset is settled at the root, so a block on its own color has to set it again.
$ground = uwp_kerbit_ground_style( 'var:preset|color|paper' );
foreach ( array( 'text--quiet' => 'muted', 'line--color' => 'line' ) as $custom => $preset ) {
	$check( 1 === preg_match( "/--wp--preset--color--$preset:([^;]+)/", $ground, $color ) && str_contains( "$ground;", ";--wp--custom--$custom:{$color[1]};" ), "$custom follows the color of the block" );
}

$check( str_contains( uwp_kerbit_element( 'h2', 'A table for tonight?', 'x' ), 'A table <span class="uwp-words__together">for tonight?</span></h2>' ), 'the last two short words of a heading stay together' );
$check( ! str_contains( uwp_kerbit_element( 'h2', 'Small plates', 'x' ) . uwp_kerbit_element( 'p', 'A table for tonight?', 'x' ) . uwp_kerbit_element( 'h2', 'A table for the whole restaurant', 'x' ), 'together' ), 'two words, plain text and long words are left alone' );

$check( '<h1 class="a b">Prawns <span class="uwp-words__together">over charcoal</span></h1>' === uwp_kerbit_together( '<h1 class="a b">Prawns over charcoal</h1>' ), 'so does the title of a page' );
$check( '<h3><a href="/">Prawns over charcoal</a></h3>' === uwp_kerbit_together( '<h3><a href="/">Prawns over charcoal</a></h3>' ), 'a title in a list stays as it is' );

// Easy SVG keeps a set alive with only the icons in use. The theme adds the others and no icon twice.
$icons = WP_Icons_Registry::get_instance();
$icons->unregister( 'uwp-kerbit/bread' );
uwp_kerbit_register_icons();
$check( array() === array_filter( array_keys( uwp_kerbit_icon_choices() ), static fn( $name ) => ! $icons->is_registered( $name ) ), 'a half set of icons gets complete' );
$labels = array_filter( $icons->get_registered_icons(), static fn( $icon ) => str_starts_with( $icon['name'], 'ai-labels/' ) );
$check( 6 === count( $labels ) && WP_Icon_Collections_Registry::get_instance()->is_registered( 'ai-labels' ), 'a folder in assets/icons is a set of its own' );
$check( array( get_theme_file_path( 'assets/icons/ai-labels' ) ) === apply_filters( 'easy_svg_pro_source_dirs', array() ), 'Easy SVG Pro hears of the folder' );
$check( ! preg_grep( '#ai#', array_keys( uwp_kerbit_icon_choices() ) ), 'the set of the theme has no AI labels' );
// The signs are pictures of words. As an icon they need a name, all other icons stay silent.
foreach ( array( 'ai-labels/ai' => 'AI', 'ai-labels/ai-generated-light' => 'AI generated', 'ai-labels/ai-modified' => 'AI modified', 'uwp-kerbit/bread' => '' ) as $icon => $name ) {
	$svg = do_blocks( '<!-- wp:icon {"icon":"' . $icon . '"} /-->' );
	$check( str_contains( $svg, '<svg' ) && ( '' === $name ? ! str_contains( $svg, 'aria-label' ) : str_contains( $svg, "aria-label=\"$name\"" ) ), "the icon $icon says: $name" );
}
$check( str_contains( do_blocks( '<!-- wp:icon {"icon":"ai-labels/ai","ariaLabel":"Made by AI"} /-->' ), 'aria-label="Made by AI"' ), 'an own name of an icon stays' );

// The credit of a picture: what is stored, where it is shown, and what the file says about AI.
$folder  = wp_upload_dir();
$pixel   = base64_decode( 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==' );
$source  = 'http://cv.iptc.org/newscodes/digitalsourcetype/';
$picture = static function ( $extra ) use ( $folder, $pixel ) {
	$file = $folder['path'] . '/' . wp_unique_filename( $folder['path'], 'uwp-credit-test.png' );
	file_put_contents( $file, $pixel . $extra );
	return wp_insert_attachment( array( 'post_mime_type' => 'image/png' ), $file );
};
foreach ( array( $source . 'trainedAlgorithmicMedia' => 'generated', $source . 'compositeWithTrainedAlgorithmicMedia' => 'modified', $source . 'digitalCapture' => '', 'trainedAlgorithmicMedia' => '' ) as $words => $ai ) {
	$made = $picture( $words );
	$check( get_post_meta( $made, 'uwp_credit_ai', true ) === $ai, "a file that says $words" );
	wp_delete_attachment( $made, true );
}
$photo = $picture( '' );
$save  = static fn( array $values ) => apply_filters( 'attachment_fields_to_save', array( 'ID' => $photo ), $values );
$check( '' === uwp_kerbit_credit( $photo ), 'a picture without a credit has no sign' );
$save( array( 'uwp_credit' => 'Mara <script>alert(1)</script>"Lindt', 'uwp_credit_ai' => 'invented' ) );
$check( '' === get_post_meta( $photo, 'uwp_credit_ai', true ), 'a wrong word is not stored' );
$sign = uwp_kerbit_credit( $photo );
$check( str_contains( $sign, 'Photo: Mara &quot;Lindt' ) && ! str_contains( $sign, 'script' ) && ! str_contains( $sign, '<a ' ) && ! str_contains( $sign, '__ai' ), 'a credit is only words' );
$check( '' === uwp_kerbit_credit( $photo, true ), 'a very small picture has no button' );
$save( array( 'uwp_credit_ai' => 'modified' ) );
$sign = uwp_kerbit_credit( $photo );
$check( str_contains( $sign, 'Mara' ) && str_contains( $sign, 'ai-modified.svg" alt="AI modified"' ), 'only what was sent is changed' );
$tile = uwp_kerbit_credit( $photo, true );
$check( str_contains( $tile, '__ai' ) && ! str_contains( $tile, '<button' ), 'the sign for AI stands on a very small picture, nothing else' );
$check( str_contains( $tile, 'ai-labels/ai.svg" alt="AI modified" width="20"' ), 'it is the short sign with the full words' );
$image  = static fn( $inner ) => do_blocks( sprintf( '<!-- wp:image {"id":%1$d} --><figure class="wp-block-image">%2$s</figure><!-- /wp:image -->', $photo, $inner ) );
$linked = $image( '<a href="/"><img src="a.png" alt=""/></a>' );
$check( str_contains( $image( '<img src="a.png" alt=""/>' ), '__sign' ), 'an image of WordPress has the sign' );
$check( str_contains( $linked, '<button' ) && strpos( $linked, '</a>' ) < strpos( $linked, '__ai' ), 'nothing stands inside the link of an image' );
$tile = wp_insert_post( array( 'post_type' => 'uwp_dish', 'post_status' => 'publish', 'post_title' => 'Tile', 'post_name' => 'tile' ) );
update_post_meta( $tile, '_thumbnail_id', $photo );
$html = $render( 'house-dishes', array( 'source' => 'picked', 'picked' => array( 'tile' ) ) );
$check( ! $with || 1 === substr_count( $html, '__sign' ), 'the photo of a tile names its credit too' );
wp_delete_post( $tile, true );
$check( (bool) preg_match( '#Fire Photo: Mara &quot;Lindt <img [^>]*ai-modified[^>]*></figcaption>#', $image( '<img src="a.png" alt=""/><figcaption class="wp-element-caption">Fire</figcaption>' ) ), 'a caption names the credit' );
foreach ( array( 'hero', 'quote', 'cta', 'media-text', 'visit', 'features', 'team' ) as $name ) {
	$html = $render( $name, array( 'heading' => 'Fire', 'quote' => 'Fire', 'image' => $photo ) );
	$check( 1 === substr_count( $html, '__sign' ), "$name shows the credit of its picture" );
	if ( in_array( $name, array( 'hero', 'quote', 'cta' ), true ) ) {
		$check( strpos( $html, 'Fire' ) < strpos( $html, '__sign' ), "$name shows it after the words, not behind them" );
	}
}
$save( array( 'uwp_credit' => '', 'uwp_credit_ai' => '' ) );
$check( array() === preg_grep( '/^uwp_credit/', array_keys( get_post_meta( $photo ) ) ), 'an empty credit leaves nothing' );
wp_delete_attachment( $photo, true );

// Structured data: hours with a break and after midnight, prices, passwords, and nothing beside an SEO plugin.
$stored = array();
$venue  = array( 'city' => 'A-1070 Vienna', 'street' => 'Oak "Lane" 1', 'currency' => '€', 'reserve_by' => 'none' );
foreach ( uwp_kerbit_days() as $day ) {
	$venue[ $day . '_service' ] = 'closed';
}
$venue = array( 'fri_service' => 'split', 'fri_from' => '12:00:00', 'fri_to' => '15:00:00', 'fri_from_2' => '18:00:00', 'fri_to_2' => '01:00:00', 'sat_service' => 'day', 'sat_from' => '18:00:00', 'sat_to' => '01:00:00' ) + $venue;
foreach ( $venue as $name => $value ) {
	$stored[ "uwp_kerbit_$name" ] = get_option( "uwp_kerbit_$name", null );
	update_option( "uwp_kerbit_$name", $value );
}
$house = uwp_kerbit_schema_restaurant( 'x' );
$check( array( '@type' => 'PostalAddress', 'streetAddress' => 'Oak "Lane" 1', 'postalCode' => 'A-1070', 'addressLocality' => 'Vienna' ) === $house['address'], 'the address is split into its parts' );
$check( array( array( array( 'Friday' ), '12:00', '15:00' ), array( array( 'Friday', 'Saturday' ), '18:00', '01:00' ) ) === array_map( static fn( $hours ) => array( $hours['dayOfWeek'], $hours['opens'], $hours['closes'] ), $house['openingHoursSpecification'] ), 'two services a day, and an end after midnight' );
$check( false === $house['acceptsReservations'] && ! preg_match( '/phone|mail/i', wp_json_encode( $house ) ), 'no reservations, and no phone or email in clear text' );
$dish = wp_insert_post( array( 'post_type' => 'uwp_dish', 'post_status' => 'publish', 'post_title' => 'Fire & smoke' ) );
foreach ( array( 'pricing' => 'two', 'price' => 9.5, 'price_label' => 'Glass', 'price_2' => 54, 'price_2_label' => 'Bottle', 'diet' => 'vegan', 'sold_out' => '1' ) as $name => $value ) {
	update_post_meta( $dish, $name, $value );
}
$entry = uwp_kerbit_schema_dish( get_post( $dish ) );
$check( 'Fire & smoke' === $entry['name'] && 'https://schema.org/VeganDiet' === $entry['suitableForDiet'], 'name and diet of a dish' );
$check( array( '9.5', '54' ) === array_column( $entry['offers'], 'price' ) && array( 'Glass', 'Bottle' ) === array_column( $entry['offers'], 'name' ) && 'https://schema.org/OutOfStock' === $entry['offers'][1]['availability'], 'both sizes with their prices, sold out' );
update_option( 'uwp_kerbit_currency', '$' );
$check( ! isset( uwp_kerbit_schema_dish( get_post( $dish ) )['offers'] ), 'no price in a currency nobody can know' );
update_option( 'uwp_kerbit_currency', 'USD' );
$check( 'USD' === uwp_kerbit_schema_dish( get_post( $dish ) )['offers'][0]['priceCurrency'], 'the code of a currency counts' );
wp_update_post( array( 'ID' => $dish, 'post_password' => 'secret' ) );
$check( null === uwp_kerbit_schema_dish( get_post( $dish ) ) && null === uwp_kerbit_schema_menu( array( array( 'name' => 'Fire', 'description' => '', 'dishes' => array( get_post( $dish ) ) ) ), 'x' ), 'a dish with a password stays out' );
wp_delete_post( $dish, true );
$restore( $stored );
$check( 'Embers and…' === preg_replace( '/^.*(?=Embers)/', '', uwp_kerbit_shorten( str_repeat( 'a ', 70 ) . 'Embers and smokehouse' ) ), 'a short text never ends inside a word' );
add_filter( 'uwp_kerbit_prints_seo', '__return_false' );
ob_start();
uwp_kerbit_print_seo();
$check( '' === ob_get_clean(), 'nothing is printed beside an SEO plugin' );
remove_filter( 'uwp_kerbit_prints_seo', '__return_false' );
$check( 'Bread. On the menu of Oak under Snacks.' === str_replace( uwp_kerbit_words_of( get_bloginfo( 'name' ) ), 'Oak', uwp_kerbit_place_on_menu( '', 'Bread', 'Snacks' ) ) && str_repeat( 'a', 50 ) === uwp_kerbit_place_on_menu( str_repeat( 'a', 50 ), 'Bread' ), 'only a short line about a dish gets longer' );
$home = get_option( 'page_on_front' );
$check( uwp_kerbit_home_photo() > 0, 'the start page has a photo to share' );
foreach ( array( '0', (string) wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'x', 'post_content' => '<!-- wp:uwp-kerbit/hero {"image":["x"]} /-->' ) ), (string) wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Empty' ) ), '999999' ) as $other ) {
	update_option( 'page_on_front', $other );
	$check( 0 === uwp_kerbit_home_photo(), "no photo and no error with the start page $other" );
}
update_option( 'page_on_front', $home );
$add = static fn( $graph ) => array_map( static fn( $entry ) => 'Restaurant' === $entry['@type'] ? $entry + array( 'servesCuisine' => 'Austrian' ) : $entry, $graph );
add_filter( 'uwp_kerbit_schema', $add );
$check( array( 'Austrian' ) === array_column( uwp_kerbit_graph( array( 'url' => home_url( '/' ), 'title' => 'x', 'text' => '', 'image' => 0 ) ), 'servesCuisine' ), 'a website can add a fact to the structured data' );
remove_filter( 'uwp_kerbit_schema', $add );

// A dish without a text: left out of the sitemap and of search engines, unless something else takes care of that.
$short = get_page_by_path( 'cabbage', OBJECT, 'uwp_dish' );
$long  = get_page_by_path( 'lobster', OBJECT, 'uwp_dish' );
$robot = static function ( $dish ) {
	$old                 = $GLOBALS['wp_query'];
	$GLOBALS['wp_query'] = new WP_Query( array( 'p' => $dish->ID, 'post_type' => 'uwp_dish' ) ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Put back below.
	$robots              = apply_filters( 'wp_robots', array() );
	$GLOBALS['wp_query'] = $old; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	return ! empty( $robots['noindex'] );
};
$listed = static fn() => array_column( ( new WP_Sitemaps_Posts() )->get_url_list( 1, 'uwp_dish' ), 'loc' );
$check( $robot( $short ) && ! in_array( get_permalink( $short ), $listed(), true ), 'a dish without text is not offered to search engines' );
$check( ! $robot( $long ) && in_array( get_permalink( $long ), $listed(), true ), 'a dish with a text is' );
add_filter( 'uwp_kerbit_prints_seo', '__return_false' );
$check( ! $robot( $short ) && in_array( get_permalink( $short ), $listed(), true ), 'beside an SEO plugin the theme leaves both alone' );
remove_filter( 'uwp_kerbit_prints_seo', '__return_false' );

// Questions: the accordion of WordPress shows the filled ones, and each stands once in the structured data.
$html = $render( 'questions', array( 'heading' => 'Good to know', 'question_1' => 'Dogs & "cats"?', 'answer_1' => "Yes.\n\nBoth.", 'question_2' => 'No answer?', 'answer_3' => 'No question.', 'question_8' => 'Last?', 'answer_8' => 'Shown.' ) );
$check( 2 === substr_count( $html, 'data-wp-on--click' ) && 2 === substr_count( $html, 'role="region"' ) && ! str_contains( $html, 'No answer' ) && ! str_contains( $html, 'No question' ), 'only a question with an answer is shown, and it opens' );
$check( str_contains( $html, 'Dogs &amp; &quot;cats&quot;?' ) && str_contains( $html, '<p>Yes.</p>' ) && ! str_contains( $html, '<!--' ), 'a question is plain text, an answer keeps its paragraphs' );
do_blocks( '<!-- wp:accordion {"questions":true} --><div class="wp-block-accordion"><!-- wp:accordion-item --><div class="wp-block-accordion-item"><!-- wp:accordion-heading --><h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">Marked?</span><span class="wp-block-accordion-heading__toggle-icon">+</span></button></h3><!-- /wp:accordion-heading --><!-- wp:accordion-panel --><div class="wp-block-accordion-panel"><!-- wp:paragraph --><p>Yes.</p><!-- /wp:paragraph --></div><!-- /wp:accordion-panel --></div><!-- /wp:accordion-item --></div><!-- /wp:accordion -->' );
$faq = uwp_kerbit_schema_questions( array_slice( uwp_kerbit_seen( 'question' ), -3 ), 'x' )['mainEntity'];
$check( 3 === count( uwp_kerbit_seen( 'question' ) ) && array( 'Last?', 'Marked?' ) === array_slice( array_column( $faq, 'name' ), 1 ) && array( 'Yes. Both.', 'Shown.', 'Yes.' ) === array_column( array_column( $faq, 'acceptedAnswer' ), 'text' ), 'block and marked accordion say each question once' );
$check( '' === $render( 'questions' ) && ! str_contains( $render( 'questions', array( 'heading' => 'Fire' ) ), 'accordion' ), 'without questions only the heading stays' );

// The search: nothing from the menu Legal, a date only for posts, and a dish says what it is.
$legal = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Findable imprint' ) );
$menu  = wp_insert_post( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_title' => 'x', 'post_content' => wp_slash( '<!-- wp:navigation-link {"label":"x","id":' . $legal . ',"kind":"post-type","url":"/x/"} /--><!-- wp:navigation-link {"label":"y","url":"/y/","kind":"custom"} /-->' ) ) );
$old   = get_theme_mod( 'uwp_kerbit_legal_menu' );
$found = static function () {
	$GLOBALS['wp_the_query'] = new WP_Query();
	$ids                     = wp_list_pluck( $GLOBALS['wp_the_query']->query( array( 's' => 'Findable imprint' ) ), 'ID' );
	return $ids;
};
$real = $GLOBALS['wp_the_query'];
set_theme_mod( 'uwp_kerbit_legal_menu', 0 );
$check( array( $legal ) === $found(), 'the search finds a page' );
set_theme_mod( 'uwp_kerbit_legal_menu', $menu );
$check( array() === $found(), 'the search leaves out what stands in the menu Legal' );
$GLOBALS['wp_the_query'] = $real;
set_theme_mod( 'uwp_kerbit_legal_menu', $old );
$line = static fn( $type ) => ( new WP_Block( parse_blocks( '<!-- wp:post-date /-->' )[0], array( 'postId' => wp_insert_post( array( 'post_type' => $type, 'post_status' => 'publish', 'post_title' => 'x' ) ), 'postType' => $type ) ) )->render();
$check( '' !== $line( 'post' ) && '' === $line( 'page' ), 'only a post shows its date' );
if ( post_type_exists( 'uwp_dish' ) ) {
	$dish = wp_insert_post( array( 'post_type' => 'uwp_dish', 'post_status' => 'publish', 'post_title' => 'x', 'post_content' => 'Long.' ) );
	update_post_meta( $dish, 'description', 'With butter.' );
	$check( 'With butter.' === get_the_excerpt( $dish ), 'a dish introduces itself with its line from the menu' );
	wp_update_post( array( 'ID' => $dish, 'post_password' => 'x' ) );
	$check( ! str_contains( get_the_excerpt( $dish ), 'butter' ), 'not with a password' );
}

// The plan of the website names everything an assistant needs and nothing about people.
$plan = wp_get_ability( 'uwp-kerbit/get-site-plan' );
wp_set_current_user( 0 );
$check( true !== $plan->check_permissions(), 'a visitor cannot read the plan' );
wp_set_current_user( 1 );
$page_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Plan test', 'post_excerpt' => 'What it is for', 'post_content' => '<!-- wp:uwp-kerbit/cta /-->' ) );
update_post_meta( $page_id, UWP_KERBIT_SAMPLE, 1 );
update_option( 'uwp_kerbit_email', 'plan@example.com' );
$answer = $plan->execute();
$check( ! is_wp_error( $answer ), 'the plan fits its schema: ' . ( is_wp_error( $answer ) ? $answer->get_error_message() : '' ) );
$entry = array_column( $answer['pages'], null, 'id' )[ $page_id ];
$check( 'What it is for' === $entry['purpose'] && array( 'uwp-kerbit/cta' ) === $entry['blocks'] && $entry['sample'], 'the plan names purpose, blocks and sample of a page' );
$check( count( $answer['blocks'] ) === count( glob( get_template_directory() . '/blocks/*/render.php' ) ) && ! in_array( '', array_column( $answer['blocks'], 'purpose' ), true ), 'the plan says what every block is for' );
$details = array_column( $answer['details'], 'filled', 'key' );
$check( $details['email'] && isset( $details['street'], $details['mon_service'] ) && ! str_contains( (string) wp_json_encode( $answer ), 'plan@example.com' ), 'the plan names the details and not what stands in them' );
$places = get_theme_mods();
array_map( 'remove_theme_mod', array_keys( uwp_kerbit_menu_places() ) );
$menu_id = wp_insert_post( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_name' => 'explore', 'post_title' => 'Explore' ) );
$found   = uwp_kerbit_menu_id( 'uwp_kerbit_explore_menu' );
$check( $found && 'Explore' === get_post( $found )->post_title && str_contains( uwp_kerbit_footer_menu( 'uwp_kerbit_explore_menu', 'x', array() ), "\"ref\":$found" ), 'the footer finds its menu by the name' );
update_option( 'theme_mods_kerbit-dev', $places );
// The command in the README deletes what has the mark, so a change has to take it away.
foreach ( array( static fn() => wp_update_post( array( 'ID' => $page_id, 'post_title' => 'Mine' ) ), static fn() => update_post_meta( $page_id, 'own', '1' ) ) as $change ) {
	update_post_meta( $page_id, UWP_KERBIT_SAMPLE, 1 );
	$change();
	$check( ! metadata_exists( 'post', $page_id, UWP_KERBIT_SAMPLE ), 'a changed page is no example any more' );
}
wp_set_current_user( 0 );

$new_icon = get_theme_file_path( 'assets/icons/test-new_icon2.svg' );
copy( get_theme_file_path( 'assets/icons/bread.svg' ), $new_icon );
copy( $new_icon, get_theme_file_path( 'assets/icons/Test Icon.svg' ) );
uwp_kerbit_register_icons();
$choices = uwp_kerbit_icon_choices();
$check( 'Test new icon2' === ( $choices['uwp-kerbit/test-new_icon2'] ?? '' ) && $icons->is_registered( 'uwp-kerbit/test-new_icon2' ), 'an SVG file without an entry in the manifest is an icon' );
$check( ! array_filter( array_keys( $choices ), static fn( $name ) => str_contains( $name, 'Test Icon' ) ) && 'Bread' === $choices['uwp-kerbit/bread'], 'a wrong file name is left out, labels come from the manifest' );
array_map( 'unlink', array( $new_icon, get_theme_file_path( 'assets/icons/Test Icon.svg' ) ) );
$icons->unregister( 'uwp-kerbit/test-new_icon2' );

$speculate = static fn( $config ) => apply_filters( 'wp_speculation_rules_configuration', $config );
$check( null === $speculate( null ), 'speculative loading stays off where WordPress turns it off' );
$check( array( 'mode' => 'prefetch', 'eagerness' => 'moderate' ) === $speculate( array( 'mode' => 'auto', 'eagerness' => 'auto' ) ), 'pages load ahead' );
$check( 'conservative' === $speculate( array( 'mode' => 'auto', 'eagerness' => 'conservative' ) )['eagerness'], 'a value set by a plugin stays' );

$texts = array(
	'hero'       => array( 'heading' => "H $evil", 'text' => "T $evil" ),
	'media-text' => array( 'heading' => "H $evil", 'text' => "T $evil" ),
	'menu'       => array( 'heading' => "H $evil", 'text' => "T $evil", 'note' => "N $evil" ),
	'hours'      => array( 'heading' => "H $evil", 'text' => "T $evil" ),
	'courses'    => array( 'heading' => "H $evil" ),
	'house-dishes' => array( 'heading' => "H $evil", 'text' => "T $evil" ),
	'visit'      => array( 'heading' => "H $evil", 'text' => "T $evil" ),
	'quote'      => array( 'quote' => "H $evil", 'author' => "T $evil" ),
	'cta'        => array( 'heading' => "H $evil", 'text' => "T $evil" ),
);
foreach ( $texts as $name => $attrs ) {
	$html = $render( $name, $attrs );
	$check( '' !== $html && ! str_contains( $html, '<script' ), "$name prints and escapes its texts" );
}
foreach ( array( 'hero', 'media-text', 'menu', 'visit', 'cta' ) as $name ) {
	$html = $render( $name, array( 'heading' => 'H', 'action' => 'link', 'link' => $bad ) );
	$check( '' !== $html && ! str_contains( $html, 'javascript:' ), "$name refuses a script address" );
	$html = $render( $name, array( 'heading' => 'H', 'action' => 'link', 'link' => $good ) );
	$check( str_contains( $html, 'href="https://example.com/x"' ) && str_contains( $html, 'rel="noopener"' ) && ! str_contains( $html, '<script' ), "$name prints its button" );
	$html = $render( $name, array( 'heading' => 'H', 'action' => 'none', 'link' => $good ) );
	$check( ! str_contains( $html, 'https://example.com/x' ), "$name hides the link when no button is chosen" );
	$html = $render( $name, array( 'heading' => 'H', 'action' => 'reserve' ) );
	$check( str_contains( $read( $html ), 'href="tel:+4310000000"' ), "$name takes the reservation from Venue details" );
}
foreach ( array( 'hero', 'media-text', 'quote', 'cta' ) as $name ) {
	$check( '' === $render( $name ), "$name is silent when empty" );
}

// Patterns: every section reaches the page as a block with its values.
foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
	if ( ! str_starts_with( $pattern['name'], 'uwp-kerbit/' ) ) {
		continue;
	}
	$found = array_filter( parse_blocks( $pattern['content'] ), static fn( $parsed ) => null !== $parsed['blockName'] || '' !== trim( $parsed['innerHTML'] ) );
	$check( $found && ! array_filter( $found, static fn( $parsed ) => null === $parsed['blockName'] ), "{$pattern['name']} is made of blocks" );
	if ( preg_match( '~/(section-|hidden-house-dishes)~', $pattern['name'] ) ) {
		$check( (bool) preg_match( '~"(heading|quote)":"[^"]|<h2~', $pattern['content'] ), "{$pattern['name']} brings its heading" );
	}
}

$html = $render( 'courses' );
$check( str_contains( $html, 'beef-fillet' ) && ! str_contains( $html, 'tomahawk' ), 'a course shows another photo than the house dishes' );

// House dishes: all, marked or chosen, in the order the owner wants.
$slugs = static fn( $values ) => implode( ' ', wp_list_pluck( uwp_kerbit_house_dishes( $values ), 'post_name' ) );
$check( str_starts_with( $slugs( array() ), 'scallops tomahawk lobster ' ), 'the place decides about the order' );
$check( str_starts_with( $slugs( array( 'orderby' => 'menu' ) ), 'scallops tartare ' ), 'or the menu does' );
$check( 'tomahawk scallops' === $slugs( array( 'orderby' => 'title', 'direction' => 'down', 'count' => 2 ) ), 'name, direction and number count' );
$check( str_contains( $slugs( array( 'source' => 'all', 'count' => 24 ) ), 'beef-fillet' ) && ! str_contains( $slugs( array( 'source' => 'all', 'count' => 24 ) ), 'mussels' ), 'all dishes means all with a photo' );
$check( 'scallops lobster' === $slugs( array( 'source' => 'picked', 'picked' => array( 'lobster', 'scallops', 'gone' ) ) ), 'only the chosen ones, a dish that is gone is skipped' );
// WordPress drops a stored list as a whole when one entry is none of the choices, and for visitors the choices are not even read.
$types = WP_Block_Type_Registry::get_instance();
$shown = static fn( $name, $attrs ) => array( str_contains( $render( $name, $attrs ), 'Lobster from the grill' ), str_contains( $render( $name, $attrs ), 'Tomahawk' ) );
foreach ( array( 'house-dishes' => array( 'source' => 'picked', 'picked' => array( 'lobster', 'gone' ) ), 'menu' => array( 'courses' => array( 'from-the-sea', 'gone' ) ) ) as $name => $attrs ) {
	$type = $types->get_registered( "uwp-kerbit/$name" );
	$old  = $type->attributes;
	$check( array( true, false ) === $shown( $name, $attrs ), "$name keeps the choice when one entry is gone" );
	$type->attributes = array( key( array_slice( $attrs, -1 ) ) => array( 'type' => 'array', 'items' => array( 'type' => 'string', 'enum' => array( 'none' ) ) ) ) + $old;
	$check( array( true, false ) === $shown( $name, $attrs ), "$name keeps the choice when no choices are read" );
	$type->attributes = $old;
}
// A block of somebody else has only what the README asks for.
$notes = array();
set_error_handler( static function ( $level, $message ) use ( &$notes ) { // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- A warning is what this looks for.
	$notes[] = $message;
	return true;
} );
$plain = uwp_kerbit_fallback_args( array( 'name' => 'uwp-kerbit/note', 'title' => 'Note' ), get_theme_file_path( 'blocks/note/block.php' ) );
restore_error_handler();
$check( array() === $notes && array() === $plain['style_handles'], 'a block without version and style works without Easy Fields: ' . implode( ', ', $notes ) );
$check( $slugs( array() ) === $slugs( array( 'source' => 'picked' ) ), 'nothing chosen shows the marked ones' );

// A wide photo in a tall frame needs more than the width of the frame.
$wide = static fn() => array( 'https://e.test/a.jpg', 1500, 1000, false );
add_filter( 'wp_get_attachment_image_src', $wide );
$check( '(min-width: 64rem) 52.5vw, 100vw, 9.4rem' === uwp_kerbit_sizes( 1, array( '(min-width: 64rem) 28vw' => 4 / 5, '100vw' => 2, '5rem' => 4 / 5 ) ), 'the size of a photo follows its frame: ' . uwp_kerbit_sizes( 1, array( '(min-width: 64rem) 28vw' => 4 / 5, '100vw' => 2, '5rem' => 4 / 5 ) ) );
remove_filter( 'wp_get_attachment_image_src', $wide );
$check( ! str_contains( $render( 'house-dishes' ), 'auto, ' ), 'no photo asks only for the width of its frame' );
$check( '|' === apply_filters( 'document_title_separator', '-' ), 'a title of a page has a pipe' );

// A page made from a pattern has one title and one way back, whatever its template.
$queries = array( $GLOBALS['wp_query'], $GLOBALS['wp_the_query'], $GLOBALS['post'] ?? null );
$on_page = static function ( $content ) {
	$id                      = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'New page', 'post_content' => $content ) ) );
	$GLOBALS['wp_query']     = new WP_Query( array( 'page_id' => $id ) );
	$GLOBALS['wp_the_query'] = $GLOBALS['wp_query'];
	$GLOBALS['post']         = get_post( $id );
	$html                    = do_blocks( file_get_contents( get_theme_file_path( 'templates/page.html' ) ) );
	wp_delete_post( $id, true );
	return array( substr_count( $html, '<h1' ), substr_count( $html, 'wp-block-breadcrumbs"' ) + substr_count( $html, 'wp-block-breadcrumbs ' ) );
};
$hero    = '<!-- wp:uwp-kerbit/hero {"heading":"Fire"} /-->';
$group   = static fn( $inner ) => '<!-- wp:group --><div class="wp-block-group">' . $inner . '</div><!-- /wp:group -->';
$synced  = wp_insert_post( array( 'post_type' => 'wp_block', 'post_status' => 'publish', 'post_title' => 'x', 'post_content' => $hero ) );
$cases   = array( 'text' => '<!-- wp:paragraph --><p>Text</p><!-- /wp:paragraph -->', 'hero' => $hero, 'hero in a group' => $group( $hero ), 'synced hero' => '<!-- wp:block {"ref":' . $synced . '} /-->', 'hero without words' => '<!-- wp:uwp-kerbit/hero {"image":' . $photo . '} /-->', 'bent hero' => '<!-- wp:uwp-kerbit/hero {"heading":["x"]} /-->', 'synced block that is gone' => '<!-- wp:block {"ref":999999} /-->' );
foreach ( array( 'about', 'menu', 'visit' ) as $name ) {
	$cases[ "pattern $name" ] = WP_Block_Patterns_Registry::get_instance()->get_registered( "uwp-kerbit/page-$name" )['content'];
}
foreach ( $cases as $name => $content ) {
	$found = $on_page( $content );
	$check( array( 1, 1 ) === $found, "a new page with $name has one title and one way back, not " . implode( ' and ', $found ) );
}
$header = static fn() => uwp_kerbit_header_over_hero( array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => 'header' ) ) )['attrs']['slug'];
foreach ( array( 'header-over-photo' => $hero, 'header' => $cases['text'] . $hero ) as $slug => $content ) {
	$id                  = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'New', 'post_content' => $content ) ) );
	$GLOBALS['wp_query'] = new WP_Query( array( 'page_id' => $id ) );
	$check( $header() === $slug, "the page has the part $slug" );
	wp_delete_post( $id, true );
}
list( $GLOBALS['wp_query'], $GLOBALS['wp_the_query'], $GLOBALS['post'] ) = $queries;

// Three dishes on the start page are not the menu.
$real  = uwp_kerbit_menu_page();
$other = array_map( static fn( $content ) => wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Part', 'post_content' => $content ) ) ), array( '<!-- wp:uwp-kerbit/menu {"limit":3} /-->', $group( '<!-- wp:uwp-kerbit/menu {"courses":["from-the-sea"]} /-->' ) ) );
wp_update_post( array( 'ID' => $real, 'post_status' => 'draft' ) );
$check( 0 === uwp_kerbit_menu_page(), 'a page with a part of the menu is not the page of the menu' );
$whole = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Whole', 'post_content' => $group( '<!-- wp:uwp-kerbit/menu {"courses":[],"limit":0} /-->' ) ) ) );
$check( $whole === uwp_kerbit_menu_page(), 'the whole menu in a group counts' );
array_map( static fn( $id ) => wp_delete_post( $id, true ), array( ...$other, $whole ) );
wp_update_post( array( 'ID' => $real, 'post_status' => 'publish' ) );

$check( 'scallops lobster' === $slugs( array( 'source' => 'picked', 'picked' => array( 'lobster', 'scallops' ), 'count' => 1 ) ), 'the hidden field for the number does not cut the chosen dishes' );
$check( 'uwp-kerbit-venue' === uwp_kerbit_plan()['details_page'], 'the plan names the page of the details' );
$check( str_contains( WP_Block_Patterns_Registry::get_instance()->get_registered( 'uwp-kerbit/hidden-post-end' )['content'], 'wp:comments-pagination' ), 'comments on more than one page can be reached' );

// Small promises.
update_option( 'uwp_kerbit_street', 'Example Street 12' );
update_option( 'uwp_kerbit_city', '1070 Vienna' );
uwp_kerbit_editor_bindings();
$check( str_contains( implode( ' ', wp_scripts()->get_data( 'uwp-kerbit-bindings', 'before' ) ), '12\u003Cbr' ), 'the address has two lines in the editor too' );
$check( 'tel:+431000' === uwp_kerbit_phone_url( '+43 (0)1 000' ) && 'tel:01000' === uwp_kerbit_phone_url( '(0)1 000' ), 'a zero in brackets leaves an international number' );
$check( '&#97;ü&#64;' === uwp_kerbit_hidden( 'aü@' ), 'a hidden text stays the same text' );
$to_german = static fn( $text, $source ) => 'Main menu' === $source ? 'Hauptmenü' : $text;
add_filter( 'gettext_kerbit-dev', $to_german, 10, 2 );
$check( str_contains( do_blocks( '<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"Main menu"} --><!-- wp:navigation-link {"label":"A","url":"/a/"} /--><!-- /wp:navigation -->' ), 'aria-label="Hauptmenü"' ), 'the name of a menu is translated' );
remove_filter( 'gettext_kerbit-dev', $to_german );
update_option( 'uwp_kerbit_currency_position', 'before' );
foreach ( array( 'USD' => "USD\u{a0}12", '$' => '$12' ) as $sign => $price ) {
	update_option( 'uwp_kerbit_currency', $sign );
	$check( uwp_kerbit_price( 12 ) === $price, "a price with $sign in front reads $price" );
}
delete_option( 'uwp_kerbit_currency_position' );
delete_option( 'uwp_kerbit_currency' );
$above = wp_insert_term( 'Drinks', 'uwp_course', array( 'slug' => 'drinks' ) )['term_id'];
$below = wp_insert_term( 'Teas', 'uwp_course', array( 'slug' => 'teas', 'parent' => $above ) )['term_id'];
$tea   = wp_insert_post( array( 'post_type' => 'uwp_dish', 'post_status' => 'publish', 'post_title' => 'Green tea' ) );
wp_set_object_terms( $tea, array( $below ), 'uwp_course' );
$check( array( 'teas' ) === array_column( uwp_kerbit_menu( array( 'drinks' ), '', 0 ), 'slug' ), 'a course without dishes shows the courses below it' );
$check( array( 'teas' ) === array_column( uwp_kerbit_menu( array( 'teas', 'drinks' ), '', 0 ), 'slug' ), 'no course stands there twice' );
wp_delete_post( $tea, true );
uwp_kerbit_menu_page();
$queries = $wpdb->num_queries;
uwp_kerbit_menu_page();
$check( $queries === $wpdb->num_queries, 'the page with the menu is looked up once' );

// The menu has one address.
$page = get_post( uwp_kerbit_menu_page() );
$check( get_permalink( $page ) === get_post_type_archive_link( 'uwp_dish' ), 'links to all dishes lead to the page with the menu' );
wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'draft' ) );
$GLOBALS['post'] = get_post( $photo );
$check( 'Menu' === ( uwp_kerbit_schema_menu( array( array( 'name' => '', 'dishes' => array( get_page_by_path( 'cabbage', OBJECT, 'uwp_dish' ) ) ) ), 'https://e.test/' )['name'] ?? '' ), 'without a page the menu does not take the name of something else' );
unset( $GLOBALS['post'] );
$check( str_ends_with( get_post_type_archive_link( 'uwp_dish' ), '/dishes/' ), 'without such a page the list of all dishes stays' );
wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );

// Menu: chosen courses, unknown course, limit, filter, prices, sold out, protected dish.
$html = $render( 'menu', array( 'courses' => array( 'from-the-sea', 'small-plates' ) ) );
$text = wp_strip_all_tags( $html );
$check( str_contains( $text, 'From the sea' ) && strpos( $text, 'From the sea' ) < strpos( $text, 'Small plates' ), 'menu follows the courses field' );
$check( ! str_contains( $html, 'Grape juice and verjuice' ), 'menu leaves out other courses' );
$text = wp_strip_all_tags( $render( 'menu', array( 'courses' => array( 'nothing-here', 'from-the-sea' ) ) ) );
$check( str_contains( $text, 'From the sea' ) && ! str_contains( $text, 'Small plates' ), 'a course that is gone is skipped' );
$check( 2 === substr_count( $render( 'menu', array( 'courses' => array( 'from-the-fire' ), 'limit' => 2 ) ), 'class="uwp-dish__description' ), 'menu keeps to the limit' );
$check( str_contains( $html, 'Contains Milk, Molluscs' ) && str_contains( $html, 'Sold out. Back on Thursday' ), 'allergens and sold out are named' );
$check( str_contains( $render( 'menu', array( 'courses' => array( 'from-the-sea' ) ) ), 'On request' ), 'a dish without a fixed price says so' );
$html = $render( 'menu', array( 'courses' => array( 'cellar-and-bar' ) ) );
$check( str_contains( $html, 'Bottle</span> 68' ) && str_contains( $html, "9.50\u{a0}€" ), 'two sizes and cents are printed' );

$_GET['diet'] = 'vegan';
$html         = $render( 'menu', array( 'show_filter' => true ) );
$check( str_contains( $html, 'Leeks from the embers' ) && ! str_contains( $html, 'Cabbage from the embers' ) && ! str_contains( $html, 'Tomahawk' ), 'filter keeps the vegan dishes' );
$_GET['diet'] = 'vegetarian';
$html         = $render( 'menu', array( 'show_filter' => true ) );
$check( str_contains( $html, 'Leeks from the embers' ) && str_contains( $html, 'Cabbage from the embers' ) && ! str_contains( $html, 'Tomahawk' ), 'vegan dishes are vegetarian too, and there are more' );
$_GET['diet'] = 'vegan';
$html         = $render( 'menu', array( 'show_filter' => true ) );
$check( str_contains( $render( 'menu' ), 'Tomahawk' ), 'menu without filter ignores the address' );
$_GET['diet'] = 'vegetarian';
$check( str_contains( $render( 'menu', array( 'show_filter' => true ) ), 'Cabbage from the embers' ), 'vegan dishes are vegetarian too' );
$_GET['diet'] = $evil;
$html         = $render( 'menu', array( 'show_filter' => true ) );
$check( str_contains( $html, 'Tomahawk' ) && ! str_contains( $html, '<script' ), 'unknown diet shows all dishes' );
unset( $_GET['diet'] );

$dish = wp_insert_post( array( 'post_type' => 'uwp_dish', 'post_status' => 'publish', 'post_title' => 'Secret dish', 'post_password' => 'x' ) );
wp_set_object_terms( $dish, 'from-the-sea', 'uwp_course' );
update_post_meta( $dish, 'price', 9999 );
update_post_meta( $dish, 'description', 'SECRET text' );
$html = $render( 'menu' );
$check( str_contains( $html, 'Secret dish' ) && ! str_contains( $html, 'SECRET' ) && ! str_contains( $html, '9,999' ), 'protected dish keeps its fields' );
wp_delete_post( $dish, true );

$loose = wp_insert_post( array( 'post_type' => 'uwp_dish', 'post_status' => 'publish', 'post_title' => 'Loose dish' ) );
$check( str_contains( $render( 'menu' ), 'Loose dish' ), 'dish without course is still on the menu' );
wp_delete_post( $loose, true );

// Today follows the time zone of the site. These two are never on the same day.
$zone = get_option( 'timezone_string' );
foreach ( array( 'Pacific/Kiritimati', 'Pacific/Pago_Pago' ) as $tz ) {
	update_option( 'timezone_string', $tz );
	global $wp_locale;
	$day = $wp_locale->get_weekday( (int) ( new DateTime( 'now', new DateTimeZone( $tz ) ) )->format( 'w' ) );
	$check( (bool) preg_match( '~<tr [^>]*aria-current="date"[^>]*>\s*<th [^>]*scope="row">' . preg_quote( $day, '~' ) . '<~', $render( 'hours' ) ), "today in $tz is $day" );
}
update_option( 'timezone_string', $zone );

// Equal days that follow each other stand together, also over the end of the week.
$week   = array( 'mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun' );
$keep   = array();
foreach ( $week as $day ) {
	foreach ( array( 'service', 'from', 'to' ) as $part ) {
		$keep[ "uwp_kerbit_{$day}_$part" ] = get_option( "uwp_kerbit_{$day}_$part", null );
	}
}
$first  = get_option( 'start_of_week' );
$groups = static function ( $start, array $opens ) use ( $week ) {
	update_option( 'start_of_week', $start );
	foreach ( $week as $at => $day ) {
		update_option( "uwp_kerbit_{$day}_service", '' === $opens[ $at ] ? 'closed' : 'day' );
		update_option( "uwp_kerbit_{$day}_from", '' === $opens[ $at ] ? '' : $opens[ $at ] . ':00:00' );
		update_option( "uwp_kerbit_{$day}_to", '' === $opens[ $at ] ? '' : '22:00:00' );
	}
	return implode( ' | ', array_map( 'uwp_kerbit_weekdays_text', uwp_kerbit_weekday_groups() ) );
};
foreach ( array(
	array( 1, array( '', '', '17', '17', '18', '12', '12' ), 'Monday and Tuesday | Wednesday and Thursday | Friday | Saturday and Sunday' ),
	array( 1, array( '09', '09', '09', '09', '09', '', '' ), 'Monday to Friday | Saturday and Sunday' ),
	array( 1, array( '', '09', '09', '10', '09', '09', '' ), 'Tuesday and Wednesday | Thursday | Friday and Saturday | Sunday and Monday' ),
	array( 0, array( '', '09', '09', '09', '09', '09', '' ), 'Sunday and Monday | Tuesday to Saturday' ),
	array( 1, array( '09', '09', '09', '09', '09', '09', '09' ), 'Every day' ),
	array( 1, array( '09', '', '09', '', '09', '', '10' ), 'Monday | Tuesday | Wednesday | Thursday | Friday | Saturday | Sunday' ),
) as list( $start, $opens, $want ) ) {
	$got = $groups( $start, $opens );
	$check( $want === $got, "weekdays read $want, got $got" );
}
$html = $render( 'hours', array( 'view' => 'groups' ) );
$check( 7 === substr_count( $html, '<tr' ) && 1 === substr_count( $html, 'aria-current="date"' ), 'one group is today' );
$groups( 1, array( '09', '09', '09', '09', '09', '09', '09' ) );
$check( 1 === substr_count( $render( 'hours', array( 'view' => 'groups' ) ), '<tr' ) && 7 === substr_count( $render( 'hours' ), '<tr' ), 'the block groups only when asked' );
$restore( $keep );
update_option( 'start_of_week', $first );

// A link to the product opens in a new tab. All others stay in this one.
$html = $render( 'credit' );
$check( (bool) preg_match( '~<a class="[^"]+" href="https://www\.unleash-wp\.com/plugins/easy-fields" target="_blank" rel="noopener">.*<span class="screen-reader-text"> \(opens in a new tab\)</span></a>~s', $html ), 'the link to Easy Fields opens in a new tab and says so' );
$check( 1 === substr_count( $html, 'target=' ), 'only that link does' );
$check( 1 === substr_count( $html, '<a ' ), 'Claude is a word and no link' );
$check( ! str_contains( $html, 'Kreo Pulse' ), 'the agency is not named by default' );
$html = $render( 'credit', array( 'show_kreo_pulse' => true ) );
$check( str_contains( $html, 'href="https://www.kreo-pulse.com/en/?utm_source=uwp-kerbit&#038;utm_medium=demo&#038;utm_campaign=footer" target="_blank" rel="noopener">Kreo Pulse<' ) && 2 === substr_count( $html, 'target=' ), 'the agency gets a link in a new tab when switched on' );
$check( 'Website by Kreo Pulse (opens in a new tab). Built with Easy Fields (opens in a new tab) and Claude.' === trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( preg_replace( '~<svg.*?</svg>~s', 'Easy Fields', $html ) ) ) ), 'both sentences end with a full stop' );

// Opening status. Friday goes on until half past midnight, Monday is closed.
$zone_now = wp_timezone();
$status   = static fn( $time ) => uwp_kerbit_status_changes( new DateTimeImmutable( $time, $zone_now ) )[0];
foreach ( array(
	'2026-12-18 16:59' => array( false, 'Opens today at 17:00' ),
	'2026-12-18 17:00' => array( true, 'Open until 00:30' ),
	'2026-12-19 00:29' => array( true, 'Open until 00:30' ),
	'2026-12-19 00:30' => array( false, 'Opens today at 12:00' ),
	'2026-12-19 15:30' => array( false, 'Opens today at 17:00' ),
	'2026-12-21 13:00' => array( false, 'Opens Wednesday at 17:00' ),
) as $time => list( $open, $text ) ) {
	$now = $status( $time );
	$check( $open === $now['open'] && $text === $now['text'], "status at $time is $text, got {$now['text']}" );
}

// Venue details.
$phone  = get_option( 'uwp_kerbit_phone', null );
$street = get_option( 'uwp_kerbit_street', null );
update_option( 'uwp_kerbit_street', $evil );
$html = $render( 'contact' );
$check( ! str_contains( $html, '<script' ) && str_contains( $read( $html ), 'href="tel:+4310000000"' ) && ! str_contains( $html, '+4310000000' ), 'contact escapes and links the phone' );
$check( str_contains( $render( 'visit' ), 'wp-block-uwp-kerbit-contact' ), 'visit shows the venue details' );
$restore( array( 'uwp_kerbit_street' => $street ) );

$check( '' === $render( 'dish' ), 'a block without content prints nothing for visitors, the hint is for the editor' );

// What exists without the plugin must still print.
$check( str_contains( $render( 'menu' ), "34\u{a0}€" ), 'price is printed' );
$check( str_contains( $render( 'hero', array( 'heading' => 'Stored headline' ) ), '<h1' ), 'stored headline is printed' );

// Core blocks take Venue details through bindings. Without a value guests see nothing, no hint for the owner and no empty label.
$bound  = '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/venue","args":{"key":"phone"}}}}} --><p>Own text</p><!-- /wp:paragraph -->';
$footer = '<!-- wp:pattern {"slug":"uwp-kerbit/footer"} /-->';
$check( str_contains( $read( do_blocks( $bound ) ), 'href="tel:+4310000000"' ), 'binding prints the phone' );
$html = do_blocks( $footer );
$check( str_contains( $html, "Example\u{a0}Street\u{a0}12, 1070\u{a0}Vienna" ) && str_contains( $read( $html ), 'href="tel:+4310000000"' ) && ! str_contains( $html, 'Add your' ), 'footer prints the venue details' );
$check( (bool) preg_match( '~context\.text">(Today from|Closed today)~', $html ), 'footer says when it is open today' );
$stored = array();
foreach ( array( 'phone', 'email', 'street', 'city', 'map', 'reserve_by' ) as $name ) {
	$stored[ "uwp_kerbit_$name" ] = get_option( "uwp_kerbit_$name", null );
	update_option( "uwp_kerbit_$name", 'reserve_by' === $name ? 'none' : '' );
}
$check( '' === trim( do_blocks( $bound ) ), 'binding without a value prints nothing' );
$check( '' === trim( do_blocks( str_replace( 'phone', 'reserve', $bound ) ) ), 'without a way to reserve there are no words about it' );
$sign = static fn() => 'A &amp; B';
add_filter( 'pre_option_blogname', $sign );
$check( str_contains( do_blocks( '<!-- wp:pattern {"slug":"uwp-kerbit/footer"} /-->' ), '© ' . wp_date( 'Y' ) . ' A &amp; B</p>' ), 'the footer names the website' );
$check( ! str_contains( WP_Block_Patterns_Registry::get_instance()->get_registered( 'uwp-kerbit/footer' )['content'], wp_date( 'Y' ) ), 'year and name are read on every visit, not when somebody saves the footer' );
remove_filter( 'pre_option_blogname', $sign );
$html = do_blocks( $footer );
$check( ! str_contains( $html, 'Add ' ) && ! str_contains( $html, '<li></li>' ) && ! str_contains( $html, 'href=""' ), 'a detail that is missing leaves nothing behind' );
$check( str_contains( $html, 'Today from' ) || str_contains( $html, 'Closed today' ), 'footer keeps what is filled' );
$restore( $stored );
$other = '<!-- wp:paragraph --><p>Plain</p><!-- /wp:paragraph -->';
$check( str_contains( do_blocks( $other ), 'Plain' ), 'blocks without a binding stay' );

// The front page is a page, or the journal when the site shows its latest posts.
$template = static function () {
	global $_wp_current_template_id;
	$_wp_current_template_id = '';
	get_front_page_template();

	return $_wp_current_template_id;
};
$check( str_ends_with( $template(), '//front-page' ), 'a page as front page has its template' );
$front = get_option( 'show_on_front' );
update_option( 'show_on_front', 'posts' );
$check( '' === $template(), 'latest posts do not use the template of a page' );
update_option( 'show_on_front', $front );

// The notice ends with its last day.
$notice = array();
foreach ( array( 'show', 'text', 'until' ) as $name ) {
	$notice[ "uwp_kerbit_notice_$name" ] = get_option( "uwp_kerbit_notice_$name", null );
	delete_option( "uwp_kerbit_notice_$name" );
}
$check( '' === $render( 'notice' ), 'no notice unless it is switched on' );
update_option( 'uwp_kerbit_notice_show', '1' );
update_option( 'uwp_kerbit_notice_text', "Closed $evil" );
$html = $render( 'notice' );
$check( str_contains( $html, 'Closed' ) && ! str_contains( $html, '<script' ), 'notice prints and escapes' );
update_option( 'uwp_kerbit_notice_until', '2020-01-01' );
$check( '' === $render( 'notice' ), 'old notice is gone' );
$check( ! str_contains( $html, 'data-wp-init' ), 'a notice without a last day needs no script' );
$last = wp_date( 'Y-m-d' );
update_option( 'uwp_kerbit_notice_until', $last );
$end = date_create_immutable( "$last +1 day", wp_timezone() )->getTimestamp();
$check( str_contains( html_entity_decode( $render( 'notice' ) ), '"end":' . $end ), 'the browser knows when the notice ends' );
$restore( $notice );

// Demo setup: a second run adds nothing and keeps what the owner changed.
if ( $with ) {
	require_once get_template_directory() . '/demo/content.php';
	wp_set_current_user( 1 );
	$home = (int) get_option( 'page_on_front' );
	$old  = get_post( $home )->post_content;
	wp_update_post( wp_slash( array( 'ID' => $home, 'post_content' => '<!-- wp:paragraph --><p>Mine</p><!-- /wp:paragraph -->' ) ) );
	delete_option( 'uwp_kerbit_phone' );
	$result = uwp_kerbit_demo_setup();
	$check( is_array( $result ) && 0 === array_sum( $result ), 'second setup creates nothing' );
	$check( str_contains( get_post( $home )->post_content, 'Mine' ), 'second setup keeps an edited page' );
	$check( false === get_option( 'uwp_kerbit_phone' ), 'second setup keeps an emptied value' );
	wp_update_post( wp_slash( array( 'ID' => $home, 'post_content' => $old ) ) );
	$restore( array( 'uwp_kerbit_phone' => $phone ) );
}

// Admin notice only when the plugin is missing.
wp_set_current_user( 1 );
ob_start();
do_action( 'admin_notices' );
$html = ob_get_clean();
$check( ! $with === (bool) preg_match( '~Kerbit needs the plugin <a [^>]*href="https://www\.unleash-wp\.com/plugins/easy-fields"[^>]* target="_blank"~', $html ), 'notice matches the plugin state' );

// Whoever writes posts also writes the attributes of blocks. A bent one never stops the page.
$bent = array(
	'bindings as text'         => '<!-- wp:paragraph {"metadata":{"bindings":"x"}} --><p>Hi</p><!-- /wp:paragraph -->',
	'a binding as text'        => '<!-- wp:paragraph {"metadata":{"bindings":{"content":"x"}}} --><p>Hi</p><!-- /wp:paragraph -->',
	'a source as list'         => '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":["a"]}}}} --><p>Hi</p><!-- /wp:paragraph -->',
	'arguments as text'        => '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/venue","args":"x"}}}} --><p>Hi</p><!-- /wp:paragraph -->',
	'a key of Venue as list'   => '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/venue","args":{"key":["a"]}}}}} --><p>Hi</p><!-- /wp:paragraph -->',
	'a key of the dish as list' => '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/dish","args":{"key":["a"]}}}}} --><p>Hi</p><!-- /wp:paragraph -->',
	'metadata as text'         => '<!-- wp:paragraph {"metadata":"x"} --><p>Hi</p><!-- /wp:paragraph -->',
	'a class of a menu'        => '<!-- wp:navigation {"className":["a"],"overlay":["a"]} --><!-- wp:navigation-link {"label":"Hi","url":["a"],"id":["a"],"kind":["a"]} /--><!-- /wp:navigation -->',
	'a class of a list'        => '<!-- wp:query {"query":"x"} --><div class="wp-block-query"><!-- wp:post-template {"className":["a"]} --><!-- wp:post-title /--><!-- /wp:post-template --></div><!-- /wp:query -->',
	'an icon and a picture'    => '<!-- wp:icon {"icon":["a"],"ariaLabel":["a"]} /--><!-- wp:image {"id":["a"]} --><figure class="wp-block-image"><img src="a.png" alt=""/></figure><!-- /wp:image -->',
	'questions without a form' => '<!-- wp:accordion {"questions":["a"]} --><div class="wp-block-accordion"><!-- wp:accordion-item --><div></div><!-- /wp:accordion-item --></div><!-- /wp:accordion -->',
);
$shapes = array( 'x', 'https://example.org', array( 'x' ), array( array( 'x' ) ), array( 'url' => array( 'x' ), 'title' => array( 'x' ), 'id' => array( 'x' ) ), 7, true );
// Stored HTML may say anything too. The picture has a credit, so the theme reads what stands around it.
$signed = wp_insert_attachment( array( 'post_mime_type' => 'image/png' ), 'uwp-signed.png' );
update_post_meta( $signed, 'uwp_credit', 'Mara' );
foreach ( array( '{"imageId":["x"]}', '{"imageId":{"x":["x"]}}', '{"imageId":7}', '["x"]', '"x"', '7', '{', '' ) as $context ) {
	$bent[ "the place of a large picture as $context" ] = '<!-- wp:image {"id":' . $signed . '} --><figure class="wp-block-image wp-lightbox-container" data-wp-context="' . esc_attr( $context ) . '"><img src="https://e.test/a.jpg" alt=""/></figure><!-- /wp:image -->';
	$bent[ "a submenu of the overlay as $context" ]     = '<!-- wp:navigation {"className":"uwp-kerbit-overlay__menu"} --><!-- wp:navigation-submenu {"label":"Hi","url":"/"} --><li class="has-child" data-wp-context="' . esc_attr( $context ) . '">Hi</li><!-- /wp:navigation-submenu --><!-- /wp:navigation -->';
}
foreach ( glob( get_template_directory() . '/blocks/*/block.php' ) as $file ) {
	$definition = require $file;
	$fields     = array_filter( $definition['easy_fields'] ?? array(), static fn( $field ) => ! in_array( $field['type'], array( 'tab', 'message' ), true ) );
	$filled     = array_map( static fn( $field ) => 'link' === $field['type'] ? array( 'url' => '/', 'title' => 'x' ) : ( key( array_intersect_key( array( 'link' => 1, 'picked' => 1 ), $field['choices'] ?? array() ) ) ?? $field['default'] ?? 'x' ), $fields );
	foreach ( isset( $definition['name'] ) ? array_keys( $fields + array( 'className' => 1, 'align' => 1, 'anchor' => 1 ) ) : array() as $name ) {
		foreach ( $shapes as $shape ) {
			$bent[ "{$definition['name']} $name as " . wp_json_encode( $shape ) ] = get_comment_delimited_block_content( $definition['name'], array( $name => $shape ) + $filled, '' );
		}
	}
}
$inner = '<div class="wp-block"><figure><a href="#"><img src="a.png" alt=""/></a></figure></div>';
foreach ( array( 'paragraph', 'image', 'gallery', 'media-text', 'cover', 'icon', 'accordion', 'breadcrumbs', 'navigation', 'navigation-link', 'navigation-submenu', 'navigation-overlay-close', 'post-featured-image', 'post-date', 'post-excerpt', 'query', 'group' ) as $name ) {
	foreach ( array( 'className', 'overlay', 'label', 'url', 'id', 'kind', 'mediaId', 'icon', 'ariaLabel', 'questions', 'query', 'opensInNewTab', 'metadata' ) as $key ) {
		foreach ( $shapes as $shape ) {
			$bent[ "core/$name $key as " . wp_json_encode( $shape ) ] = get_comment_delimited_block_content( "core/$name", array( $key => $shape ), $inner );
		}
	}
}

// WordPress itself may stumble over a wrong shape. Ours is what one of our files began.
$is_ours = static fn( $files ) => (bool) preg_grep( '#/(blocks|inc|patterns)/#', array_filter( $files, static fn( $path ) => str_starts_with( (string) $path, get_template_directory() ) || str_starts_with( (string) $path, realpath( get_template_directory() ) ) ) );
$notices = array();
set_error_handler( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- Notices of WordPress about these shapes do not belong in the log.
	static function ( $level, $message, $path, $line ) use ( &$notices, $is_ours ) {
		if ( $is_ours( array( $path ) ) ) {
			$notices[] = $message . ' in ' . basename( dirname( $path ) ) . '/' . basename( $path ) . ':' . $line;
		}
		return true;
	}
);
foreach ( $bent as $name => $markup ) {
	$notices = array();
	try {
		$html = do_blocks( wp_unslash( wp_filter_post_kses( wp_slash( $markup ) ) ) );
		$check( ! str_contains( $markup, '<p>Hi</p>' ) || str_contains( $markup, 'uwp-kerbit/' ) || str_contains( $html, 'Hi' ), "the text stays with $name" );
	} catch ( Throwable $error ) {
		$check( ! $is_ours( array( $error->getFile(), ...array_column( $error->getTrace(), 'file' ) ) ), "$name stops the page: " . $error->getMessage() . ' in ' . basename( dirname( $error->getFile() ) ) . '/' . basename( $error->getFile() ) . ':' . $error->getLine() );
	}
	$check( array() === $notices, "$name: " . ( $notices[0] ?? '' ) );
}
restore_error_handler();

// Nothing stays behind.
$wpdb->query( 'ROLLBACK' );
wp_cache_flush();
$after = $own_options();
$check( $before == $after, 'the test leaves every option of the theme as it was' ); // phpcs:ignore Universal.Operators.StrictComparisons.LooseEqual -- Two lists of row objects.
$unmarked = array_filter( array_keys( $after ), static fn( $name ) => str_starts_with( $name, 'uwp_kerbit_' ) && ! str_starts_with( $name, 'uwp_kerbit_demo' ) && ! isset( $after[ "_$name" ] ) );
$check( array() === $unmarked, 'every value has the mark of Easy Fields, missing at ' . implode( ', ', $unmarked ) );

echo ( $with ? 'with' : 'without' ) . " plugin: $fails failed\n";
exit( $fails ? 1 : 0 );
