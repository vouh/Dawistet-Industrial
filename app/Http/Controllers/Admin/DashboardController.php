<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnquiryStatus;
use App\Enums\OrderStatus;
use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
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
                'quotes_sent' => Quote::where('status', QuoteStatus::Sent)->count(),
                'quotes_accepted' => Quote::where('status', QuoteStatus::Accepted)->count(),
                'orders_open' => Order::whereNotIn('status', [OrderStatus::Completed->value, OrderStatus::Cancelled->value])->count(),
                'outstanding' => Order::where('status', '!=', OrderStatus::Cancelled->value)
                    ->get(['total', 'amount_paid'])->sum(fn (Order $o) => $o->balance()),
            ],
            'recent' => Enquiry::latest()->limit(6)->get(),
        ]);
    }
}
