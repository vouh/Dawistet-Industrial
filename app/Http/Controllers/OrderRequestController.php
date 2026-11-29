<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderReceived;
use App\Models\Order;
use App\Models\Product;
use App\Support\ForwardToTeam;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** "Order" button on the public Products page: creates a pending website order for the admin. */
class OrderRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: real visitors never see or fill the "website" field.
        if ($request->filled('website')) {
            return redirect()->route('products');
        }

        $data = $request->validateWithBag('order', [
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('status', 'published')],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:100000', 'decimal:0,2'],
            'customer_name' => InputRules::name(),
            'phone' => InputRules::phone(),
            'email' => InputRules::email(),
            'company' => InputRules::company(),
            'delivery' => InputRules::text('delivery', public: true),
            'notes' => InputRules::text('notes', public: true),
        ], InputRules::messages());

        $product = Product::findOrFail($data['product_id']);

        $order = DB::transaction(function () use ($data, $product) {
            $order = Order::create([
                'source' => 'website',
                'status' => 'pending',
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'company' => $data['company'] ?? null,
                'notes' => collect([
                    'Website order.',
                    $product->price ? null : 'Price on request — confirm the price with the customer.',
                    ! empty($data['delivery']) ? "Delivery: {$data['delivery']}" : null,
                    $data['notes'] ?? null,
                ])->filter()->implode("\n"),
            ]);

            $order->syncItems([[
                'product_id' => $product->id,
                'description' => $product->name,
                'quantity' => $data['quantity'],
                'unit_price' => $product->price ?? 0,
            ]]);

            return $order;
        });

        ForwardToTeam::send(new NewOrderReceived($order));

        // Back to the page the order was placed from (products list or a product's details page).
        $from = url()->previous();
        $back = str_starts_with($from, url('/products')) ? strtok($from, '#') : route('products');

        return redirect()->to($back.'#order-placed')->with('order_placed', [
            'reference' => $order->reference,
            'product' => $product->name,
            'whatsapp' => 'https://wa.me/'.config('site.phone_intl').'?text='.rawurlencode(
                "Hello Dawistet, I've placed order {$order->reference} on your website: {$data['quantity']} × {$product->name}. Name: {$data['customer_name']}."
            ),
        ]);
    }
}
