const defaultConfig = require( '@wordpress/scripts/config/jest-unit.config.js' );

module.exports = {
	...defaultConfig,
	setupFilesAfterEnv: [
		...( defaultConfig.setupFilesAfterEnv || [] ),
		'<rootDir>/assets/src/js/jest-setup.js',
	],
	testPathIgnorePatterns: [
		...( defaultConfig.testPathIgnorePatterns || [] ),
		'<rootDir>/assets/src/js/jest-setup.js',
	],
};
