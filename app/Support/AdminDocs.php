<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Finder\SplFileInfo;

/** Reads markdown under docs/ for the admin documentation hub. */
class AdminDocs
{
    /** @return Collection<int, array{slug: string, title: string, group: string, summary: string, path: string, icon: string}> */
    public static function catalog(): Collection
    {
        $root = self::root();
        if (! is_dir($root)) {
            return collect();
        }

        return collect(File::allFiles($root))
            ->filter(fn (SplFileInfo $f) => strtolower($f->getExtension()) === 'md')
            ->map(function (SplFileInfo $file) {
                $relative = str_replace('\\', '/', $file->getRelativePathname());
                $slug = Str::of($relative)->replaceLast('.md', '')->replace('/', '--')->lower()->toString();
                $raw = File::get($file->getPathname());
                $title = self::titleFromMarkdown($raw) ?: Str::headline(basename($relative, '.md'));
                $group = str_contains($relative, 'handbook/') ? 'Handbook' : 'Technical';
                $summary = self::summaryFromMarkdown($raw);

                return [
                    'slug' => $slug,
                    'title' => $title,
                    'group' => $group,
                    'summary' => $summary,
                    'path' => $file->getPathname(),
                    'icon' => self::iconFor($slug, $group),
                ];
            })
            ->sortBy([
                fn ($a, $b) => ($a['group'] === 'Handbook' ? 0 : 1) <=> ($b['group'] === 'Handbook' ? 0 : 1),
                fn ($a, $b) => strcmp($a['slug'], $b['slug']),
            ])
            ->values();
    }

    /** @return array{slug: string, title: string, group: string, summary: string, path: string, icon: string, html: string}|null */
    public static function page(?string $slug): ?array
    {
        $catalog = self::catalog();
        if ($catalog->isEmpty()) {
            return null;
        }

        $page = $slug
            ? $catalog->firstWhere('slug', $slug)
            : $catalog->first();

        if (! $page) {
            return null;
        }

        $markdown = File::get($page['path']);
        $page['html'] = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return $page;
    }

    public static function root(): string
    {
        return base_path('docs');
    }

    private static function titleFromMarkdown(string $raw): ?string
    {
        if (preg_match('/^#\s+(.+)$/m', $raw, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    private static function summaryFromMarkdown(string $raw): string
    {
        $lines = preg_split('/\R/', $raw) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || str_starts_with($line, '---') || str_starts_with($line, '```')) {
                continue;
            }
            $line = preg_replace('/[*_`\[\]()]/', '', $line) ?? $line;

            return Str::limit(trim($line), 90);
        }

        return 'Documentation';
    }

    private static function iconFor(string $slug, string $group): string
    {
        return match (true) {
            str_contains($slug, 'password') => 'key',
            str_contains($slug, 'sign-in') || str_contains($slug, 'getting-started') => 'login',
            str_contains($slug, 'product') || str_contains($slug, 'categor') => 'box',
            str_contains($slug, 'order') || str_contains($slug, 'enquir') => 'inbox',
            str_contains($slug, 'service') || str_contains($slug, 'project') => 'wrench',
            str_contains($slug, 'setting') => 'gear',
            str_contains($slug, 'architecture') => 'layers',
            str_contains($slug, 'design') => 'palette',
            str_contains($slug, 'deploy') => 'rocket',
            str_contains($slug, 'data-model') => 'db',
            $group === 'Handbook' => 'book',
            default => 'file',
        };
    }
}
