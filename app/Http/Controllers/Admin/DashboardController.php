<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnquiryStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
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
                'orders_open' => Order::whereNotIn('status', [OrderStatus::Completed->value, OrderStatus::Cancelled->value])->count(),
                'outstanding' => Order::where('status', '!=', OrderStatus::Cancelled->value)
                    ->get(['total', 'amount_paid'])->sum(fn (Order $o) => $o->balance()),
            ],
            'recent' => Enquiry::latest()->limit(6)->get(),
        ]);
    }
}
