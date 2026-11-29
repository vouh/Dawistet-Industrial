<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Tests\TestCase;

class InputValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // These tests send many bad submissions in a row; the per-minute limit is tested elsewhere.
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    private function enquiry(array $overrides = []): array
    {
        return [
            'name' => 'Jane Wanjiku',
            'company' => 'Acme Bakers Ltd.',
            'phone' => '+254 712 345 678',
            'email' => 'jane@example.com',
            'interest' => Arr::flatten(config('site.interests'))[0],
            'message' => 'Need 10 rolls rated < 1000°C for an oven.',
            ...$overrides,
        ];
    }

    public function test_valid_enquiry_is_accepted(): void
    {
        $this->post('/contact', $this->enquiry())->assertSessionHasNoErrors();
        $this->assertSame(1, Enquiry::count());
    }

    public function test_enquiry_rejects_code_bad_formats_and_spam(): void
    {
        $bad = [
            'name' => ['<script>alert(1)</script>', 'Robert"); DROP TABLE users;--', 'Jane123'],
            'company' => ['<b>Acme</b>'],
            'phone' => ['call me', '12345', '0712<345>678', str_repeat('1', 30)],
            'email' => ['not-an-email', 'jane@', 'jane@example.com<script>'],
            'message' => [
                '<img src=x onerror=alert(1)>',
                'Click javascript:alert(1)',
                Str::repeat('a', 2001),
                'Buy now http://a.com http://b.com http://c.com',
            ],
            'interest' => ['Something we do not sell'],
        ];

        foreach ($bad as $field => $values) {
            foreach ($values as $value) {
                $this->post('/contact', $this->enquiry([$field => $value]))->assertSessionHasErrors($field);
            }
        }

        $this->assertSame(0, Enquiry::count());
    }

    public function test_website_order_validates_customer_details_and_quantity(): void
    {
        $product = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Wool', 'status' => 'published', 'price' => 1000]);
        $order = fn (array $o = []) => ['product_id' => $product->id, 'quantity' => 2, 'customer_name' => 'Jo Kamau', 'phone' => '0712345678', ...$o];

        $this->post('/orders', $order(['customer_name' => '<svg onload=alert(1)>']))->assertSessionHasErrorsIn('order', 'customer_name');
        $this->post('/orders', $order(['phone' => 'abc']))->assertSessionHasErrorsIn('order', 'phone');
        $this->post('/orders', $order(['email' => 'nope']))->assertSessionHasErrorsIn('order', 'email');
        $this->post('/orders', $order(['quantity' => '1.999']))->assertSessionHasErrorsIn('order', 'quantity');
        $this->post('/orders', $order(['quantity' => '1e9']))->assertSessionHasErrorsIn('order', 'quantity');
        $this->post('/orders', $order(['notes' => Str::repeat('x', 1001)]))->assertSessionHasErrorsIn('order', 'notes');
        $this->post('/orders', $order(['delivery' => '<a href="x">here</a>']))->assertSessionHasErrorsIn('order', 'delivery');
        $this->assertSame(0, Order::count());

        $this->post('/orders', $order(['quantity' => '2.5', 'email' => 'jo@example.com', 'delivery' => 'Industrial Area, Nairobi']))
            ->assertSessionHasNoErrors();
        $this->assertSame(1, Order::count());
    }

    public function test_admin_login_rejects_oversized_input(): void
    {
        $this->post('/admin/login', ['email' => Str::repeat('a', 200).'@example.com', 'password' => 'x'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => Str::repeat('x', 201)])->assertSessionHasErrors('password');
    }

    public function test_admin_forms_reject_code_and_absurd_amounts(): void
    {
        $this->actingAs(User::factory()->create());

        $order = [
            'customer_name' => 'Jane', 'phone' => '0712345678', 'status' => 'pending', 'amount_paid' => 0,
            'items' => [['description' => 'Blanket', 'quantity' => 1, 'unit_price' => 1000]],
        ];
        $this->post('/admin/orders', [...$order, 'amount_paid' => 10_000_000_000])->assertSessionHasErrors('amount_paid');
        $this->post('/admin/orders', [...$order, 'items' => [['description' => '<script>x</script>', 'quantity' => 1, 'unit_price' => 1]]])->assertSessionHasErrors('items.0.description');
        $this->post('/admin/orders', [...$order, 'notes' => '<iframe src=x>'])->assertSessionHasErrors('notes');
        $this->assertSame(0, Order::count());

        $product = ['name' => 'Foam', 'category' => 'acoustic', 'description' => 'Soft', 'status' => 'draft'];
        $this->post('/admin/products', [...$product, 'description' => '<script>x</script>'])->assertSessionHasErrorsIn('product', 'description');
        $this->post('/admin/products', [...$product, 'image_url' => 'javascript:alert(1)'])->assertSessionHasErrorsIn('product', 'image_url');
        $this->post('/admin/products', [...$product, 'price' => 10_000_000_000])->assertSessionHasErrorsIn('product', 'price');

        $enquiry = Enquiry::create(['name' => 'Ann', 'phone' => '0711', 'email' => 'ann@example.com', 'interest' => 'Foam', 'message' => 'Hi']);
        $this->post("/admin/enquiries/{$enquiry->id}/reply", ['subject' => 'Hi', 'body' => '<script>x</script>'])->assertSessionHasErrorsIn('reply', 'body');

        $this->get('/admin/orders?q='.Str::repeat('a', 5000))->assertOk();
    }
}
