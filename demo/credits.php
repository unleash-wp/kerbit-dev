<?php
/**
 * The page Credits of the example content: every photo with its photographer and licence, and the fonts. It is made of blocks of WordPress, so it can be edited like any page.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_demo_link( $url, $text ) {
	return sprintf( '<a href="%1$s" target="_blank" rel="noopener">%2$s</a>', esc_url( $url ), esc_html( $text ) );
}

function uwp_kerbit_demo_table( array $head, array $rows ) {
	$row = static fn( $cells, $tag ) => '<tr>' . implode( '', array_map( static fn( $cell ) => "<$tag>$cell</$tag>", $cells ) ) . '</tr>';

	return '<!-- wp:table {"hasFixedLayout":false,"className":"uwp-kerbit-credits"} --><figure class="wp-block-table uwp-kerbit-credits"><table><thead>' . $row( $head, 'th' ) . '</thead><tbody>' . implode( '', array_map( static fn( $cells ) => $row( $cells, 'td' ), $rows ) ) . '</tbody></table></figure><!-- /wp:table -->';
}

/** @param array $photos The list from photos.php. @param array $ids The IDs of the imported photos. */
function uwp_kerbit_demo_credits( array $photos, array $ids ) {
	$licences = array(
		'Unsplash License' => 'https://unsplash.com/license',
		'CC0 1.0'          => 'https://creativecommons.org/publicdomain/zero/1.0/',
		'SIL OFL 1.1'      => 'https://openfontlicense.org/',
	);

	$pictures = array();
	foreach ( $photos as $name => $photo ) {
		$pictures[] = array(
			// The words beside it name the picture.
			sprintf( '<img class="wp-image-%1$d" style="width: 96px;" src="%2$s" alt=""/>', $ids[ $name ], esc_url( wp_get_attachment_image_url( $ids[ $name ], 'thumbnail' ) ) ),
			esc_html( $photo['alt'] ),
			uwp_kerbit_demo_link( $photo['page'], $photo['author'] ),
			uwp_kerbit_demo_link( $licences[ $photo['licence'] ], $photo['licence'] ),
		);
	}
	$fonts   = array(
		array( 'Platypi', uwp_kerbit_demo_link( 'https://github.com/d-sargent/platypi', 'David Sargent' ), uwp_kerbit_demo_link( $licences['SIL OFL 1.1'], 'SIL OFL 1.1' ) ),
		array( 'Jost', uwp_kerbit_demo_link( 'https://github.com/indestructible-type/Jost', 'Owen Earl, indestructible type' ), uwp_kerbit_demo_link( $licences['SIL OFL 1.1'], 'SIL OFL 1.1' ) ),
	);
	$text    = static fn( $words ) => '<!-- wp:paragraph --><p>' . esc_html( $words ) . '</p><!-- /wp:paragraph -->';
	$heading = static fn( $words ) => '<!-- wp:heading {"className":"uwp-title uwp-title--card"} --><h2 class="wp-block-heading uwp-title uwp-title--card">' . esc_html( $words ) . '</h2><!-- /wp:heading -->';

	$content = $text( 'These people took the photos you see on this website. We made the photos smaller and thank everyone who shares such work.' )
		. $heading( 'Photos' ) . uwp_kerbit_demo_table( array( 'Photo', 'What it shows', 'Photographer', 'Licence' ), $pictures )
		. $heading( 'Fonts' ) . uwp_kerbit_demo_table( array( 'Font', 'Designer', 'Licence' ), $fonts );

	return '<!-- wp:group {"align":"wide","layout":{"type":"default"}} --><div class="wp-block-group alignwide">' . $content . '</div><!-- /wp:group -->';
}
