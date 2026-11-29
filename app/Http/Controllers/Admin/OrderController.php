<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Admin\Concerns\ValidatesLineItems;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    use ValidatesLineItems;

    public function index(Request $request): View
    {
        $status = OrderStatus::tryFrom((string) $request->query('status'));
        $q = mb_substr(trim((string) $request->query('q')), 0, InputRules::MAX['search']);

        return view('admin.orders.index', [
            'orders' => Order::latest()->with('items')
                ->when($status, fn ($query, $s) => $query->where('status', $s))
                ->when($q, fn ($query, $term) => $query->where(fn ($w) => $w
                    ->where('reference', 'like', "%{$term}%")
                    ->orWhere('customer_name', 'like', "%{$term}%")
                    ->orWhere('company', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")))
                ->paginate(20)->withQueryString(),
            'status' => $status,
            'q' => $q,
            'counts' => Order::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'kpis' => $this->kpis(),
        ]);
    }

    /** Headline numbers for the orders page (cancelled orders excluded from the worth). */
    private function kpis(): array
    {
        $active = Order::where('status', '!=', OrderStatus::Cancelled->value)->get(['total', 'amount_paid']);

        return [
            'total' => Order::count(),
            'open' => Order::whereNotIn('status', [OrderStatus::Completed->value, OrderStatus::Cancelled->value])->count(),
            'web_new' => Order::where('source', 'website')->where('status', OrderStatus::Pending->value)->count(),
            'worth' => (int) $active->sum('total'),
        ];
    }

    public function create(): View
    {
        return $this->form(new Order(['vat_rate' => 0]), [['description' => '', 'quantity' => 1, 'unit' => '', 'unit_price' => 0, 'product_id' => null]]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$data, $items] = $this->validateDocument($request, $this->rules());

        $order = DB::transaction(function () use ($data, $items) {
            $order = Order::create($data);
            $order->syncItems($items);

            return $order;
        });

        return redirect()->route('admin.orders.edit', $order)->with('status', "Order {$order->reference} created");
    }

    public function edit(Order $order): View
    {
        return $this->form($order->load('items'), $order->itemsForForm());
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        [$data, $items] = $this->validateDocument($request, $this->rules());

        DB::transaction(function () use ($order, $data, $items) {
            $order->update($data);
            $order->syncItems($items);
        });

        return back()->with('status', "Order {$order->reference} saved");
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('status', "Order {$order->reference} deleted");
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $order->update($request->validate(['status' => ['required', Rule::enum(OrderStatus::class)]]));

        return back()->with('status', "{$order->reference} marked {$order->status->label()}");
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        $deleted = Order::whereKey($ids)->get()->each->delete()->count();

        return redirect()->route('admin.orders.index')->with('status', $deleted === 1 ? '1 order deleted' : "{$deleted} orders deleted");
    }

    public function print(Order $order): View
    {
        return view('admin.documents.print', ['doc' => $order->load('items'), 'kind' => 'Order']);
    }

    private function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'amount_paid' => InputRules::amount(),
            'due_date' => ['nullable', 'date'],
        ];
    }

    private function form(Order $order, array $items): View
    {
        return view('admin.orders.form', [
            'order' => $order,
            'items' => old('items', $items),
            'products' => Product::ordered()->get(['id', 'name', 'price']),
        ]);
    }
}
