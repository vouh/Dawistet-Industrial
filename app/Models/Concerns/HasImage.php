<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * An `image` column holding an external URL, a site photo shipped in public/images ("images/20.webp"),
 * or a file uploaded to the public disk.
 */
trait HasImage
{
    /** Whether the image is one we stored, rather than an external URL or a shared site photo. */
    public function hasStoredImage(): bool
    {
        return $this->image && ! Str::startsWith($this->image, ['http://', 'https://', 'images/']);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->image) {
                return null;
            }

            if (Str::startsWith($this->image, 'images/')) {
                return asset($this->publicImagePath($this->image));
            }

            if ($this->hasStoredImage()) {
                return Storage::disk('public')->url($this->image);
            }

            return $this->image;
        });
    }

    /**
     * Prefer a WebP sibling when an older JPEG/PNG path was stored (after image optimization).
     */
    private function publicImagePath(string $relative): string
    {
        $relative = ltrim(str_replace('\\', '/', $relative), '/');
        if (is_file(public_path($relative))) {
            return $relative;
        }

        $webp = (string) preg_replace('/\.(jpe?g|png)$/i', '.webp', $relative);
        if ($webp !== $relative && is_file(public_path($webp))) {
            return $webp;
        }

        return $relative;
    }
}
