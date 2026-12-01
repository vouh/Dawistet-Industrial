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
        return Attribute::get(fn () => match (true) {
            ! $this->image => null,
            Str::startsWith($this->image, 'images/') => asset($this->image),
            $this->hasStoredImage() => Storage::disk('public')->url($this->image),
            default => $this->image,
        });
    }
}
