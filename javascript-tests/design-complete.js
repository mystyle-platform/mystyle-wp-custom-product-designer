/**
 * Tests the MyStyleDesignComplete class (design-complete.js).
 */
const assert = require( 'node:assert/strict' );
const { describe, it } = require( 'node:test' );
const loadScript = require( './helpers/load-script' );

const url = 'https://example.com/?design_complete=1&design_id=123';

describe( 'MyStyleDesignComplete', () => {
	describe( 'constructor', () => {
		it( 'should create the global variable', () => {
			const window = loadScript( 'design-complete.js', '', url );

			assert.equal( typeof window.MyStyleDesignComplete, 'object' );
		});
	});

	describe( 'init', () => {
		it( 'should set the value of any design_id fields', () => {
			const { document, MyStyleDesignComplete } = loadScript(
				'design-complete.js',
				'<input id="field_design_id"><input name="design_id"><input id="other">',
				url
			);

			MyStyleDesignComplete.init();

			assert.deepEqual(
				Array.from( document.querySelectorAll( 'input' ), ( input ) => input.value ),
				[ '123', '123', '' ]
			);
		});
	});
});
