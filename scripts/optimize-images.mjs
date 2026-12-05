/**
 * Optimize site photos under public/images for fast browser loading.
 * - Max long edge 1920px (heroes stay sharp on retina)
 * - WebP quality ~78
 * - Rewrites .jpg/.jpeg/.png siblings to .webp when smaller
 *
 * Usage: node scripts/optimize-images.mjs
 */
import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import sharp from 'sharp';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const imagesDir = path.join(root, 'public', 'images');
const MAX = 1920;
const QUALITY = 78;

const INPUT_EXT = new Set(['.jpg', '.jpeg', '.png', '.webp']);

async function listFiles(dir) {
    const entries = await fs.readdir(dir, { withFileTypes: true });
    const files = [];
    for (const entry of entries) {
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) {
            files.push(...(await listFiles(full)));
        } else if (INPUT_EXT.has(path.extname(entry.name).toLowerCase())) {
            files.push(full);
        }
    }
    return files;
}

async function optimizeFile(file) {
    const ext = path.extname(file).toLowerCase();
    const base = file.slice(0, -ext.length);
    const outWebp = `${base}.webp`;
    const stat = await fs.stat(file);

    // Skip tiny assets (icons) and already-small webps under ~40KB.
    if (stat.size < 40_000 && ext === '.webp') {
        return { file, skipped: true, reason: 'already small webp' };
    }
    if (/favicon|apple-touch|logo-email/i.test(path.basename(file))) {
        return { file, skipped: true, reason: 'brand icon' };
    }

    const image = sharp(file, { failOn: 'none' }).rotate();
    const meta = await image.metadata();
    const width = meta.width || MAX;
    const height = meta.height || MAX;
    const long = Math.max(width, height);
    const pipeline = image.resize({
        width: long === width ? Math.min(width, MAX) : undefined,
        height: long === height ? Math.min(height, MAX) : undefined,
        fit: 'inside',
        withoutEnlargement: true,
    });

    const webpBuffer = await pipeline.webp({ quality: QUALITY, effort: 4 }).toBuffer();

    // Keep original when WebP is not meaningfully smaller (animated GIF etc.).
    if (webpBuffer.length >= stat.size * 0.95 && ext === '.webp') {
        return { file, skipped: true, reason: 'webp not smaller' };
    }

    await fs.writeFile(outWebp, webpBuffer);

    const result = {
        file,
        out: outWebp,
        before: stat.size,
        after: webpBuffer.length,
        saved: stat.size - webpBuffer.length,
    };

    // Drop bulky JPEG/PNG originals once a WebP sibling exists (keep if same path).
    if (ext !== '.webp' && outWebp !== file) {
        await fs.unlink(file);
        result.removedOriginal = true;
    }

    return result;
}

const files = await listFiles(imagesDir);
let saved = 0;
let converted = 0;

for (const file of files) {
    try {
        const result = await optimizeFile(file);
        if (result.skipped) {
            continue;
        }
        converted += 1;
        saved += result.saved;
        const pct = result.before ? Math.round((result.saved / result.before) * 100) : 0;
        console.log(
            `${path.relative(root, result.file)} → ${path.basename(result.out)} ` +
            `${(result.before / 1024).toFixed(0)}KB → ${(result.after / 1024).toFixed(0)}KB (${pct}% smaller)` +
            (result.removedOriginal ? ' [removed original]' : ''),
        );
    } catch (err) {
        console.error(`FAIL ${path.relative(root, file)}: ${err.message}`);
    }
}

console.log(`\nDone. Converted ${converted} files, saved ~${(saved / 1024 / 1024).toFixed(2)} MB.`);
