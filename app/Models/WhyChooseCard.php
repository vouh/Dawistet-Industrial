<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A "Why Choose Us" card shown on the home page, managed from Settings. */
class WhyChooseCard extends Model
{
    use HasImage;

    public const DEFAULT_ICON = 'M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z';

    protected $fillable = ['title', 'description', 'image', 'icon', 'sort_order'];

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }
}
