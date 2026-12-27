/* Gives Rank Math the text of the published page, without the shared parts (form, banner, other services). */
( function () {
	'use strict';
	let page = '';
	wp.hooks.addFilter( 'rank_math_content', 'devsign-core', ( content ) => content + page );
	fetch( window.devsignSeo.url, { credentials: 'omit' } )
		.then( ( response ) => ( response.ok ? response.text() : '' ) )
		.then( ( html ) => {
			const main = new DOMParser().parseFromString( html, 'text/html' ).querySelector( 'main' );
			if ( ! main ) { return; }
			main.querySelectorAll( 'script, style, svg, form, h1, .contact-panel, .cta, .more-services, .screen-reader-text, [hidden], [aria-hidden="true"]:not(img)' ).forEach( ( node ) => node.remove() );
			page = main.innerHTML.replace( /\s+/g, ' ' );
			if ( window.rankMathEditor ) { window.rankMathEditor.refresh( 'content' ); }
		} )
		.catch( () => {} );
}() );
