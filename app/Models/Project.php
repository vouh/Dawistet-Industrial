<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

/** A completed job shown on the Projects page, with its own detail page. */
class Project extends Model
{
    use HasImage, HasSlug, Publishable;

    /** Card sizes on the Projects page. Wide and Feature cards span two columns with the text beside the photo. */
    public const SIZES = [
        'small' => 'Small (⅓ width)',
        'half' => 'Half width',
        'wide' => 'Wide (⅔ width)',
        'large' => 'Feature (⅔ width)',
    ];

    /** Sizes used, in turn, for projects left on automatic. */
    private const AUTO_PATTERN = ['large', 'small', 'small', 'half', 'half', 'small', 'wide'];

    protected $fillable = ['slug', 'tag', 'title', 'text', 'image', 'alt', 'size', 'status', 'sort_order'];

    /** The chosen size, or the automatic one for the project's position in the gallery (0-based). */
    public function sizeAt(int $position): string
    {
        return $this->size ?: self::AUTO_PATTERN[$position % count(self::AUTO_PATTERN)];
    }

    /** Public detail page for this project. */
    public function url(): string
    {
        return route('projects.show', $this);
    }
}
