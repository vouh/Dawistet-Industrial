<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Resize and store uploads as WebP when GD supports it (typical on Hostinger).
 * Falls back to a normal store() when JPEG/WebP GD is missing.
 */
class ImageOptimizer
{
    public const MAX_EDGE = 1920;

    public const WEBP_QUALITY = 78;

    public static function gdReady(): bool
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return false;
        }

        $info = gd_info();

        return ! empty($info['JPEG Support']) && ! empty($info['WebP Support']);
    }

    /**
     * Store an uploaded image under the public disk, optimized when possible.
     *
     * @return string Relative path on the public disk (e.g. products/abc.webp)
     */
    public static function storeUpload(UploadedFile $file, string $folder): string
    {
        $folder = trim($folder, '/');

        if (! self::gdReady()) {
            return $file->store($folder, 'public');
        }

        $source = self::createGdImage($file->getRealPath(), $file->getMimeType());
        if ($source === null) {
            return $file->store($folder, 'public');
        }

        $resized = self::fitInside($source, self::MAX_EDGE);
        if ($resized !== $source) {
            imagedestroy($source);
            $source = $resized;
        }

        $name = Str::lower(Str::random(40)).'.webp';
        $relative = $folder.'/'.$name;
        $absolute = Storage::disk('public')->path($relative);

        Storage::disk('public')->makeDirectory($folder);

        if (! imagewebp($source, $absolute, self::WEBP_QUALITY)) {
            imagedestroy($source);
            throw new RuntimeException('Could not write optimized WebP image.');
        }

        imagedestroy($source);

        return $relative;
    }

    /** @return \GdImage|resource|null */
    private static function createGdImage(string $path, ?string $mime)
    {
        $mime = strtolower((string) $mime);

        return match (true) {
            str_contains($mime, 'jpeg'), str_contains($mime, 'jpg') => @imagecreatefromjpeg($path) ?: null,
            str_contains($mime, 'png') => @imagecreatefrompng($path) ?: null,
            str_contains($mime, 'webp') => function_exists('imagecreatefromwebp') ? (@imagecreatefromwebp($path) ?: null) : null,
            str_contains($mime, 'gif') => @imagecreatefromgif($path) ?: null,
            default => null,
        };
    }

    /** @param \GdImage|resource $image @return \GdImage|resource */
    private static function fitInside($image, int $maxEdge)
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $long = max($width, $height);

        if ($long <= $maxEdge) {
            return $image;
        }

        $scale = $maxEdge / $long;
        $newW = max(1, (int) round($width * $scale));
        $newH = max(1, (int) round($height * $scale));
        $canvas = imagecreatetruecolor($newW, $newH);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $newW, $newH, $transparent);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newW, $newH, $width, $height);

        return $canvas;
    }
}
