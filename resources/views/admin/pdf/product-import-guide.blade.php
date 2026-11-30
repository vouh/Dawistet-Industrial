{{-- PDF guide for bulk product import (rendered by dompdf: tables and simple CSS only). --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Product import guide</title>
    <style>
        @page { margin: 28mm 18mm 20mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; line-height: 1.5; color: #1f1a17; }
        header { position: fixed; top: -20mm; left: 0; right: 0; height: 14mm; border-bottom: 2px solid #cc4a0b; }
        header img { height: 11mm; }
        header span { position: absolute; right: 0; top: 4mm; font-size: 8pt; color: #5f5a55; }
        footer { position: fixed; bottom: -12mm; left: 0; right: 0; font-size: 8pt; color: #9a938c; text-align: center; }
        h1 { font-size: 20pt; margin: 0 0 2mm; }
        h2 { font-size: 12.5pt; margin: 8mm 0 3mm; padding-bottom: 1mm; border-bottom: 1px solid #e5ded7; }
        p { margin: 0 0 3mm; }
        .lead { color: #5f5a55; font-size: 10.5pt; }
        table { width: 100%; border-collapse: collapse; margin: 2mm 0 3mm; }
        th { background: #fdf1e8; text-align: left; font-size: 8.5pt; text-transform: uppercase; letter-spacing: .5px; padding: 2mm; border: 1px solid #e5ded7; }
        td { padding: 2mm; border: 1px solid #e5ded7; vertical-align: top; }
        code { font-family: 'DejaVu Sans Mono', monospace; font-size: 9pt; background: #f7f4f1; padding: 0 1mm; }
        .req { color: #b45309; font-weight: bold; }
        .steps td.n { width: 8mm; text-align: center; font-weight: bold; color: #fff; background: #cc4a0b; border-color: #cc4a0b; }
        .note { margin-top: 4mm; padding: 3mm 4mm; background: #fff6ec; border-left: 3px solid #fa8c1e; }
        .small { font-size: 8.5pt; }
        tr, .note { page-break-inside: avoid; }
        h2 { page-break-after: avoid; }
    </style>
</head>
<body>
    <header><img src="{{ $logo }}" alt="" /><span>{{ config('site.company') }} · Admin</span></header>
    <footer>Product import guide · Generated {{ now()->format('j M Y') }}</footer>

    <h1>Adding products in bulk</h1>
    <p class="lead">Fill in the spreadsheet template, save it as CSV and upload it on the admin Products page. This imports text only. Add images to each product afterwards.</p>

    <h2>Steps</h2>
    <table class="steps">
        <tr><td class="n">1</td><td>On <strong>Admin → Products</strong>, click <strong>Import CSV</strong>, then <strong>Download template</strong>.</td></tr>
        <tr><td class="n">2</td><td>Open the file in Excel or Google Sheets. Keep row 1 (the column names) exactly as it is.</td></tr>
        <tr><td class="n">3</td><td>Fill in <strong>one product per row</strong>, starting on row 2. Columns marked <span class="req">Required</span> must not be empty.</td></tr>
        <tr><td class="n">4</td><td>Save as CSV. Excel: <strong>File → Save As → “CSV UTF-8 (Comma delimited)”</strong>. Google Sheets: <strong>File → Download → Comma-separated values (.csv)</strong>.</td></tr>
        <tr><td class="n">5</td><td>Back in <strong>Import CSV</strong>, choose your file and click <strong>Import products</strong>.</td></tr>
        <tr><td class="n">6</td><td>Open each new product with the edit button to add its image.</td></tr>
    </table>

    <h2>Columns</h2>
    <table>
        <tr><th style="width:24mm">Column</th><th style="width:20mm">Needed?</th><th>What to enter</th><th style="width:38mm">Example</th></tr>
        @foreach ($columns as $name => [$required, $help, $example])
            <tr>
                <td><code>{{ $name }}</code></td>
                <td>{!! $required ? '<span class="req">Required</span>' : 'Optional' !!}</td>
                <td>{{ $help }}</td>
                <td>{{ $example }}</td>
            </tr>
        @endforeach
    </table>

    <h2>Categories</h2>
    <p>Type the value in the first column. The full name also works.</p>
    <table>
        <tr><th style="width:40mm">Type this</th><th>Category on the website</th></tr>
        @foreach ($categories as $category)
            <tr><td><code>{{ $category->value }}</code></td><td>{{ $category->label() }}</td></tr>
        @endforeach
    </table>

    <h2>Example</h2>
    <table class="small">
        <tr>@foreach (array_keys($columns) as $name)<th>{{ $name }}</th>@endforeach</tr>
        <tr><td>Ceramic Fibre Blanket 128kg/m³</td><td>thermal</td><td>Lightweight blanket for furnace and kiln linings.</td><td>1260°C</td><td>Furnaces · Kilns</td><td>4500</td><td>published</td><td>yes</td></tr>
        <tr><td>Acoustic Foam Panel</td><td>acoustic</td><td>Absorbs echo in studios and plant rooms.</td><td></td><td>Studios, offices</td><td></td><td>draft</td><td></td></tr>
    </table>

    <h2>Rules and checks</h2>
    <table>
        <tr><td style="width:45mm"><strong>Up to {{ $maxRows }} products</strong></td><td>per file, and the file must be under 1 MB. Split bigger lists into several files.</td></tr>
        <tr><td><strong>All or nothing</strong></td><td>If any row has a problem, nothing is imported. You get a list of each row and column to fix, then you upload the corrected file again.</td></tr>
        <tr><td><strong>Duplicates are skipped</strong></td><td>A product whose name matches one already on the site is skipped and left unchanged. The same name twice in one file is an error.</td></tr>
        <tr><td><strong>Plain text only</strong></td><td>No HTML, code or links like <code>javascript:</code>. Symbols such as °, ³, · and &lt; are fine.</td></tr>
        <tr><td><strong>Prices</strong></td><td>Whole KES amounts. “4500”, “4,500” and “KES 4,500” are all read as 4500. No decimals.</td></tr>
        <tr><td><strong>Empty rows</strong></td><td>are ignored.</td></tr>
    </table>

    <div class="note"><strong>Tip:</strong> import a few products first to check everything looks right on the website, then import the rest.</div>
</body>
</html>
