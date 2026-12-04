<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\HowTo;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DocsController extends Controller
{
    public function show(): View
    {
        return view('admin.docs', [
            'dataUrl' => route('admin.docs.data'),
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json(HowTo::data());
    }
}
