/**
 * Clicks through the menu like a visitor and compares the header in every frame.
 * Fails when one of its parts moves by more than a pixel between two pages.
 *
 *     PLAYWRIGHT=<folder of the playwright module> node tests/header-still.mjs <site address> [options]
 *
 * --header=<selector>  the header that stays, default: header .wp-block-group
 * --parts=<selectors>  what must not move, separated by |
 * --bar                sign in as WP_USER with WP_PASS, to check with the admin bar
 */
import { createRequire } from 'node:module';

const { chromium } = createRequire( import.meta.url )( process.env.PLAYWRIGHT ?? 'playwright' );
const [ site, ...rest ] = process.argv.slice( 2 );
if ( ! site ) {
	console.error( 'Site address missing.' );
	process.exit( 2 );
}
const options = Object.fromEntries( rest.map( ( option ) => option.replace( /^--/, '' ).split( /=(.*)/s ) ) );
const settings = {
	header: options.header ?? 'header .wp-block-group',
	parts: ( options.parts ?? '.wp-block-site-title|.wp-block-navigation|.wp-element-button' ).split( '|' ),
};
const LIMIT = 1;

// Runs in the page from its first moment on and keeps the place of every part per frame.
function record( { header: selector, parts } ) {
	const frames = [];
	const place = ( element ) => {
		const { x, y, width, height } = element.getBoundingClientRect();
		return [ x, y, width, height ];
	};
	const visible = ( element ) => element?.getClientRects().length > 0;
	const frame = () => {
		const header = document.querySelector( selector );
		if ( header ) {
			const found = { header: place( header ) };
			for ( const part of parts ) {
				const element = [ ...header.querySelectorAll( part ) ].find( visible );
				if ( element ) {
					found[ part ] = place( element );
				}
			}
			frames.push( found );
			window.headerFrames = frames;
		}
		window.requestAnimationFrame( frame );
	};
	frame();
}

const browser = await chromium.launch( { ignoreDefaultArgs: [ '--hide-scrollbars' ] } );
let failed = 0;
try {
	for ( const [ width, height ] of [ [ 1440, 900 ], [ 390, 844 ] ] ) {
		// On a phone the scrollbar lies over the page.
		const context = await browser.newContext( { viewport: { width, height }, isMobile: width < 600 } );
		const page = await context.newPage();
		if ( 'bar' in options ) {
			await page.goto( new URL( 'wp-login.php', site ).href );
			await page.waitForTimeout( 500 );
			await page.fill( '#user_login', process.env.WP_USER );
			await page.fill( '#user_pass', process.env.WP_PASS );
			await Promise.all( [ page.waitForURL( '**/wp-admin/**' ), page.click( '#wp-submit' ) ] );
		}
		await context.addInitScript( record, settings );
		await page.goto( site );
		await page.waitForTimeout( 1000 );

		const targets = await page.evaluate( ( { header } ) => {
			const links = [ ...document.querySelector( header ).querySelectorAll( '.wp-block-navigation-item a, .wp-block-site-title a' ) ];
			return [ ...new Set( links.map( ( link ) => link.href ) ) ]
				.filter( ( href ) => href.startsWith( window.location.origin ) && ! href.includes( '#' ) );
		}, settings );
		if ( ! targets.length ) {
			console.log( `FAIL ${ width }: no links found in the menu` );
			failed++;
		}

		// The browser compares the addresses, so it does not matter how they are written.
		const mark = ( href ) => page.evaluate( ( { header, target } ) => {
			const link = [ ...document.querySelector( header ).querySelectorAll( 'a' ) ]
				.find( ( { href: address, offsetWidth } ) => address === target && offsetWidth );
			link?.setAttribute( 'data-next', '' );
			return !! link;
		}, { header: settings.header, target: href } );
		const follow = async ( href ) => {
			if ( ! await mark( href ) ) {
				await page.locator( '.wp-block-navigation__responsive-container-open:visible' ).first().click();
				await page.waitForTimeout( 600 );
				await mark( href );
			}
			const next = page.locator( '[data-next]' );
			// A link in a closed submenu: a visitor opens the submenu first.
			if ( ! await next.isVisible() ) {
				const parent = page.locator( '.has-child:has([data-next])' ).last();
				await ( width < 600 ? parent.locator( '> button' ).click() : parent.hover() );
				await page.waitForTimeout( 500 );
			}
			await next.click();
		};
		const step = async ( name, act ) => {
			const before = ( await page.evaluate( () => window.headerFrames ) ).at( -1 );
			await act();
			await page.waitForTimeout( 1200 );
			const frames = [ before, ...await page.evaluate( () => window.headerFrames ) ];
			const last = frames.at( -1 );
			const moved = Object.keys( last ).map( ( part ) => [
				part,
				Math.max( ...frames.filter( ( frame ) => frame[ part ] ).flatMap( ( frame ) => frame[ part ].map( ( value, index ) => Math.abs( value - last[ part ][ index ] ) ) ) ),
			] ).filter( ( [ , distance ] ) => distance > LIMIT );
			failed += moved.length;
			console.log( `${ moved.length ? 'FAIL' : 'ok  ' } ${ width } ${ name } ${ moved.map( ( [ part, distance ] ) => `${ part } ${ distance.toFixed( 1 ) }px` ).join( ', ' ) }` );
		};
		// Down and a little up again, so a header that hides is back.
		const scroll = async () => {
			await page.mouse.move( width / 2, height / 2 );
			for ( const distance of [ 300, 300, -60 ] ) {
				await page.evaluate( ( by ) => window.scrollBy( { top: by, behavior: 'instant' } ), distance );
				await page.waitForTimeout( 150 );
			}
			await page.waitForTimeout( 700 );
		};

		for ( const isScrolled of [ false, true ] ) {
			for ( const href of targets ) {
				if ( isScrolled ) {
					await scroll();
				}
				await step( `${ isScrolled ? 'scrolled' : 'top' } to ${ new URL( href ).pathname }`, () => follow( href ) );
			}
		}
		await scroll();
		await follow( targets[ 0 ] );
		await page.waitForTimeout( 1200 );
		await step( 'back', () => page.goBack() );
		await step( 'forward', () => page.goForward() );
		await context.close();
	}
} finally {
	await browser.close();
}
console.log( `header: ${ failed } failed` );
process.exit( failed ? 1 : 0 );
