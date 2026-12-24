// While a picture of a gallery is open large, the next and the previous one load and decode, so the arrows never show an empty place.
import { getServerState } from '@wordpress/interactivity';

const overlay = document.querySelector( '.wp-lightbox-overlay' );
const large = overlay?.querySelector( '.lightbox-image-container:not( .lightbox-thumbnail-container ) img' );
const loaded = new Map(); // Holds them, or the browser would throw the decoded pictures away.

// The same source WordPress chooses, else the picture would come twice.
const load = ( { uploadedSrc, lightboxSrcset } ) => {
	if ( loaded.has( uploadedSrc ) ) {
		return;
	}
	const image = new window.Image();
	image.sizes = '100vw';
	image.srcset = lightboxSrcset || '';
	image.src = uploadedSrc;
	image.decode().catch( () => loaded.delete( uploadedSrc ) );
	loaded.set( uploadedSrc, image );
};

const follow = async () => {
	if ( ! overlay.classList.contains( 'active' ) || window.navigator.connection?.saveData ) {
		return;
	}
	// The open picture goes first.
	const source = large.getAttribute( 'src' );
	await large.decode().catch( () => {} );
	const pictures = Object.values( getServerState( 'core/image' ).metadata ?? {} );
	const { galleryId } = pictures.find( ( { uploadedSrc } ) => uploadedSrc === source ) ?? {};
	if ( ! galleryId || source !== large.getAttribute( 'src' ) ) {
		return;
	}
	const row = pictures.filter( ( picture ) => picture.galleryId === galleryId ).sort( ( one, other ) => ( one.order ?? 0 ) - ( other.order ?? 0 ) );
	const at = row.findIndex( ( { uploadedSrc } ) => uploadedSrc === source );
	[ at + 1, at - 1 ].forEach( ( place ) => load( row.at( place % row.length ) ) );
};

// A picture under the mouse is a little larger. WordPress measures it that way, and the large view would miss its place.
const { classList } = document.documentElement;
let under; // The picture below the mouse when the large view has closed.

const rest = () => {
	if ( overlay.classList.contains( 'active' ) ) {
		under = undefined;
		classList.add( 'is-viewing' );
		window.dispatchEvent( new window.Event( 'resize' ) ); // WordPress measures again.
	}
};

// It gets larger again when the mouse leaves it and comes back.
document.addEventListener( 'pointerover', ( { target } ) => {
	if ( ! classList.contains( 'is-viewing' ) || overlay.matches( '.active, .show-closing-animation' ) ) {
		return;
	}
	const now = target.closest( '.wp-lightbox-container' );
	under ??= now;
	if ( ! now || now !== under ) {
		classList.remove( 'is-viewing' );
	}
} );

if ( large ) {
	new window.MutationObserver( rest ).observe( overlay, { attributeFilter: [ 'class' ] } );
	const observer = new window.MutationObserver( follow );
	observer.observe( overlay, { attributeFilter: [ 'class' ] } );
	observer.observe( large, { attributeFilter: [ 'src' ] } );
}
