<?php
/**
 * The example content as data. demo/content.php sends it to the abilities of Easy Fields.
 * A value such as photo:bread stands for the ID of an imported photo, page:menu for the address of a page.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$uwp_kerbit_paragraph = static fn( $text ) => array( 'name' => 'core/paragraph', 'values' => array( 'content' => $text ) );
$uwp_kerbit_heading   = static fn( $text, $level = 2 ) => array( 'name' => 'core/heading', 'values' => array( 'content' => $text, 'level' => $level ) );
$uwp_kerbit_section   = static fn( $name, array $values ) => array( 'name' => 'uwp-kerbit/' . $name, 'values' => array( 'align' => 'full' ) + $values );
$uwp_kerbit_entries   = static function ( array ...$entries ) {
	$values = array();
	foreach ( $entries as $at => list( $icon, $title, $text ) ) {
		$number  = $at + 1;
		$values += array( "icon_$number" => 'uwp-kerbit/' . $icon, "title_$number" => $title, "text_$number" => $text );
	}

	return $values;
};

$uwp_kerbit_people = array();
foreach (
	array(
		array( 'mina-reyes', 'Mina Reyes', 'Sous chef', 'Buys the fish at six in the morning and decides what goes on the menu.' ),
		array( 'sam-okoro', 'Sam Okoro', 'Host', 'Remembers your table, your name and how you like your steak.' ),
		array( 'sommelier-marco', 'Marco Silva', 'Wine', 'Finds the right glass for you, also when you only want one.' ),
	) as $uwp_kerbit_at => list( $uwp_kerbit_photo, $uwp_kerbit_name, $uwp_kerbit_role, $uwp_kerbit_line )
) {
	$uwp_kerbit_number  = $uwp_kerbit_at + 1;
	$uwp_kerbit_people += array( "photo_$uwp_kerbit_number" => 'photo:' . $uwp_kerbit_photo, "name_$uwp_kerbit_number" => $uwp_kerbit_name, "role_$uwp_kerbit_number" => $uwp_kerbit_role, "line_$uwp_kerbit_number" => $uwp_kerbit_line );
}

return array(
	'photos'     => require __DIR__ . '/photos.php',

	'options'    => array(
		'street'      => 'Example Street 12',
		'city'        => '1070 Vienna',
		'phone'       => '+43 1 000 00 00',
		'email'       => 'hello@example.com',
		'map'         => 'https://www.openstreetmap.org/#map=16/48.2020/16.3490',
		'reserve_by'  => 'phone',
		'mon_service' => 'closed',
		'tue_service' => 'closed',
		'wed_service' => 'day',
		'wed_from'    => '17:00:00',
		'wed_to'      => '23:00:00',
		'thu_service' => 'day',
		'thu_from'    => '17:00:00',
		'thu_to'      => '23:00:00',
		'fri_service' => 'day',
		'fri_from'    => '17:00:00',
		'fri_to'      => '00:30:00',
		'sat_service' => 'split',
		'sat_from'    => '12:00:00',
		'sat_to'      => '15:00:00',
		'sat_from_2'  => '17:00:00',
		'sat_to_2'    => '00:30:00',
		'sun_service' => 'day',
		'sun_from'    => '12:00:00',
		'sun_to'      => '21:00:00',
		'instagram'   => 'https://example.com/instagram',
		'facebook'    => 'https://example.com/facebook',
	),

	'courses'    => array(
		'small-plates'   => array( 'Small plates', 'Made to share, or to begin with.' ),
		'from-the-fire'  => array( 'From the fire', 'Everything here has met the oak embers, some of it for hours.' ),
		'from-the-sea'   => array( 'From the sea', 'What the boats brought in, cooked as little as possible.' ),
		'cellar-and-bar' => array( 'Cellar and bar', 'Wines from growers we visit, and a few drinks of our own.' ),
	),

	'dishes'     => array(
		'oyster'          => array(
			'title'  => 'Oyster on ice',
			'course' => 'small-plates',
			'fields' => array( 'description' => 'Opened when you order, with shallot vinegar and lemon.', 'price' => 7, 'allergens' => array( 'molluscs', 'sulphites' ) ),
			'blocks' => array( $uwp_kerbit_paragraph( 'They arrive from Brittany twice a week. We open each one at the counter and leave it alone, because an oyster needs nothing but a little acid.' ) ),
		),
		'scallops'        => array(
			'title'  => 'Scallops in the shell',
			'course' => 'small-plates',
			'photo'  => 'scallops',
			'fields' => array( 'description' => 'Four of them, baked in their shells with brown butter.', 'price' => 34, 'allergens' => array( 'molluscs', 'milk' ), 'signature' => true, 'place' => 1 ),
			'blocks' => array( $uwp_kerbit_paragraph( 'They go into the oven beside the fire for four minutes and stay in their shells. Take the butter that is left with a piece of bread.' ) ),
		),
		'tartare'         => array(
			'title'  => 'Beef tartare',
			'course' => 'small-plates',
			'photo'  => 'beef-tartare',
			'fields' => array( 'description' => 'Cut by hand, with egg yolk and pickled onion.', 'price' => 28, 'allergens' => array( 'egg', 'mustard' ), 'signature' => true, 'place' => 4 ),
			'blocks' => array( $uwp_kerbit_paragraph( 'We cut the fillet with a knife when you order, never before. The yolk goes on top, and you mix it at the table.' ) ),
		),

		'blinis'          => array(
			'title'  => 'Blinis and caviar',
			'course' => 'small-plates',
			'photo'  => 'blinis-caviar',
			'fields' => array( 'description' => 'Small warm pancakes with smoked salmon, caviar, sour cream and dill.', 'price' => 29, 'allergens' => array( 'gluten', 'egg', 'milk', 'fish' ), 'signature' => true, 'place' => 8 ),
			'blocks' => array( $uwp_kerbit_paragraph( 'The pancakes come straight from the pan. The caviar comes cold, and that is the whole idea.' ) ),
		),

		'leeks'           => array(
			'title'  => 'Leeks from the embers',
			'course' => 'small-plates',
			'fields' => array( 'description' => 'Burnt outside, soft inside, with hazelnut and mustard.', 'price' => 16, 'diet' => 'vegan', 'allergens' => array( 'nuts', 'mustard' ) ),
		),
		'tomahawk'        => array(
			'title'  => 'Tomahawk for two',
			'course' => 'from-the-fire',
			'photo'  => 'steak-fire',
			'fields' => array( 'description' => 'Dry aged for forty days, carved at your table.', 'price' => 128, 'signature' => true, 'place' => 2 ),
			'blocks' => array( $uwp_kerbit_paragraph( 'The steak weighs a little more than a kilo. It rests beside the fire for an hour, gets its crust over the flame at the end, and we carve it in front of you.' ) ),
		),
		'rib-of-beef'     => array(
			'title'  => 'Rib of beef',
			'course' => 'from-the-fire',
			'photo'  => 'rib-of-beef',
			'fields' => array( 'description' => 'From the bone, with smoked salt and bone marrow.', 'price' => 54, 'signature' => true, 'place' => 5 ),
			'blocks' => array( $uwp_kerbit_paragraph( 'We roast the rib whole and cut it when you order. The slices from the edge have more smoke, the ones from the middle are softer. Tell us which you like.' ) ),
		),
		'beef-fillet'     => array(
			'title'  => 'Beef fillet and pepper',
			'course' => 'from-the-fire',
			'photo'  => 'beef-fillet',
			'fields' => array( 'description' => 'Green pepper, garden herbs, potato gratin.', 'price' => 48, 'allergens' => array( 'milk' ) ),
			'blocks' => array( $uwp_kerbit_paragraph( 'The fillet takes on smoke for only a few minutes. The pepper is crushed by hand and goes into the pan with the butter.' ) ),
		),
		'lamb-shank'      => array(
			'title'  => 'Lamb shank',
			'course' => 'from-the-fire',
			'photo'  => 'lamb-shank',
			'fields' => array( 'description' => 'Cooked slowly for a whole night, with peppers and mash.', 'price' => 46, 'allergens' => array( 'celery', 'milk', 'sulphites' ), 'signature' => true, 'place' => 7 ),
			'blocks' => array( $uwp_kerbit_paragraph( 'The shank goes into the oven when the last guests leave and comes out in the morning. In the evening it needs only a little heat from the embers and its own sauce.' ) ),
		),

		'cabbage'         => array(
			'title'  => 'Cabbage from the embers',
			'course' => 'from-the-fire',
			'fields' => array( 'description' => 'Roasted whole until sweet, with brown butter, sesame and lemon.', 'price' => 26, 'diet' => 'vegetarian', 'allergens' => array( 'sesame', 'milk' ) ),
		),
		'lobster'         => array(
			'title'  => 'Lobster from the grill',
			'course' => 'from-the-sea',
			'photo'  => 'lobster',
			'fields' => array( 'description' => 'Served whole, with green pepper, potatoes and chilli.', 'price' => 68, 'allergens' => array( 'shellfish', 'milk' ), 'signature' => true, 'place' => 3 ),
			'blocks' => array( $uwp_kerbit_paragraph( 'We halve it, brush it with butter and lay it on the grill shell side down. It comes to the table whole, with a cloth and plenty of napkins.' ) ),
		),
		'prawns'          => array(
			'title'  => 'Prawns over charcoal',
			'course' => 'from-the-sea',
			'photo'  => 'prawns',
			'fields' => array( 'description' => 'Grilled in the shell, with garlic butter and lime.', 'price' => 38, 'allergens' => array( 'shellfish', 'milk' ), 'signature' => true, 'place' => 6 ),
			'blocks' => array( $uwp_kerbit_paragraph( 'They stay in the shell, so they keep their juice over the heat. Use your fingers, we bring a bowl of warm water with lemon.' ) ),
		),

		'fish-of-the-day' => array(
			'title'  => 'Whole fish of the day',
			'course' => 'from-the-sea',
			'fields' => array( 'description' => 'For two, grilled on the bone. We show it to you before we cook it.', 'pricing' => 'ask', 'allergens' => array( 'fish' ) ),
		),
		'mussels'         => array(
			'title'  => 'Mussels in white wine',
			'course' => 'from-the-sea',
			'fields' => array( 'description' => 'Shallots, garlic, parsley.', 'price' => 24, 'allergens' => array( 'molluscs', 'sulphites' ), 'sold_out' => true, 'sold_out_note' => 'Back on Thursday' ),
		),
		'fig-and-coffee'  => array(
			'title'  => 'Fig and coffee',
			'course' => 'cellar-and-bar',
			'photo'  => 'fig-cocktail',
			'fields' => array( 'description' => 'Rye and cold coffee under cream, with a slice of fig.', 'price' => 18, 'diet' => 'vegetarian', 'allergens' => array( 'gluten', 'milk' ) ),
		),

		'blaufraenkisch'  => array(
			'title'  => 'Blaufränkisch',
			'course' => 'cellar-and-bar',
			'fields' => array( 'description' => 'Dark cherry and pepper, two years in the barrel.', 'pricing' => 'two', 'price_label' => 'Glass', 'price' => 12, 'price_2_label' => 'Bottle', 'price_2' => 68, 'allergens' => array( 'sulphites' ) ),
		),
		'veltliner'       => array(
			'title'  => 'Grüner Veltliner',
			'course' => 'cellar-and-bar',
			'fields' => array( 'description' => 'Dry, green apple, a little salt.', 'pricing' => 'two', 'price_label' => 'Glass', 'price' => 9.5, 'price_2_label' => 'Bottle', 'price_2' => 54, 'allergens' => array( 'sulphites' ) ),
		),
		'grape-juice'     => array(
			'title'  => 'Grape juice and verjuice',
			'course' => 'cellar-and-bar',
			'fields' => array( 'description' => 'Pressed in autumn, without alcohol.', 'price' => 8, 'diet' => 'vegan' ),
		),
	),

	'pages'      => array(
		'home'    => array(
			'title'   => 'Home',
			'excerpt' => 'A restaurant in Vienna with an open oak fire and forty seats. See the menu, meet the kitchen and reserve a table.',
			'blocks'  => array(
				$uwp_kerbit_section( 'hero', array( 'heading' => 'Oak, fire and time', 'text' => 'A restaurant in Vienna with an open oak fire, lit hours before you come. The table is yours for the whole evening.', 'image' => 'photo:steak-fire', 'action' => 'reserve', 'second_link' => array( 'title' => 'See the menu', 'url' => 'page:menu' ) ) ),
				$uwp_kerbit_section(
					'features',
					array( 'heading' => 'What we take our time for', 'image' => 'photo:beef-fillet' ) + $uwp_kerbit_entries(
						array( 'oak-fire', 'Oak fire', 'We light it hours before the first guest, so the embers are ready when you sit down.' ),
						array( 'fish', 'From the market', 'The menu follows what came in this morning and changes with it.' ),
						array( 'wine-glass', 'Wine by the glass', 'Every bottle on the list is open, so you can change with each course.' ),
						array( 'cloche', 'Your table, all evening', 'We give each table away once a night, so nobody asks you to hurry.' )
					)
				),
				$uwp_kerbit_section( 'team', array( 'heading' => 'Tonight, we cook for you', 'text' => 'Robin Hale lights the fire every morning and stays until the last plate has left the kitchen. It is open to the room, so come over and say hello.', 'image' => 'photo:robin-hale', 'link' => array( 'title' => 'Meet the team', 'url' => 'page:about#team' ) ) + $uwp_kerbit_people ),
				$uwp_kerbit_section( 'courses', array( 'heading' => 'What we serve' ) ),
				$uwp_kerbit_section( 'house-dishes', array( 'heading' => 'What guests come back for', 'text' => 'The rest of the menu changes with the market and with what the boats bring in. These eight stay all year.' ) ),
				$uwp_kerbit_section( 'visit', array( 'heading' => 'Find us', 'text' => 'Three minutes from the tram, through the red door. The entrance is step free.' ) ),
				$uwp_kerbit_section( 'cta', array( 'heading' => 'Stay for one more glass', 'text' => 'Our wines come from small growers, and every one of them is also poured by the glass. Ask us which one suits the end of your evening.', 'image' => 'photo:red-wine', 'action' => 'link', 'link' => array( 'title' => 'See the wines', 'url' => 'course:cellar-and-bar' ) ) ),
			),
		),
		'menu'    => array(
			'title'   => 'Menu',
			'excerpt' => 'Small plates, meat and fish from the oak fire, and wine by the glass. The menu changes with the market and names prices and allergens.',
			'blocks'  => array(
				$uwp_kerbit_section( 'hero', array( 'heading' => 'Menu', 'text' => 'It changes with the market, often on a Wednesday. What you read here is what the kitchen cooks tonight.', 'image' => 'photo:rib-of-beef', 'height' => 'short' ) ),
				$uwp_kerbit_section( 'menu', array( 'background' => 'var:preset|color|paper', 'note' => 'Tell us about allergies before you order. All prices include service.', 'show_filter' => true ) ),
				$uwp_kerbit_section( 'cta', array( 'heading' => 'A table for tonight?', 'text' => 'We keep a few seats at the counter for guests who call the same day. Tell us how many you are, and we tell you when to come.', 'action' => 'reserve' ) ),
			),
		),
		'about'   => array(
			'title'   => 'About',
			'excerpt' => 'How we cook at Ember & Oak: an open oak fire in the middle of the room, a small team in the kitchen and one seating a night.',
			'anchors' => array( 3 => 'team' ),
			// Before the block at this position.
			'markup'  => array(
				2 => static fn( array $photos ) => uwp_kerbit_demo_gallery( 'An evening with us', 'From the first glass to the last ember.', array( 'evening-table', 'evening-glass', 'evening-pan', 'evening-plate', 'evening-oven', 'evening-long-table' ), $photos ),
			),
			'blocks'  => array(
				$uwp_kerbit_section( 'hero', array( 'heading' => 'About the house', 'text' => 'Everything we do begins at the fire. The kitchen stands in the middle of the room, so you can watch your plate being finished.', 'image' => 'photo:dining-hall', 'height' => 'short' ) ),
				$uwp_kerbit_section( 'media-text', array( 'heading' => 'The sauce takes two days', 'text' => 'Fire is quick, everything around it is slow. Our beef hangs for forty days, the bones simmer from one evening to the next but one, and the oak dries behind the house for two years before we burn it.', 'image' => 'photo:plating', 'side' => 'right' ) ),
				$uwp_kerbit_section(
					'features',
					array( 'heading' => 'A room for forty', 'text' => 'The house is old, and we changed as little as we could. The tables come from the joiner next door.', 'image' => 'photo:dining-room', 'edge' => true ) + $uwp_kerbit_entries(
						array( 'candle', 'Beams from 1890', 'We left the old wood as we found it, dark from a hundred winters.' ),
						array( 'cutlery', 'Forty seats', 'Never more, so the kitchen can cook every plate itself.' ),
						array( 'cloche', 'One seating', 'Your table is yours for the evening, nobody asks you to hurry.' )
					)
				),
				$uwp_kerbit_section( 'team', array( 'heading' => 'The people in the kitchen', 'text' => 'Robin Hale learned to cook on an open fire and never wanted another stove. Mina, Sam and Marco have been with him since the first evening.', 'image' => 'photo:robin-hale' ) + $uwp_kerbit_people ),
				$uwp_kerbit_section( 'quote', array( 'quote' => 'Good food needs time, and so do good evenings.', 'author' => 'The kitchen', 'image' => 'photo:evening-friends', 'focus' => 'right' ) ),
				$uwp_kerbit_section(
					'questions',
					array(
						'heading'    => 'Good to know',
						'question_1' => 'Are children welcome?',
						'answer_1'   => 'Yes, at every table. We have high chairs and smaller plates.',
						'question_2' => 'May I bring my dog?',
						'answer_2'   => 'Yes. Tell us when you reserve, and we keep a quiet corner table for you both.',
						'question_3' => 'Do you cook for allergies?',
						'answer_3'   => 'Most of the time. The menu names what each dish contains. Call us the day before, so the kitchen has time to prepare.',
						'question_4' => 'How many can come?',
						'answer_4'   => 'In the dining room we seat groups of up to eight. For more, the long table under the chandelier has room for sixteen.',
						'question_5' => 'What if we cancel?',
						'answer_5'   => 'Call us as early as you can, at best a day before. It costs nothing, and someone else can have the table.',
					)
				),
				$uwp_kerbit_section( 'cta', array( 'heading' => 'Come a little early', 'text' => 'We pour the first drink at the bar while your table is being laid. Ask for the small plate that goes with it, it changes every evening.', 'image' => 'photo:fig-cocktail', 'action' => 'reserve' ) ),
			),
		),
		'visit'   => array(
			'title'   => 'Visit',
			'excerpt' => 'Address, opening hours and reservations of Ember & Oak in Vienna, and the wine cellar for parties of up to eight.',
			// Places on the page a menu can link to, by the position of the block.
			'anchors' => array( 1 => 'find-us', 2 => 'parties' ),
			'blocks'  => array(
				$uwp_kerbit_section( 'hero', array( 'heading' => 'Visit', 'text' => 'Look for the red door and the lamp in the window. Someone will take your coat and show you to your table.', 'image' => 'photo:dining-evening', 'height' => 'short', 'show_status' => true ) ),
				$uwp_kerbit_section( 'visit', array( 'heading' => 'Find us', 'text' => 'Three minutes from the tram, through the red door. The entrance is step free. To reserve a table, call us and say how many you are and when you would like to come.', 'action' => 'reserve' ) ),
				$uwp_kerbit_section( 'media-text', array( 'heading' => 'Parties and wine evenings', 'text' => 'The wine cellar has one round table for up to eight guests. Write to us with your date and we send you a menu.', 'image' => 'photo:cellar', 'side' => 'right', 'action' => 'link', 'link' => array( 'title' => 'Write to us', 'url' => 'mailto:hello@example.com' ) ) ),
			),
		),
		'credits' => array( 'title' => 'Credits', 'excerpt' => 'The photographers and type designers whose work you see on this website.' ),
		'journal' => array( 'title' => 'Journal', 'excerpt' => 'Notes from the kitchen and the cellar: how we hang beef, open oysters and choose our wines.' ),
	),

	// A value such as course:from-the-fire stands for the address of a course.
	'menu'       => array(
		array(
			'title'    => 'Menu',
			'url'      => 'page:menu',
			'children' => array(
				array( 'title' => 'Small plates', 'url' => 'course:small-plates' ),
				array( 'title' => 'From the fire', 'url' => 'course:from-the-fire' ),
				array( 'title' => 'From the sea', 'url' => 'course:from-the-sea' ),
				array( 'title' => 'Cellar and bar', 'url' => 'course:cellar-and-bar' ),
			),
		),
		array( 'title' => 'About', 'url' => 'page:about' ),
		array(
			'title'    => 'Visit',
			'url'      => 'page:visit',
			'children' => array(
				array( 'title' => 'Find us', 'url' => 'page:visit#find-us' ),
				array( 'title' => 'Opening hours', 'url' => 'page:visit#find-us-hours' ),
				array( 'title' => 'Parties and wine evenings', 'url' => 'page:visit#parties' ),
				array( 'title' => 'Reserve a table', 'url' => 'page:visit#find-us-reserve' ),
			),
		),
		array( 'title' => 'Journal', 'url' => 'page:journal' ),
	),

	'explore'    => array(
		array( 'title' => 'Menu', 'url' => 'page:menu' ),
		array( 'title' => 'About the house', 'url' => 'page:about' ),
		array( 'title' => 'Journal', 'url' => 'page:journal' ),
		array( 'title' => 'Visit and parties', 'url' => 'page:visit' ),
	),

	'served'     => array(
		array( 'title' => 'Small plates', 'url' => 'course:small-plates' ),
		array( 'title' => 'From the fire', 'url' => 'course:from-the-fire' ),
		array( 'title' => 'From the sea', 'url' => 'course:from-the-sea' ),
		array( 'title' => 'Cellar and bar', 'url' => 'course:cellar-and-bar' ),
	),

	'legal'      => array(
		array( 'title' => 'Imprint', 'url' => 'https://www.unleash-wp.com/en/imprint/' ),
		array( 'title' => 'Privacy policy', 'url' => 'https://www.unleash-wp.com/en/privacy-policy/' ),
		array( 'title' => 'Credits', 'url' => 'page:credits' ),
	),

	'categories' => array(
		'Kitchen notes'    => 'What we do behind the counter before the first guests arrive, written down by the people who do it.',
		'Wine and growers' => 'Where our wines come from, who makes them, and how a new one finds its way onto the list.',
	),
	'posts'      => array(
		'two-days-with-our-growers' => array(
			'title'    => 'Two days with our growers',
			'days_ago' => 41,
			'category' => 'Wine and growers',
			'excerpt'  => 'Twice a year we close and taste what will be on the menu next.',
			'photo'    => 'cellar',
			'blocks'   => array(
				$uwp_kerbit_paragraph( 'Twice a year we close for two days and drive to the growers whose wine we pour.' ),
				$uwp_kerbit_heading( 'Why old barrels' ),
				$uwp_kerbit_paragraph( 'A new barrel tastes of wood. An old one lets the wine breathe and stays out of the way, and that suits our food better.' ),
				$uwp_kerbit_paragraph( 'The new red is on the menu from this week, by the glass and by the bottle.' ),
			),
		),
		'how-we-open-an-oyster'     => array(
			'title'    => 'How we open an oyster',
			'days_ago' => 23,
			'category' => 'Kitchen notes',
			'excerpt'  => 'A short knife, a steady hand and a little patience are all it takes.',
			'photo'    => 'oyster-journal',
			'blocks'   => array(
				$uwp_kerbit_paragraph( 'We open every oyster at the counter, in front of the guest who ordered it.' ),
				$uwp_kerbit_heading( 'One knife, one turn' ),
				$uwp_kerbit_paragraph( 'The blade goes in at the hinge and turns once. If you hear nothing, it was done well, and the water stays inside the shell.' ),
			),
		),
		'forty-days-for-a-steak'    => array(
			'title'    => 'Forty days for a steak',
			'days_ago' => 6,
			'category' => 'Kitchen notes',
			'excerpt'  => 'What happens while the beef hangs, and why we do not hurry it.',
			'photo'    => 'rib-of-beef',
			'blocks'   => array(
				$uwp_kerbit_paragraph( 'Our beef hangs on the bone for forty days before it sees the fire.' ),
				$uwp_kerbit_heading( 'What time does' ),
				$uwp_kerbit_paragraph( 'The meat loses water and gains taste. It becomes darker outside and softer inside, and it smells a little of nuts.' ),
				$uwp_kerbit_paragraph( 'After that it needs only salt, heat and a good rest beside the embers.' ),
			),
		),
	),
);
