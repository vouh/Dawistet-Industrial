<?php

namespace App\Support;

use App\Enums\ProductCategory;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Bulk product import from a spreadsheet saved as CSV (text only; images are added afterwards).
 * The column list here drives the downloadable template, the PDF guide and the importer.
 */
class ProductCsv
{
    public const MAX_ROWS = 500;

    /** column => [required, what to enter, example] */
    public static function columns(): array
    {
        $categories = implode(', ', array_column(ProductCategory::cases(), 'value'));

        return [
            'name' => [true, 'Product name, up to 160 characters. Must be different from products you already have.', 'Ceramic Fibre Blanket 128kg/m³'],
            'category' => [true, "One of: {$categories}.", 'thermal'],
            'description' => [true, 'What the product is and why it matters, up to 2,000 characters.', 'Lightweight blanket for furnace and kiln linings.'],
            'spec' => [false, 'Short headline spec shown as a badge, up to 60 characters.', '1260°C'],
            'uses' => [false, 'Where it is used, up to 255 characters. Separate with " · " or commas.', 'Furnaces · Kilns · Boilers'],
            'price' => [false, 'Price in KES as a whole number. Leave blank if there is no fixed price.', '4500'],
            'status' => [false, '"published" (shown on the website) or "draft" (hidden). Blank means published.', 'published'],
            'high_temp' => [false, '"yes" to show the spec badge in gold. Blank means no.', 'yes'],
        ];
    }

    /** Spreadsheet template: the header row only, with a BOM so Excel opens °, ³ and · correctly. */
    public static function template(): string
    {
        return "\u{FEFF}".implode(',', array_keys(self::columns()))."\r\n";
    }

    /**
     * Read and check a CSV. Nothing is saved here.
     *
     * @return array{rows: array<int, array<string, mixed>>, skipped: array<int, string>, errors: array<int, string>}
     */
    public static function read(UploadedFile $file): array
    {
        $lines = self::parse((string) file_get_contents($file->getRealPath()));
        $header = array_map(fn ($h) => str_replace([' ', '-'], '_', mb_strtolower(trim((string) $h))), array_shift($lines) ?? []);
        $columns = array_keys(self::columns());

        $missing = array_diff(array_keys(array_filter(self::columns(), fn ($c) => $c[0])), $header);
        $unknown = array_diff(array_filter($header), $columns);
        if ($missing || $unknown) {
            return ['rows' => [], 'skipped' => [], 'errors' => array_filter([
                $missing ? 'Missing column(s): '.implode(', ', $missing).'. Start from the downloaded template.' : null,
                $unknown ? 'Unknown column(s): '.implode(', ', $unknown).'. Only use the columns in the template.' : null,
            ])];
        }

        $existing = Product::pluck('name')->map(fn ($n) => mb_strtolower($n))->flip();
        $rows = $skipped = $errors = $seen = [];

        foreach ($lines as $i => $cells) {
            $line = $i + 2; // spreadsheet row number (row 1 is the header)
            if (! array_filter($cells, fn ($c) => trim((string) $c) !== '')) {
                continue;
            }
            if (count($rows) + count($skipped) >= self::MAX_ROWS) {
                $errors[] = 'Too many rows: import at most '.self::MAX_ROWS.' products per file.';
                break;
            }

            $raw = [];
            foreach ($header as $c => $key) {
                if ($key !== '') {
                    $raw[$key] = trim((string) ($cells[$c] ?? ''));
                }
            }
            $data = self::normalise($raw);

            $v = Validator::make($data, [
                'name' => InputRules::text('160', required: true),
                'category' => ['required', Rule::enum(ProductCategory::class)],
                'description' => InputRules::text('2000', required: true),
                'spec' => InputRules::text('60'),
                'uses' => InputRules::text('255'),
                'price' => InputRules::amount(required: false),
                'status' => ['required', Rule::in(['published', 'draft'])],
                'is_hot' => ['required', 'boolean'],
            ], [
                'category.enum' => 'Use one of: '.implode(', ', array_column(ProductCategory::cases(), 'value')).'.',
                'price.integer' => 'Enter the price as a whole number, e.g. 4500.',
                'status.in' => 'Use "published" or "draft".',
                'is_hot.boolean' => 'Use "yes" or "no".',
            ], ['is_hot' => 'high_temp']);

            if ($v->fails()) {
                foreach ($v->errors()->messages() as $field => $messages) {
                    $errors[] = "Row {$line}, ".($field === 'is_hot' ? 'high_temp' : $field).': '.$messages[0];
                }

                continue;
            }

            $key = mb_strtolower($data['name']);
            if (isset($seen[$key])) {
                $errors[] = "Row {$line}, name: “{$data['name']}” is already in row {$seen[$key]} of this file.";

                continue;
            }
            $seen[$key] = $line;

            if (isset($existing[$key])) {
                $skipped[] = "Row {$line}: “{$data['name']}” already exists";

                continue;
            }

            $rows[] = $v->validated();
        }

        if (! $rows && ! $skipped && ! $errors) {
            $errors[] = 'The file has no products in it. Fill in one product per row under the header row.';
        }

        return compact('rows', 'skipped', 'errors');
    }

    /** @return array<int, array<int, string>> */
    private static function parse(string $content): array
    {
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        if (! mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252'); // older Excel "CSV" saves
        }

        // Excel in some regions saves with semicolons; pick whichever the header row uses.
        $first = strtok($content, "\n") ?: '';
        $delimiter = collect([',', ';', "\t"])->sortByDesc(fn ($d) => substr_count($first, $d))->first();

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $content);
        rewind($stream);
        $lines = [];
        while (($cells = fgetcsv($stream, 0, $delimiter, '"', '')) !== false) {
            $lines[] = $cells;
        }
        fclose($stream);

        return $lines;
    }

    /** Accept the forgiving ways people fill spreadsheets: "KES 4,500", "Thermal Insulation", "Yes". */
    private static function normalise(array $raw): array
    {
        $blank = fn ($v) => $v === null || $v === '' ? null : $v;

        $category = mb_strtolower($raw['category'] ?? '');
        foreach (ProductCategory::cases() as $case) {
            if (in_array($category, [$case->value, mb_strtolower($case->label()), mb_strtolower($case->shortLabel())], true)) {
                $category = $case->value;
            }
        }

        $price = preg_replace('/^(kes|ksh|ksh\.)\s*/i', '', str_replace([',', ' '], '', $raw['price'] ?? ''));
        $hot = mb_strtolower($raw['high_temp'] ?? '');

        return [
            'name' => $blank($raw['name'] ?? null),
            'category' => $blank($category),
            'description' => $blank($raw['description'] ?? null),
            'spec' => $blank($raw['spec'] ?? null),
            'uses' => $blank($raw['uses'] ?? null),
            'price' => $price === '' ? null : (ctype_digit($price) ? (int) $price : $price),
            'status' => mb_strtolower($raw['status'] ?? '') ?: 'published',
            'is_hot' => match (true) {
                in_array($hot, ['', 'no', 'n', 'false', '0'], true) => false,
                in_array($hot, ['yes', 'y', 'true', '1'], true) => true,
                default => $hot,
            },
        ];
    }
}
