<?php

namespace App\Support;

/**
 * Back-compat alias: how-to content now lives under documentation/.
 * Share links and older routes still call HowTo::data().
 */
class HowTo
{
    /** @return array{title: string, subtitle?: string, topics: list<array<string, mixed>>} */
    public static function data(): array
    {
        return Documentation::data();
    }

    public static function path(): string
    {
        return Documentation::catalogPath();
    }
}
