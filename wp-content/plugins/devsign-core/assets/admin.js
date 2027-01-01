/* global jQuery, devsignAdmin, wp */
( function ( $ ) {
	'use strict';
	const S = devsignAdmin.strings;

	/* Image and video picker */
	$( document ).on( 'click', '[data-ds-pick]', function () {
		const box = $( this ).closest( '[data-ds-image]' );
		const video = 'video' === box.attr( 'data-ds-image' );
		const frame = wp.media( { title: video ? S.video : S.choose, button: { text: video ? S.video : S.use }, library: { type: video ? 'video' : 'image' }, multiple: false } );
		frame.on( 'select', function () {
			const file = frame.state().get( 'selection' ).first().toJSON();
			const src = file.sizes && file.sizes.medium ? file.sizes.medium.url : file.url;
			box.find( 'input' ).val( file.id );
			box.find( '.ds-image__preview' ).empty().append( video ? $( '<code>' ).text( file.filename ) : $( '<img>', { src: src, alt: '' } ) );
			box.find( '[data-ds-clear]' ).prop( 'hidden', false );
		} );
		frame.open();
	} );
	$( document ).on( 'click', '[data-ds-clear]', function () {
		const box = $( this ).closest( '[data-ds-image]' );
		box.find( 'input' ).val( '' );
		box.find( '.ds-image__preview' ).empty();
		$( this ).prop( 'hidden', true );
	} );

	/* Gallery: several photos, saved as a list of ids in the shown order */
	function savePhotos( box ) {
		box.children( 'input' ).val( box.find( 'li' ).map( function () { return this.dataset.id; } ).get().join( ',' ) );
	}
	$( document ).on( 'click', '[data-ds-photos]', function () {
		const box = $( this ).closest( '[data-ds-gallery]' );
		const frame = wp.media( { title: S.photos, button: { text: S.photos }, library: { type: 'image' }, multiple: 'add' } );
		frame.on( 'select', function () {
			frame.state().get( 'selection' ).each( function ( model ) {
				const file = model.toJSON();
				if ( box.find( 'li[data-id="' + file.id + '"]' ).length ) { return; }
				const src = file.sizes && file.sizes.thumbnail ? file.sizes.thumbnail.url : file.url;
				$( '<li>' ).attr( 'data-id', file.id ).append( $( '<img>', { src: src, alt: '' } ), $( '<button type="button">&times;</button>' ).attr( 'aria-label', S.delete ) ).appendTo( box.find( 'ul' ) );
			} );
			savePhotos( box );
		} );
		frame.open();
	} );
	$( document ).on( 'click', '[data-ds-gallery] li button', function () {
		const box = $( this ).closest( '[data-ds-gallery]' );
		$( this ).closest( 'li' ).remove();
		savePhotos( box );
	} );

	/* Icon picker */
	function openIcons( box ) {
		const input = box.find( 'input' );
		const opener = box.find( '[data-ds-icon-open]' );
		const modal = $( '<div class="ds-modal" role="dialog" aria-modal="true"><div class="ds-modal__box"><div class="ds-modal__head"><input type="search"><button type="button" class="button" data-none></button><button type="button" class="button" data-close></button></div><div class="ds-modal__body"></div></div></div>' );
		const search = modal.find( 'input' ).attr( { placeholder: S.search, 'aria-label': S.search } );
		modal.find( '[data-none]' ).text( S.none );
		modal.find( '[data-close]' ).text( S.close );
		const close = function () { modal.remove(); opener.trigger( 'focus' ); };
		const pick = function ( name ) {
			const icon = devsignAdmin.icons[ name ];
			input.val( name );
			box.find( '.ds-iconpick__preview' ).html( icon ? icon.svg : '' );
			box.find( '.ds-iconpick__name' ).text( icon ? icon.label : S.none );
			close();
		};
		const draw = function () {
			const q = search.val().toLowerCase();
			const groups = {};
			Object.keys( devsignAdmin.icons ).forEach( function ( name ) {
				const icon = devsignAdmin.icons[ name ];
				if ( ( name + ' ' + icon.label ).toLowerCase().includes( q ) ) {
					( groups[ icon.group ] = groups[ icon.group ] || [] ).push( name );
				}
			} );
			const body = modal.find( '.ds-modal__body' ).empty();
			Object.keys( groups ).forEach( function ( group ) {
				const grid = $( '<div class="ds-modal__grid">' );
				groups[ group ].forEach( function ( name ) {
					$( '<button type="button">' ).toggleClass( 'is-active', name === input.val() ).html( devsignAdmin.icons[ name ].svg ).append( $( '<span>' ).text( devsignAdmin.icons[ name ].label ) ).on( 'click', function () { pick( name ); } ).appendTo( grid );
				} );
				body.append( $( '<h3>' ).text( group ), grid );
			} );
		};
		search.on( 'input', draw );
		modal.on( 'click', '[data-close]', close ).on( 'click', '[data-none]', function () { pick( '' ); } );
		modal.on( 'mousedown', function ( e ) { if ( e.target === modal[ 0 ] ) { close(); } } );
		modal.on( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) { e.stopPropagation(); close(); }
			if ( 'Enter' === e.key && e.target === search[ 0 ] ) { e.preventDefault(); }
		} );
		draw();
		$( 'body' ).append( modal );
		search.trigger( 'focus' );
	}
	$( document ).on( 'click', '[data-ds-icon-open]', function () { openIcons( $( this ).closest( '[data-ds-icon]' ) ); } );

	/* Repeater: PHP keeps submission order, so row indexes only need to be unique. */
	let next = Date.now();
	$( document ).on( 'click', '[data-ds-add]', function () {
		const rep = $( this ).closest( '[data-ds-repeater]' );
		const html = rep.children( 'template' ).html().replace( /__i__/g, String( next++ ) );
		$( html ).appendTo( rep.children( '[data-ds-rows]' ) ).find( 'input:not([type=hidden]),textarea,select,button' ).first().trigger( 'focus' );
	} );
	$( document ).on( 'click', '[data-ds-remove]', function () {
		if ( window.confirm( S.remove ) ) { $( this ).closest( '[data-ds-row]' ).remove(); }
	} );
	$( document ).on( 'click', '[data-ds-up],[data-ds-down]', function () {
		const row = $( this ).closest( '[data-ds-row]' );
		if ( this.hasAttribute( 'data-ds-up' ) ) { row.prev().before( row ); } else { row.next().after( row ); }
		this.focus();
	} );

	/* Application: suggest the text that belongs to the chosen status, unless it was edited. */
	$( function () {
		const box = $( '[data-ds-app-message]' );
		if ( ! box.length ) { return; }
		const texts = box.data( 'ds-app-message' );
		const area = box.find( 'textarea' );
		const tick = $( '[data-ds-app-email]' );
		let suggested = area.val();
		const show = function () { box.toggle( tick.prop( 'checked' ) ); };
		tick.on( 'change', show );
		show();
		$( '#ds-app-status-select' ).on( 'change', function () {
			if ( area.val() === suggested ) { suggested = texts[ this.value ] || ''; area.val( suggested ); }
		} );
	} );

	$( function () {
		$( '[data-ds-rows]' ).sortable( { handle: '.ds-row__handle', axis: 'y', placeholder: 'ds-sort-placeholder' } );
		$( '.ds-gallery__list' ).sortable( { items: 'li', tolerance: 'pointer', update: function () { savePhotos( $( this ).closest( '[data-ds-gallery]' ) ); } } );

		/* Drag-and-drop order in post lists (only in the default order). */
		const list = $( '#the-list' );
		const params = new URLSearchParams( window.location.search );
		if ( ! list.find( '.ds-drag' ).length ) { return; }
		if ( params.has( 'orderby' ) || params.has( 's' ) ) { list.find( '.ds-drag' ).hide(); return; }
		const perPage = parseInt( $( '.screen-per-page' ).val(), 10 ) || 20;
		const start = ( ( parseInt( params.get( 'paged' ), 10 ) || 1 ) - 1 ) * perPage;
		list.sortable( {
			handle: '.ds-drag', axis: 'y', items: '> tr', placeholder: 'ds-sort-placeholder',
			helper: function ( e, tr ) { tr.children().each( function () { $( this ).width( $( this ).width() ); } ); return tr; },
			update: function () {
				const ids = list.children( 'tr' ).map( function () { return this.id.replace( 'post-', '' ); } ).get();
				$.post( devsignAdmin.ajax, { action: 'devsign_order', nonce: devsignAdmin.nonce, ids: ids, start: start } ).fail( function () { window.alert( S.failed ); } );
			},
		} );
	} );
}( jQuery ) );
