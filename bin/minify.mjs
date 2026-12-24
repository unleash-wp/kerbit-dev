// Writes a small file beside every stylesheet and script, and the version of each from its content.
import { createHash } from 'node:crypto';
import { globSync, readFileSync, writeFileSync } from 'node:fs';
import { transformSync } from 'esbuild';
import { compileString } from 'sass';

const files = globSync( '{assets,blocks}/**/*.{css,js}' ).filter( ( file ) => ! file.includes( '.min.' ) ).sort();
const versions = files.map( ( file ) => {
	const source = readFileSync( file, 'utf8' );
	const small = file.endsWith( '.css' ) ? compileString( source, { syntax: 'css', style: 'compressed' } ).css : transformSync( source, { minify: true } ).code;
	writeFileSync( file.replace( /\.(css|js)$/, '.min.$1' ), small.trimEnd() + '\n' );
	return `\t'${ file }' => '${ createHash( 'sha256' ).update( source ).digest( 'hex' ).slice( 0, 12 ) }',\n`;
} );

writeFileSync( 'assets/versions.php', `<?php\n/** Written by \`npm run build\`. */\nreturn array(\n${ versions.join( '' ) });\n` );
