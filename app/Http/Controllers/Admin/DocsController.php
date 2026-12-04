<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminDocs;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocsController extends Controller
{
    public function __invoke(Request $request, ?string $slug = null): View
    {
        $catalog = AdminDocs::catalog();
        $page = AdminDocs::page($slug);

        abort_if($slug && ! $page, 404);
        abort_if($catalog->isEmpty(), 404, 'No documentation files found.');

        return view('admin.docs', [
            'catalog' => $catalog,
            'page' => $page,
            'shareMode' => false,
        ]);
    }
}
