/**
 * Fades elements in once when they come into view. Without this file they are simply there.
 * The state is an attribute, because a block with directives writes its classes anew.
 */
import { getElement, store } from '@wordpress/interactivity';

const STEPS = 5;
const PAUSE = 300; // The first screen settles before its lower part comes in.
const isStill = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

const isWaiting = ( { classList, dataset } ) => classList.contains( 'uwp-reveal' ) && ! [ 'shown', 'done' ].includes( dataset.reveal );

const show = ( target ) => {
	// Neighbors that are as far up come along, also those a row cuts off at the side. Swiping then fades nothing. A row of tiles with words of their own says so with data-reveal-row.
	const row = target.closest( '[data-reveal-row]' );
	const edge = row ? window.innerHeight : Math.min( target.getBoundingClientRect().bottom, window.innerHeight );
	[ ...( row?.querySelectorAll( '.uwp-reveal' ) ?? target.parentElement.children ) ]
		.filter( ( element ) => isWaiting( element ) && ( element === target || element.getBoundingClientRect().top < edge ) )
		.forEach( ( element, index ) => {
			observer.unobserve( element );
			element.style.setProperty( '--uwp-reveal-step', Math.min( index, STEPS ) );
			element.dataset.reveal = 'shown';
		} );
};

// The room above counts as seen, so nothing stays hidden after a jump to an anchor or to the end.
const observer = new window.IntersectionObserver(
	( entries ) => entries.forEach( ( { target, isIntersecting } ) => isIntersecting && isWaiting( target ) && show( target ) ),
	{ rootMargin: '1000000px 0px -12%' },
);

const finish = ( { target, currentTarget, propertyName } ) => {
	if ( target === currentTarget && propertyName === 'opacity' && target.dataset.reveal === 'shown' ) {
		target.dataset.reveal = 'done';
	}
};

store( 'uwp/reveal', {
	callbacks: {
		wait() {
			const { ref } = getElement();
			if ( isStill || ! isWaiting( ref ) ) {
				return;
			}
			ref.dataset.reveal = 'waiting';
			ref.addEventListener( 'transitionend', finish );
			// The keyboard can be further down than the eye.
			ref.addEventListener( 'focusin', () => isWaiting( ref ) && show( ref ) );
			if ( ref.getBoundingClientRect().top < window.innerHeight ) {
				setTimeout( () => isWaiting( ref ) && show( ref ), PAUSE );
			} else {
				observer.observe( ref );
			}
		},
	},
} );
