<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\InputRules;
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
            'customer_name' => InputRules::name(),
            'company' => InputRules::company(),
            'phone' => InputRules::phone(required: false),
            'email' => InputRules::email(),
            'notes' => InputRules::text('5000'),
            'discount' => InputRules::amount(required: false),
            'vat_rate' => ['nullable', 'integer', 'min:0', 'max:100'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
            'items.*.description' => InputRules::text('line', required: true),
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'items.*.unit' => InputRules::text('unit'),
            'items.*.unit_price' => InputRules::amount(),
            ...$extraRules,
        ], [
            ...InputRules::messages(),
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
