import path from 'path'
import fs from 'fs'
import { glob } from 'glob'
import { src, dest, watch, series } from 'gulp'
import * as dartSass from 'sass'
import gulpSass from 'gulp-sass'
import terser from 'gulp-terser'
import sharp from 'sharp'

const sass = gulpSass(dartSass)

const paths = {
    scss: 'src/scss/**/*.scss',
    js: 'src/js/**/*.js'
}

const imageGlob = './src/img/**/*.{png,jpg,jpeg,webp,avif,svg,PNG,JPEG,JPG}'
const videoGlob = './src/img/**/*.{mp4,webm}'

export function css( done ) {
    src(paths.scss, {sourcemaps: true})
        .pipe( sass({
            outputStyle: 'compressed'
        }).on('error', sass.logError) )
        .pipe( dest('./public/build/css', {sourcemaps: '.'}) );
    done()
}

export function js( done ) {
    src(paths.js)
      .pipe(terser())
      .pipe(dest('./public/build/js'))
    done()
}

export function videos(done) {
    src(videoGlob)
        .pipe(dest('./public/build/img'));
    done();
}

export async function imagenes() {
    const srcDir = './src/img';
    const buildDir = './public/build/img';
    const images = await glob(imageGlob)

    await Promise.all(images.map(file => {
        const relativePath = path.relative(srcDir, path.dirname(file));
        const outputSubDir = path.join(buildDir, relativePath);
        return procesarImagenes(file, outputSubDir);
    }));
}

async function procesarImagenes(file, outputSubDir) {
    if (!fs.existsSync(outputSubDir)) {
        fs.mkdirSync(outputSubDir, { recursive: true })
    }
    const baseName = path.basename(file, path.extname(file))
    const extName = path.extname(file).toLowerCase()

    if (extName === '.svg') {
        const outputFile = path.join(outputSubDir, `${baseName}${extName}`);
        fs.copyFileSync(file, outputFile);
        return;
    }

    const outputFile = path.join(outputSubDir, `${baseName}${extName}`);
    const outputFileWebp = path.join(outputSubDir, `${baseName}.webp`);
    const outputFileAvif = path.join(outputSubDir, `${baseName}.avif`);
    const options = { quality: 80 };
    const image = sharp(file);

    if (extName === '.png') {
        await image.clone().png(options).toFile(outputFile);
    } else if (extName === '.jpg' || extName === '.jpeg') {
        await image.clone().jpeg(options).toFile(outputFile);
    } else if (extName === '.webp') {
        await image.clone().webp(options).toFile(outputFile);
    } else if (extName === '.avif') {
        fs.copyFileSync(file, outputFile);
    }

    if (extName !== '.webp') {
        await sharp(file).webp(options).toFile(outputFileWebp);
    }
    if (extName !== '.avif') {
        await sharp(file).avif().toFile(outputFileAvif);
    }
}

export function dev() {
    watch( paths.scss, css );
    watch( paths.js, js );
    watch(imageGlob, imagenes);
    watch(videoGlob, videos);
}

export default series( js, css, imagenes, videos, dev )
