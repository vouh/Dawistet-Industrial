<?php

namespace App\Casts;

use App\Models\Category;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/** Reads a stored category slug as its Category; accepts a slug or a Category when saving. */
class AsCategory implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Category
    {
        return Category::forSlug($value);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return $value instanceof Category ? $value->slug : $value;
    }
}
