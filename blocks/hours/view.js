/**
 * Which day is today. The page may come from a cache, so the browser looks it up in the time zone of the restaurant.
 */
import { getConfig, getContext, store } from '@wordpress/interactivity';

const DAYS = [ 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat' ];

const today = () => {
	const { timeZone } = getConfig( 'uwp-kerbit/hours' );
	// WordPress also knows zones such as +05:30, and older browsers stop at them.
	const [ , sign, hours, minutes ] = timeZone.match( /^([+-])(\d\d):(\d\d)$/ ) ?? [];
	const shift = sign ? Number( sign + ( ( hours * 60 ) + Number( minutes ) ) ) * 60000 : 0;
	return DAYS.indexOf( new Date( Date.now() + shift ).toLocaleDateString( 'en-US', { timeZone: sign ? 'UTC' : timeZone, weekday: 'short' } ) );
};

store( 'uwp-kerbit/hours', {
	callbacks: {
		mark() {
			const context = getContext();
			context.current = context.days.includes( today() ) ? 'date' : null;
		},
		tell() {
			const context = getContext();
			context.text = context.texts[ today() ];
		},
	},
} );
