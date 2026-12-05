<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\Seo;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::published()->ordered()->get();

        return view('pages.services', [
            'services' => $services,
        ]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->isPublished(), 404);

        $others = Service::published()
            ->ordered()
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        return view('pages.service', [
            'service' => $service,
            'others' => $others,
        ]);
    }
}
