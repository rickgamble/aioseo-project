module.exports = {
	root: true,
	env: {
		browser: true,
		es2022: true,
		node: true,
	},
	parserOptions: {
		ecmaVersion: 2022,
		sourceType: 'module',
	},
	extends: [
		'eslint:recommended',
		'plugin:vue/vue3-recommended',
	],
	globals: {
		// Provided by wp_localize_script at runtime.
		aioseoProject: 'readonly',
	},
	rules: {},
}
