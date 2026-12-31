/**
 * Tests the admin.js script.
 */
const assert = require( 'node:assert/strict' );
const { describe, it } = require( 'node:test' );
const loadScript = require( './helpers/load-script' );

describe( 'admin.js', () => {
	describe( 'mystyleTogglePanelVis', () => {
		it( 'should toggle the visibility off', () => {
			const { jQuery, mystyleTogglePanelVis } = loadScript(
				'admin.js',
				'<div id="mystyle-panel-1"><div id="mystyle-toggle-handle-1"></div></div>'
			);

			// Assert that the panel is visible.
			assert.equal( jQuery( '#mystyle-panel-1' ).css( 'display' ), 'block' );

			mystyleTogglePanelVis( 1 );

			// Assert that the panel is now hidden.
			assert.equal( jQuery( '#mystyle-panel-1' ).css( 'display' ), 'none' );
		});
	});
});
