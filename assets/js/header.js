// Smaller movements of the page are no change of direction.
const THRESHOLD = 8;
const isStill = window.matchMedia( '(prefers-reduced-motion: reduce)' );

const header = document.querySelector( '.uwp-kerbit-header--sticky' );

if ( header ) {
	const { classList, previousElementSibling: notice } = header;
	let turn = 0;
	let isWaiting = false;

	// A trackpad pulls the page beyond both ends and lets it swing back. That is no scrolling.
	const position = () => {
		const end = document.documentElement.scrollHeight - window.innerHeight;
		return Math.max( 0, Math.min( window.scrollY, end ) );
	};

	const isAtTop = () => position() <= ( notice?.offsetHeight ?? 0 );

	const update = () => {
		isWaiting = false;
		const now = position();

		if ( isAtTop() ) {
			classList.remove( 'is-away', 'is-solid' );
			turn = now;
			return;
		}

		// Whoever wants no motion keeps the header in place.
		if ( isStill.matches ) {
			classList.add( 'is-solid' );
			return;
		}

		const isAway = classList.contains( 'is-away' );

		// The farthest point since the last change of direction.
		turn = isAway ? Math.max( turn, now ) : Math.min( turn, now );
		if ( Math.abs( now - turn ) <= THRESHOLD ) {
			return;
		}
		turn = now;
		classList.toggle( 'is-away', ! isAway );
		if ( isAway ) {
			classList.add( 'is-solid' );
		}
	};

	window.addEventListener(
		'scroll',
		() => {
			if ( ! isWaiting ) {
				isWaiting = true;
				window.requestAnimationFrame( update );
			}
		},
		{ passive: true },
	);

	// The ground changes out of sight, so the header returns finished.
	header.addEventListener( 'transitionend', ( { propertyName } ) => {
		const { top, height } = header.getBoundingClientRect();
		const isOut = top <= parseFloat( window.getComputedStyle( header ).top ) - height;
		if ( propertyName === 'transform' && isOut ) {
			classList.add( 'is-solid' );
		}
	} );

	turn = position();
	classList.toggle( 'is-solid', ! isAtTop() );

	// After going back the page starts further down. The ground is then there without a fade.
	// Only transitions, the glow of the opening status has no end.
	header
		.getAnimations( { subtree: true } )
		.filter( ( animation ) => animation instanceof window.CSSTransition )
		.forEach( ( transition ) => transition.finish() );
}
