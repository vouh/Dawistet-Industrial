<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

/** A completed job shown in the Projects page gallery. */
class Project extends Model
{
    use HasImage, Publishable;

    /** Tile sizes in the gallery's 6-column grid. The Projects page maps each to its grid classes. */
    public const SIZES = [
        'small' => 'Small (⅓ width)',
        'half' => 'Half width',
        'wide' => 'Wide (⅔ width)',
        'large' => 'Feature (⅔ width, double height)',
    ];

    /** Sizes used, in turn, for projects left on automatic. Seven tiles fill the 6-column grid with no gaps. */
    private const AUTO_PATTERN = ['large', 'small', 'small', 'half', 'half', 'small', 'wide'];

    protected $fillable = ['tag', 'title', 'text', 'image', 'alt', 'size', 'status', 'sort_order'];

    /** The chosen size, or the automatic one for the project's position in the gallery (0-based). */
    public function sizeAt(int $position): string
    {
        return $this->size ?: self::AUTO_PATTERN[$position % count(self::AUTO_PATTERN)];
    }
}
