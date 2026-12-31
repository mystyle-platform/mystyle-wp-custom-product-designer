/**
 * ESLint configuration.
 *
 * Keeps the rules of the retired eslint-config-wordpress package. The
 * formatting rules now live in the @stylistic plugin.
 */
const { defineConfig, globalIgnores } = require( 'eslint/config' );
const stylistic = require( '@stylistic/eslint-plugin' );
const globals = require( 'globals' );

module.exports = defineConfig([
	globalIgnores([ '**/*.min.js', 'coverage/', 'vendor/', 'tests/' ]),
	{
		plugins: { '@stylistic': stylistic },
		rules: {
			'no-cond-assign': [ 'error', 'except-parens' ],
			'no-irregular-whitespace': 'error',
			'curly': [ 'error', 'all' ],
			'dot-notation': [ 'error', {
				allowKeywords: true,
				allowPattern: '^[a-z]+(_[a-z]+)+$'
			} ],
			'no-multi-str': 'error',
			'no-with': 'error',
			'vars-on-top': 'error',
			'yoda': [ 'error', 'always' ],
			'camelcase': [ 'error', { properties: 'always' } ],
			'@stylistic/wrap-iife': 'error',
			'@stylistic/array-bracket-spacing': [ 'error', 'always' ],
			'@stylistic/brace-style': 'error',
			'@stylistic/comma-dangle': [ 'error', 'never' ],
			'@stylistic/comma-spacing': 'error',
			'@stylistic/comma-style': [ 'error', 'last' ],
			'@stylistic/eol-last': 'error',
			'@stylistic/key-spacing': [ 'error', { beforeColon: false, afterColon: true } ],
			'@stylistic/keyword-spacing': 'error',
			'@stylistic/linebreak-style': [ 'error', 'unix' ],
			'@stylistic/lines-around-comment': [ 'error', { beforeLineComment: true } ],
			'@stylistic/no-mixed-spaces-and-tabs': 'error',
			'@stylistic/no-multiple-empty-lines': 'error',
			'@stylistic/no-trailing-spaces': 'error',
			'@stylistic/one-var-declaration-per-line': [ 'error', 'initializations' ],
			'@stylistic/operator-linebreak': [ 'error', 'after' ],
			'@stylistic/quotes': [ 'error', 'single' ],
			'@stylistic/semi': [ 'error', 'always' ],
			'@stylistic/space-before-blocks': [ 'error', 'always' ],
			'@stylistic/space-before-function-paren': [ 'error', 'never' ],
			'@stylistic/space-in-parens': [ 'error', 'always', { exceptions: [ '{}', '[]' ] } ],
			'@stylistic/space-infix-ops': 'error',
			'@stylistic/space-unary-ops': [ 'error', { overrides: { '!': true } } ]
		}
	},
	{
		files: [ 'assets/js/**/*.js' ],
		languageOptions: {
			sourceType: 'script',
			globals: {
				...globals.browser,
				_: 'readonly',
				Backbone: 'readonly',
				jQuery: 'readonly',
				wp: 'readonly'
			}
		}
	},
	{
		files: [ '*.js', 'javascript-tests/**/*.js' ],
		languageOptions: {
			sourceType: 'commonjs',
			globals: globals.node
		}
	}
]);
