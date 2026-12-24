import wordpress from '@wordpress/eslint-plugin';

export default [
	{ ignores: [ '**/*.min.js' ] },
	...wordpress.configs[ 'recommended-with-formatting' ],
	{
		// WordPress brings these modules, they are not in node_modules.
		rules: { 'import/no-unresolved': 'off', 'import/no-extraneous-dependencies': 'off' },
	},
	{
		files: [ 'tests/**' ],
		rules: { 'no-console': 'off' },
	},
];
