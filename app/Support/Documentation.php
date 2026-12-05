<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/** Loads topics from the project-root documentation/ folder (catalog + markdown). */
class Documentation
{
    public static function root(): string
    {
        return base_path('documentation');
    }

    public static function catalogPath(): string
    {
        return self::root().DIRECTORY_SEPARATOR.'catalog.json';
    }

    /** @return array{title: string, subtitle?: string, groups: list<array<string, mixed>>} */
    public static function catalog(): array
    {
        $path = self::catalogPath();
        if (! is_file($path)) {
            throw new RuntimeException('Documentation catalog missing: documentation/catalog.json');
        }

        $data = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        if (! is_array($data) || ! isset($data['groups']) || ! is_array($data['groups'])) {
            throw new RuntimeException('Documentation catalog must include a groups array.');
        }

        return $data;
    }

    /** Flat list of topics with group label attached. */
    public static function topics(): array
    {
        $topics = [];
        foreach (self::catalog()['groups'] as $group) {
            $label = (string) ($group['label'] ?? 'Docs');
            foreach ($group['topics'] ?? [] as $topic) {
                if (! is_array($topic) || empty($topic['id'])) {
                    continue;
                }
                $topics[] = [
                    ...$topic,
                    'group' => $label,
                    'group_id' => (string) ($group['id'] ?? Str::slug($label)),
                ];
            }
        }

        return $topics;
    }

    public static function find(string $id): ?array
    {
        foreach (self::topics() as $topic) {
            if ($topic['id'] === $id) {
                return $topic;
            }
        }

        return null;
    }

    public static function firstTopicId(): ?string
    {
        return self::topics()[0]['id'] ?? null;
    }

    /** Render markdown body for a topic. */
    public static function html(array $topic): string
    {
        $relative = (string) ($topic['file'] ?? '');
        if ($relative === '' || str_contains($relative, '..')) {
            throw new RuntimeException('Invalid documentation file path.');
        }

        $path = self::root().DIRECTORY_SEPARATOR.str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative);
        if (! is_file($path)) {
            throw new RuntimeException("Documentation file missing: {$relative}");
        }

        $markdown = File::get($path);

        // Drop a leading H1 that duplicates the page title in the UI.
        $markdown = preg_replace('/\A#\s+[^\n]+\n+/', '', $markdown, 1) ?? $markdown;

        return Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * JSON shape compatible with the older howtoViewer (share / API).
     *
     * @return array{title: string, subtitle?: string, topics: list<array<string, mixed>>}
     */
    public static function data(): array
    {
        $catalog = self::catalog();
        $topics = [];

        foreach (self::topics() as $topic) {
            $topics[] = [
                'id' => $topic['id'],
                'title' => $topic['title'],
                'group' => $topic['group'],
                'summary' => $topic['summary'] ?? '',
                'html' => self::html($topic),
            ];
        }

        return [
            'title' => $catalog['title'] ?? 'Dawistet Docs',
            'subtitle' => $catalog['subtitle'] ?? '',
            'topics' => $topics,
        ];
    }
}
