/**
 * Loads one of the plugin's browser scripts into a simulated page, with jQuery
 * already available (as it is in WordPress).
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const { JSDOM } = require( 'jsdom' );

const jquery = fs.readFileSync( require.resolve( 'jquery/dist/jquery.js' ), 'utf8' );

/**
 * @param {string} script Name of the file in assets/js.
 * @param {string} body   HTML for the page body.
 * @param {string} url    Address of the simulated page.
 * @returns {Window} The page's window.
 */
module.exports = function loadScript( script, body = '', url = 'https://example.com/' ) {
	const file = path.join( __dirname, '../../assets/js', script );
	const { window } = new JSDOM( '<!DOCTYPE html><body>' + body + '</body>', {
		runScripts: 'outside-only',
		url
	});

	window.eval( jquery );
	window.eval( fs.readFileSync( file, 'utf8' ) );

	return window;
};
