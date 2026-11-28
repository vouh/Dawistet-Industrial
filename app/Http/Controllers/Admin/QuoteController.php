<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnquiryStatus;
use App\Enums\QuoteStatus;
use App\Http\Controllers\Admin\Concerns\ValidatesLineItems;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuoteController extends Controller
{
    use ValidatesLineItems;

    public function index(Request $request): View
    {
        $status = QuoteStatus::tryFrom((string) $request->query('status'));
        $q = trim((string) $request->query('q'));

        return view('admin.quotes.index', [
            'quotes' => Quote::with('order')->latest()
                ->when($status, fn ($query, $s) => $query->where('status', $s))
                ->when($q, fn ($query, $term) => $query->where(fn ($w) => $w
                    ->where('reference', 'like', "%{$term}%")
                    ->orWhere('customer_name', 'like', "%{$term}%")
                    ->orWhere('company', 'like', "%{$term}%")))
                ->paginate(20)->withQueryString(),
            'status' => $status,
            'q' => $q,
            'counts' => Quote::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
        ]);
    }

    public function create(Request $request): View
    {
        $quote = new Quote(['vat_rate' => 0, 'valid_until' => now()->addDays(14)]);

        // Start from an enquiry: copy the customer and keep the link.
        if ($enquiry = Enquiry::find($request->integer('enquiry'))) {
            $quote->fill([
                'enquiry_id' => $enquiry->id,
                'customer_name' => $enquiry->name,
                'company' => $enquiry->company,
                'phone' => $enquiry->phone,
                'email' => $enquiry->email,
                'notes' => "Re: {$enquiry->interest}",
            ]);
        }

        return $this->form($quote, [['description' => '', 'quantity' => 1, 'unit' => '', 'unit_price' => 0, 'product_id' => null]], $enquiry);
    }

    public function store(Request $request): RedirectResponse
    {
        [$data, $items] = $this->validateDocument($request, $this->rules());

        $quote = DB::transaction(function () use ($data, $items) {
            $quote = Quote::create($data);
            $quote->syncItems($items);

            // The enquiry has now been quoted.
            $quote->enquiry?->update(['status' => EnquiryStatus::Quoted]);

            return $quote;
        });

        return redirect()->route('admin.quotes.edit', $quote)->with('status', "Quote {$quote->reference} created");
    }

    public function edit(Quote $quote): View
    {
        $quote->load('items', 'enquiry', 'order');

        return $this->form($quote, $quote->itemsForForm(), $quote->enquiry);
    }

    public function update(Request $request, Quote $quote): RedirectResponse
    {
        [$data, $items] = $this->validateDocument($request, $this->rules());

        DB::transaction(function () use ($quote, $data, $items) {
            $quote->update($data);
            $quote->syncItems($items);
        });

        return back()->with('status', "Quote {$quote->reference} saved");
    }

    public function destroy(Quote $quote): RedirectResponse
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('status', "Quote {$quote->reference} deleted");
    }

    /** Turn an accepted quote into an order (once). */
    public function convert(Quote $quote): RedirectResponse
    {
        if ($quote->order) {
            return redirect()->route('admin.orders.edit', $quote->order);
        }

        $order = DB::transaction(function () use ($quote) {
            $quote->update(['status' => QuoteStatus::Accepted]);

            return Order::fromQuote($quote->load('items'));
        });

        return redirect()->route('admin.orders.edit', $order)->with('status', "Order {$order->reference} created from {$quote->reference}");
    }

    public function print(Quote $quote): View
    {
        return view('admin.documents.print', ['doc' => $quote->load('items'), 'kind' => 'Quotation']);
    }

    private function rules(): array
    {
        return [
            'enquiry_id' => ['nullable', 'integer', 'exists:enquiries,id'],
            'status' => ['required', Rule::enum(QuoteStatus::class)],
            'valid_until' => ['nullable', 'date'],
        ];
    }

    private function form(Quote $quote, array $items, ?Enquiry $enquiry): View
    {
        return view('admin.quotes.form', [
            'quote' => $quote,
            'items' => old('items', $items),
            'enquiry' => $enquiry,
            'products' => Product::ordered()->get(['id', 'name', 'price']),
        ]);
    }
}
