<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnquiryStatus;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'products' => Product::count(),
                'published' => Product::published()->count(),
                'enquiries' => Enquiry::count(),
                'new' => Enquiry::where('status', EnquiryStatus::New)->count(),
            ],
            'recent' => Enquiry::latest()->limit(6)->get(),
        ]);
    }
}
