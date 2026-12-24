<?php
/**
 * The photos of the example content: what they show, who took them and under which licence.
 * The media library and the page Credits read this list, and tests/static.py compares it with the files and with PHOTOS.md.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$uwp_kerbit_unsplash = static fn( $alt, $author, $id ) => array( 'alt' => $alt, 'author' => $author, 'page' => 'https://unsplash.com/photos/' . $id, 'licence' => 'Unsplash License' );

return array(
	'steak-fire'         => $uwp_kerbit_unsplash( 'A tomahawk steak over the open fire of the grill', 'Emerson Vieira', '_aR4l6fj6wQ' ),
	'rib-of-beef'        => $uwp_kerbit_unsplash( 'Sliced rib of beef, pink inside, in a black pan', 'Sebastian Doll', 'wxt4m8ECpgM' ),
	'beef-fillet'        => $uwp_kerbit_unsplash( 'Beef fillet, cut open, with herbs', 'Justus Menke', '62XLglIrTJc' ),
	'lamb-shank'         => $uwp_kerbit_unsplash( 'A lamb shank with peppers on a dark plate', 'Ethan Smith', '3B_Vlmcd-dY' ),
	'lobster'            => $uwp_kerbit_unsplash( 'A grilled lobster with potatoes and green pepper', 'Katie Musial', 'TbgRGRSwlNo' ),
	'oyster-journal'     => $uwp_kerbit_unsplash( 'Open oysters on ice with a slice of lemon', 'Edoardo Cuoghi', '3PNVc3O7Gb4' ),
	'scallops'           => $uwp_kerbit_unsplash( 'Four baked scallops in their shells on a laid table', 'Lydia Ring', 'n_BnLlFe4n8' ),
	'blinis-caviar'      => $uwp_kerbit_unsplash( 'Small pancakes with smoked salmon, caviar and dill', 'Jermaine Ee', 'N4uL-KObHRw' ),
	'beef-tartare'       => $uwp_kerbit_unsplash( 'Beef tartare with an egg yolk, onion and crisps', 'Alexandra Tran', 'fWfRv-qdlUU' ),
	'prawns'             => $uwp_kerbit_unsplash( 'Grilled prawns on a dark stone plate', 'Andres Medina', 'Rm1Ca_g5Wck' ),
	'plating'            => $uwp_kerbit_unsplash( 'Dark sauce runs from a spoon onto a plate', 'Urban Gyllström', 'MaWMfm-HCqQ' ),
	'long-table'         => $uwp_kerbit_unsplash( 'A long table under a tall chandelier in a dark room', 'Janay Peters', 'OGtDgKzMwJU' ),
	'dining-hall'        => $uwp_kerbit_unsplash( 'A bright dining room with wooden tables and white lamps', 'Glenov Brankovic', 'e4B5AvA7Jqo' ),
	'dining-evening'     => $uwp_kerbit_unsplash( 'Laid tables under warm lamps in a dark dining room', 'takahiro taguchi', '8l_RuuZrOyY' ),
	'dining-room'        => $uwp_kerbit_unsplash( 'Two tables with white cloths in front of a wall of dark wood', 'Tanja Tepavac', 'jSH-7IjJVsQ' ),
	'fig-cocktail'       => $uwp_kerbit_unsplash( 'A drink with cream and a slice of fig on green marble', 'Madeline Liu', 'uqU1IaKpHbg' ),
	'red-wine'           => $uwp_kerbit_unsplash( 'A glass of red wine beside a steak in an iron pan', 'Bundo Kim', 'r67OB1KaI4A' ),
	'cellar'             => $uwp_kerbit_unsplash( 'A wine cellar with a round table under a large lamp', 'Reagan M.', 'PlbfFjBg3ZQ' ),
	'robin-hale'         => $uwp_kerbit_unsplash( 'A cook in a leather apron smiles and holds a plate', 'Filip Rankovic Grobgaard', 'U7it7QNlxa0' ),
	'mina-reyes'         => $uwp_kerbit_unsplash( 'A cook with a black cap smiles over the counter bell', 'Rene Spata', '20SLLdxZynk' ),
	'sam-okoro'          => $uwp_kerbit_unsplash( 'A woman in a white shirt with a bow tie and an apron', 'Steven Cleghorn', 'psomVjxL29Y' ),
	'sommelier-marco'    => $uwp_kerbit_unsplash( 'A man with a beard and a blue apron smiles into the camera', 'Andreas Dick', 'VgN8jRr03kQ' ),
	'evening-table'      => $uwp_kerbit_unsplash( 'A table with glasses and a small lamp in front of dark wood panels', 'Andreas Conrad', 'ZuH8IW-047k' ),
	'evening-glass'      => $uwp_kerbit_unsplash( 'An empty wine glass beside a candle on a table with moss', 'Jana Belonina', 'JJNeypwvXrs' ),
	'evening-pan'        => $uwp_kerbit_unsplash( 'Flames rise from a pan over the fire', 'engin akyurt', 'vUlsoVpTbZs' ),
	'evening-plate'      => $uwp_kerbit_unsplash( 'A dish with lobster on a black plate, seen from above', 'Trình Minh Thư', 'a6kYPun9_ao' ),
	'evening-friends'    => $uwp_kerbit_unsplash( 'Friends laugh at a laid table in the evening', 'OurWhisky Foundation', 'jlXtAvGx_hg' ),
	'evening-oven'       => $uwp_kerbit_unsplash( 'Logs burn in a round oven', 'Rick Barrett', '4GNyMaoOV8c' ),
	'evening-long-table' => $uwp_kerbit_unsplash( 'A long table laid with glasses in the evening light', 'Lilian Do Khac', 'HfpqyrlRlpI' ),
);
