/**
 * Tests the design collections field (frontend.js).
 */
const assert = require( 'node:assert/strict' );
const { describe, it } = require( 'node:test' );
const loadScript = require( './helpers/load-script' );

const body = '<input class="edit-design-collection-input">' +
	'<a href="#" class="design-collection-choices-toggle" aria-expanded="false"></a>' +
	'<div class="design-collection-choices" data-empty-text="None"></div>';

/**
 * Loads the page and records what it saves.
 *
 * @param {string[]} names The names of all the collections.
 * @returns {Object} The jQuery object, the saved requests and some helpers.
 */
async function loadPage( names ) {
	const saved = [];
	const window = loadScript([ 'bootstrap-tokenfield.min.js', 'frontend.js' ], body, undefined, {
		designId: 5,
		designCollections: 'Cats &amp; Dogs,Sports',
		mystyle_wp: { ajaxurl: '/ajax' } // eslint-disable-line camelcase
	});
	const $ = window.jQuery;

	$.fn.autocomplete = function() {
		return this;
	};
	$.get = () => $.Deferred().resolve({ success: true, data: names });
	$.post = ( url, data ) => saved.push([ data.action, data.collection ]);

	// Wait for the page's ready handlers.
	await new Promise( ( resolve ) => $( () => window.setTimeout( resolve ) ) );

	return {
		$,
		saved,
		choice: ( name ) => $( '.design-collection-choice' ).filter( ( i, el ) => el.textContent === name ),
		remove: ( name ) => $( '.token' ).filter( ( i, el ) => $( el ).data( 'attrs' ).value === name ).find( '.close' ).trigger( 'click' )
	};
}

describe( 'design collection choices', () => {
	it( 'should list the collections and disable the ones in use', async() => {
		const { $, saved } = await loadPage([ 'Cats &amp; Dogs', 'Dogs', 'Sports' ]);

		$( '.design-collection-choices-toggle' ).trigger( 'click' );

		const choices = Array.from( $( '.design-collection-choice' ), ( el ) => [ el.textContent, el.disabled ]);

		assert.deepEqual( choices, [ [ 'Cats & Dogs', true ], [ 'Dogs', false ], [ 'Sports', true ] ]);
		assert.deepEqual( saved, []);
	});

	it( 'should save a clicked collection, even if its name is part of another one', async() => {
		const { $, saved, choice } = await loadPage([ 'Dogs' ]);

		$( '.design-collection-choices-toggle' ).trigger( 'click' );
		choice( 'Dogs' ).trigger( 'click' );

		assert.deepEqual( saved, [ [ 'mystyle_design_collection_add', 'Dogs' ] ]);
		assert.equal( choice( 'Dogs' ).prop( 'disabled' ), true );
	});

	it( 'should save a collection that is removed and added again', async() => {
		const { $, saved, choice, remove } = await loadPage([ 'Sports' ]);

		$( '.design-collection-choices-toggle' ).trigger( 'click' );
		remove( 'Sports' );
		choice( 'Sports' ).trigger( 'click' );

		assert.deepEqual( saved, [
			[ 'mystyle_design_collection_remove', 'Sports' ],
			[ 'mystyle_design_collection_add', 'Sports' ]
		]);
	});

	it( 'should show a message when there are no collections', async() => {
		const { $ } = await loadPage([]);

		$( '.design-collection-choices-toggle' ).trigger( 'click' );

		assert.equal( $( '.design-collection-choices' ).text(), 'None' );
	});
});
