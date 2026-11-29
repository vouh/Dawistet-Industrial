<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductCategory;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ProductCsv;
use Dompdf\Dompdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/** Bulk product import: CSV template, PDF guide and the upload itself. */
class ProductImportController extends Controller
{
    public function template(): Response
    {
        return response(ProductCsv::template(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="dawistet-products-template.csv"',
        ]);
    }

    public function guide(): Response
    {
        $html = view('admin.pdf.product-import-guide', [
            'columns' => ProductCsv::columns(),
            'categories' => ProductCategory::cases(),
            'maxRows' => ProductCsv::MAX_ROWS,
            'logo' => 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/logo-mark-200.png'))),
        ])->render();

        $pdf = new Dompdf(['isRemoteEnabled' => false, 'defaultFont' => 'DejaVu Sans']);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="dawistet-product-import-guide.pdf"',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validateWithBag('import', [
            'file' => ['required', 'file', 'extensions:csv', 'mimes:csv,txt', 'max:1024'],
        ], [
            'file.required' => 'Choose a CSV file to import.',
            'file.extensions' => 'The file must be a .csv file. In Excel use File → Save As → “CSV UTF-8”.',
            'file.mimes' => 'The file must be a CSV. In Excel use File → Save As → “CSV UTF-8”.',
            'file.max' => 'The file is too large (1 MB maximum).',
        ]);

        ['rows' => $rows, 'skipped' => $skipped, 'errors' => $errors] = ProductCsv::read($request->file('file'));

        // All or nothing: a half-imported file is harder to fix than one that just needs corrections.
        if ($errors) {
            return back()->withErrors(['file' => $errors], 'import')->with('import_skipped', $skipped);
        }

        DB::transaction(function () use ($rows) {
            $sort = (int) Product::max('sort_order');
            foreach ($rows as $row) {
                Product::create([...$row, 'sort_order' => ++$sort]);
            }
        });

        $message = count($rows) === 1 ? '1 product imported' : count($rows).' products imported';
        if ($skipped) {
            $message .= ', '.count($skipped).' skipped because they already exist';
        }

        return redirect()->route('admin.products.index')->with('status', $message)->with('import_skipped', $skipped);
    }
}
