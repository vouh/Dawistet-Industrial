<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;

/** Validation for the order form (customer, line items, discount, VAT). */
trait ValidatesLineItems
{
    /**
     * @return array{0: array<string, mixed>, 1: array<int, array<string, mixed>>} [document fields, line items]
     */
    protected function validateDocument(Request $request, array $extraRules = []): array
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'discount' => ['nullable', 'integer', 'min:0'],
            'vat_rate' => ['nullable', 'integer', 'min:0', 'max:100'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'items.*.unit' => ['nullable', 'string', 'max:20'],
            'items.*.unit_price' => ['required', 'integer', 'min:0'],
            ...$extraRules,
        ], [
            'items.required' => 'Add at least one line item.',
            'items.*.description.required' => 'Each line needs a description.',
            'items.*.quantity.gt' => 'Quantities must be more than zero.',
        ]);

        $items = $data['items'];
        unset($data['items']);
        $data['discount'] = (int) ($data['discount'] ?? 0);
        $data['vat_rate'] = (int) ($data['vat_rate'] ?? 0);

        return [$data, $items];
    }
}
