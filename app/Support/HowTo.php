<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use RuntimeException;

/** Loads the client how-to handbook from resources/howto.json. */
class HowTo
{
    public static function path(): string
    {
        return resource_path('howto.json');
    }

    /** @return array{title: string, subtitle?: string, topics: list<array<string, mixed>>} */
    public static function data(): array
    {
        $path = self::path();
        if (! is_file($path)) {
            throw new RuntimeException('How-to JSON missing: resources/howto.json');
        }

        $data = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        if (! is_array($data) || ! isset($data['topics']) || ! is_array($data['topics'])) {
            throw new RuntimeException('How-to JSON must include a topics array.');
        }

        return $data;
    }
}
