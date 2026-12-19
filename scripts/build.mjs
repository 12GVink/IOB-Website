import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import * as sass from 'sass';
import * as esbuild from 'esbuild';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const rootDir = path.resolve(__dirname, '..');

const isWatch = process.argv.includes('--watch');

const paths = {
	scssEntry: path.join(rootDir, 'src', 'scss', 'base.scss'),
	scssDir: path.join(rootDir, 'src', 'scss'),
	cssOut: path.join(rootDir, 'static', 'css', 'main.css'),
	jsEntry: path.join(rootDir, 'src', 'js', 'main.js'),
	jsOut: path.join(rootDir, 'static', 'js', 'main.js'),
	imgSrc: path.join(rootDir, 'src', 'images'),
	imgOut: path.join(rootDir, 'static', 'img'),
	fontsSrc: path.join(rootDir, 'src', 'fonts'),
	fontsOut: path.join(rootDir, 'static', 'fonts'),
};

function ensureDir(dirPath) {
	fs.mkdirSync(dirPath, { recursive: true });
}

function buildCss() {
	ensureDir(path.dirname(paths.cssOut));

	const result = sass.compile(paths.scssEntry, {
		style: isWatch ? 'expanded' : 'compressed',
		sourceMap: isWatch,
		sourceMapIncludeSources: isWatch,
	});

	let css = result.css;
	if (isWatch && result.sourceMap) {
		const mapPath = `${paths.cssOut}.map`;
		fs.writeFileSync(mapPath, JSON.stringify(result.sourceMap), 'utf8');
		css += `\n/*# sourceMappingURL=${path.basename(mapPath)} */\n`;
	} else {
		const mapPath = `${paths.cssOut}.map`;
		if (fs.existsSync(mapPath)) {
			fs.rmSync(mapPath);
		}
	}

	fs.writeFileSync(paths.cssOut, css, 'utf8');
	console.log(`[css] built ${path.relative(rootDir, paths.cssOut)}`);
}

function copyAssets() {
	if (fs.existsSync(paths.imgSrc)) {
		ensureDir(paths.imgOut);
		fs.cpSync(paths.imgSrc, paths.imgOut, { recursive: true, force: true });
		console.log(`[img] copied ${path.relative(rootDir, paths.imgOut)}`);
	}

	if (fs.existsSync(paths.fontsSrc)) {
		ensureDir(paths.fontsOut);
		fs.cpSync(paths.fontsSrc, paths.fontsOut, { recursive: true, force: true });
		console.log(`[fonts] copied ${path.relative(rootDir, paths.fontsOut)}`);
	}
}

function getEsbuildOptions() {
	return {
		entryPoints: [paths.jsEntry],
		outfile: paths.jsOut,
		bundle: true,
		format: 'iife',
		target: ['es2018'],
		minify: !isWatch,
		sourcemap: isWatch,
		logLevel: 'info',
	};
}

async function runBuild() {
	ensureDir(path.dirname(paths.jsOut));
	buildCss();
	await esbuild.build(getEsbuildOptions());
	copyAssets();
}

function watchDir(dirPath, onChange) {
	if (!fs.existsSync(dirPath)) {
		return;
	}
	let timer = null;
	fs.watch(dirPath, { recursive: true }, () => {
		clearTimeout(timer);
		timer = setTimeout(() => {
			try {
				onChange();
			} catch (err) {
				console.error(err);
			}
		}, 100);
	});
}

async function runWatch() {
	ensureDir(path.dirname(paths.jsOut));
	buildCss();
	copyAssets();

	const ctx = await esbuild.context(getEsbuildOptions());
	await ctx.watch();

	watchDir(paths.scssDir, buildCss);
	watchDir(paths.imgSrc, copyAssets);
	watchDir(paths.fontsSrc, copyAssets);

	console.log('[watch] watching src/scss, src/js, and src/images...');
}

if (isWatch) {
	runWatch().catch((err) => {
		console.error(err);
		process.exit(1);
	});
} else {
	runBuild().catch((err) => {
		console.error(err);
		process.exit(1);
	});
}
