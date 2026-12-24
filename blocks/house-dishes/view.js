/**
 * Buttons, soft edges and dragging with the mouse. Swiping, the wheel and the arrow keys come from the browser.
 */
import {
	getContext,
	getElement,
	store,
	withScope,
	withSyncEvent,
} from '@wordpress/interactivity';

const CLICK = 5;
// A spring without bouncing: it starts and ends softly and takes on the speed of the hand. One dish takes just under 0.9 s.
const STIFFNESS = 10;
// How closely the row follows the mouse. Lower is softer.
const FOLLOW = 16;
// How far a push carries, in milliseconds of its speed.
const REACH = 320;
const isStill = window.matchMedia( '(prefers-reduced-motion: reduce)' );
const moving = new WeakMap();

const measure = ( track, context ) => {
	const room = track.scrollWidth - track.clientWidth;
	// Languages that run from right to left count below zero.
	const place = Math.abs( track.scrollLeft );
	context.canScroll = room > 1;
	context.atStart = place < 2;
	context.atEnd = place > room - 2;
};

// Where the row can rest: one place for each dish, none beyond the end.
const places = ( track ) => {
	const room = track.scrollWidth - track.clientWidth;
	const slides = [ ...track.querySelectorAll( 'li' ) ];
	const all = slides.map( ( { offsetLeft } ) => {
		const way = offsetLeft - slides[ 0 ].offsetLeft;
		return Math.sign( way ) * Math.min( Math.abs( way ), room );
	} );
	return [ ...new Set( all ) ];
};

const nearest = ( all, value ) =>
	all.reduce( ( best, place ) =>
		Math.abs( place - value ) < Math.abs( best - value ) ? place : best,
	);

// A push faster than the spring can catch would swing beyond the dish.
const withoutBounce = ( speed, way ) =>
	Math.sign( way ) *
	Math.min( Math.max( speed * Math.sign( way ), 0 ), Math.abs( way ) * STIFFNESS );

const stop = ( track ) => {
	window.cancelAnimationFrame( moving.get( track )?.frame );
	moving.delete( track );
	delete track.dataset.motion;
};

const glide = ( track, target, push = 0 ) => {
	if ( isStill.matches ) {
		track.scrollLeft = target;
		stop( track );
		return;
	}
	const before = moving.get( track );
	window.cancelAnimationFrame( before?.frame );
	const state = {
		target,
		place: before?.place ?? track.scrollLeft,
		speed: before?.speed ?? withoutBounce( push * 1000, target - track.scrollLeft ),
	};
	moving.set( track, state );
	// An attribute, because the class belongs to the directives. The browser snaps only when the row has arrived, so nothing jerks.
	track.dataset.motion = 'gliding';

	let last;
	const draw = ( now ) => {
		const time = Math.min( ( now - ( last ?? now ) ) / 1000, 0.032 );
		last = now;
		const away = state.place - target;
		const drift = state.speed + ( STIFFNESS * away );
		const fade = Math.exp( -STIFFNESS * time );
		state.place = target + ( ( away + ( drift * time ) ) * fade );
		state.speed = ( state.speed - ( STIFFNESS * drift * time ) ) * fade;
		if (
			Math.abs( state.place - target ) < 0.5 &&
			Math.abs( state.speed ) < 5
		) {
			track.scrollLeft = target;
			stop( track );
			return;
		}
		track.scrollLeft = state.place;
		state.frame = window.requestAnimationFrame( draw );
	};
	state.frame = window.requestAnimationFrame( draw );
};

const move = ( direction ) => {
	const track = getElement()
		.ref.closest( 'section' )
		.querySelector( '[data-wp-on--scroll]' );
	step( track, direction );
};

const step = ( track, direction ) => {
	// Fast clicks add up, because each one counts from the place the row is on its way to.
	const all = places( track );
	const from =
		moving.get( track )?.target ?? nearest( places( track ), track.scrollLeft );
	const index = all.indexOf( from ) + direction;
	glide( track, all[ Math.max( 0, Math.min( index, all.length - 1 ) ) ] );
};

