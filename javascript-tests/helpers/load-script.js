/**
 * Loads one of the plugin's browser scripts into a simulated page, with jQuery
 * already available (as it is in WordPress).
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const { JSDOM } = require( 'jsdom' );

const jquery = fs.readFileSync( require.resolve( 'jquery/dist/jquery.js' ), 'utf8' );

/**
 * @param {string|string[]} scripts Name(s) of the files in assets/js, in order.
 * @param {string}          body    HTML for the page body.
 * @param {string}          url     Address of the simulated page.
 * @param {Object}          vars    Global variables to set before the scripts run.
 * @returns {Window} The page's window.
 */
module.exports = function loadScript( scripts, body = '', url = 'https://example.com/', vars = {}) {
	const { window } = new JSDOM( '<!DOCTYPE html><body>' + body + '</body>', {
		runScripts: 'outside-only',
		url
	});

	window.eval( jquery );
	Object.assign( window, vars );
	[].concat( scripts ).forEach( ( script ) => {
		window.eval( fs.readFileSync( path.join( __dirname, '../../assets/js', script ), 'utf8' ) );
	});

	return window;
};