store( 'uwp-kerbit/house-dishes', {
	actions: {
		previous: () => move( -1 ),
		next: () => move( 1 ),
		follow() {
			measure( getElement().ref, getContext() );
		},
		// Wheel and trackpad belong to the browser alone. They only stop a movement that is under way.
		turn( { deltaX, deltaY } ) {
			const { ref } = getElement();
			if ( Math.abs( deltaX ) > Math.abs( deltaY ) && moving.has( ref ) ) {
				stop( ref );
			}
		},
		type: withSyncEvent( ( event ) => {
			const { ref } = getElement();
			const way = { ArrowLeft: -1, ArrowRight: 1 }[ event.key ];
			if ( way ) {
				event.preventDefault();
				step( ref, ref.matches( ':dir(rtl)' ) ? -way : way );
			}
		} ),
		drag( event ) {
			const { ref } = getElement();
			stop( ref );
			if ( event.pointerType !== 'mouse' || event.button !== 0 ) {
				return;
			}
			const from = event.clientX;
			const place = ref.scrollLeft;
			let isDragged = false;
			let goal = place;
			let shown = place;
			let speed = 0;
			let last;

			// The mouse reports in steps. The row follows it frame by frame, so the steps cannot be seen.
			const draw = ( now ) => {
				const time = Math.min( now - ( last ?? now ), 32 );
				last = now;
				const way = ( goal - shown ) * ( 1 - Math.exp( ( -FOLLOW * time ) / 1000 ) );
				shown += way;
				speed = time ? way / time : speed;
				ref.scrollLeft = shown;
				frame = window.requestAnimationFrame( draw );
			};
			let frame;

			const follow = ( { clientX } ) => {
				if ( ! isDragged && Math.abs( clientX - from ) <= CLICK ) {
					return;
				}
				if ( ! isDragged && ref.contains( ref.ownerDocument.activeElement ) ) {
					ref.ownerDocument.activeElement.blur(); // No ring around a dish after dragging.
				}
				if ( ! isDragged ) {
					isDragged = true;
					ref.dataset.motion = 'dragged';
					frame = window.requestAnimationFrame( draw );
				}
				const room = ref.scrollWidth - ref.clientWidth;
				const ends = ref.matches( ':dir(rtl)' ) ? [ -room, 0 ] : [ 0, room ];
				goal = Math.max( ends[ 0 ], Math.min( place - ( clientX - from ), ends[ 1 ] ) );
			};
			const letGo = () => {
				window.cancelAnimationFrame( frame );
				window.removeEventListener( 'pointermove', follow );
				window.removeEventListener( 'pointerup', letGo );
				window.removeEventListener( 'pointercancel', letGo );
				if ( ! isDragged ) {
					return;
				}
				// Letting go after dragging is no click on the dish below the mouse.
				const block = ( click ) => click.preventDefault();
				ref.addEventListener( 'click', block, { capture: true } );
				setTimeout( () =>
					ref.removeEventListener( 'click', block, { capture: true } ),
				);

				glide( ref, nearest( places( ref ), shown + ( speed * REACH ) ), speed );
			};
			window.addEventListener( 'pointermove', follow );
			window.addEventListener( 'pointerup', letGo );
			window.addEventListener( 'pointercancel', letGo );
		},
	},
	callbacks: {
		watch() {
			const { ref } = getElement();
			const context = getContext();
			const observer = new window.ResizeObserver(
				withScope( () => measure( ref, context ) ),
			);
			observer.observe( ref );
			// The browser would carry the photo or the link away instead of moving the row.
			const still = ( event ) => event.preventDefault();
			ref.addEventListener( 'dragstart', still );
			return () => {
				observer.disconnect();
				ref.removeEventListener( 'dragstart', still );
			};
		},
	},
} );
