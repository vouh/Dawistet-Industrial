<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrdersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function orderPayload(array $overrides = []): array
    {
        return [
            'customer_name' => 'Jane Wanjiku',
            'company' => 'Acme Bakers',
            'phone' => '0712 345 678',
            'status' => 'confirmed',
            'amount_paid' => 0,
            'discount' => 500,
            'vat_rate' => 16,
            'items' => [
                ['description' => 'Ceramic Fibre Blanket', 'quantity' => '2.5', 'unit' => 'roll', 'unit_price' => 4000],
                ['description' => 'Installation labour', 'quantity' => 1, 'unit_price' => 3000],
            ],
            ...$overrides,
        ];
    }

    public function test_orders_require_login(): void
    {
        auth()->logout();
        $this->get('/admin/orders')->assertRedirect('/admin/login');
    }

    public function test_quotes_module_is_gone(): void
    {
        $this->get('/admin/quotes')->assertNotFound();
        $this->assertFalse(Schema::hasTable('quotes'));
        $this->assertFalse(Schema::hasColumn('orders', 'quote_id'));

        $enquiry = Enquiry::create(['name' => 'Jane', 'phone' => '0712345678', 'interest' => 'Incinerator', 'message' => 'Hi']);
        $this->get('/admin')->assertOk()
            ->assertSee(route('admin.orders.index'))
            ->assertDontSee('/admin/quotes')
            ->assertDontSee('Analytics');
        $this->get('/admin/enquiries')->assertOk()->assertDontSee('Create quote');
    }

    public function test_order_totals_and_reference(): void
    {
        $this->post('/admin/orders', $this->orderPayload())->assertSessionHasNoErrors()->assertRedirect();

        $order = Order::sole();
        // 2.5 × 4000 + 3000 = 13000; − 500 = 12500; VAT 16% = 2000; total 14500
        $this->assertSame('O-0001', $order->reference);
        $this->assertSame([13000, 500, 2000, 14500], [$order->subtotal, $order->discount, $order->vat_amount, $order->total]);
        $this->assertCount(2, $order->items);
        $this->assertStringContainsString('wa.me/254712345678', $order->customerWhatsappUrl());
    }

    public function test_order_update_replaces_items(): void
    {
        $this->post('/admin/orders', $this->orderPayload());
        $order = Order::sole();

        $this->put("/admin/orders/{$order->id}", $this->orderPayload([
            'discount' => 0, 'vat_rate' => 0, 'status' => 'in_progress',
            'items' => [['description' => 'Rockwool', 'quantity' => 3, 'unit_price' => 1000]],
        ]))->assertSessionHasNoErrors();

        $order->refresh();
        $this->assertSame(3000, $order->total);
        $this->assertSame('in_progress', $order->status->value);
        $this->assertCount(1, $order->items);
    }

    public function test_order_requires_items(): void
    {
        $this->post('/admin/orders', $this->orderPayload(['items' => []]))->assertSessionHasErrors('items');
        $this->assertSame(0, Order::count());
    }

    public function test_line_items_can_link_catalogue_products(): void
    {
        $product = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Mineral wool', 'status' => 'published']);

        $this->post('/admin/orders', $this->orderPayload([
            'items' => [['product_id' => $product->id, 'description' => 'Rockwool', 'quantity' => 1, 'unit_price' => 900]],
        ]))->assertSessionHasNoErrors();

        $this->assertSame($product->id, Order::sole()->items->first()->product_id);
    }

    public function test_order_payment_tracking(): void
    {
        $this->post('/admin/orders', [
            'customer_name' => 'Walk-in', 'status' => 'confirmed', 'amount_paid' => 2000,
            'items' => [['description' => 'Fire bricks', 'quantity' => 50, 'unit' => 'pc', 'unit_price' => 100]],
        ])->assertSessionHasNoErrors();

        $order = Order::sole();
        $this->assertSame(5000, $order->total);
        $this->assertSame('partial', $order->paymentStatus());
        $this->assertSame(3000, $order->balance());

        $this->put("/admin/orders/{$order->id}", [
            'customer_name' => 'Walk-in', 'status' => 'completed', 'amount_paid' => 5000,
            'items' => [['description' => 'Fire bricks', 'quantity' => 50, 'unit' => 'pc', 'unit_price' => 100]],
        ])->assertSessionHasNoErrors();
        $this->assertSame('paid', $order->fresh()->paymentStatus());

        $this->get('/admin')->assertOk();
        $this->get('/admin/orders')->assertOk()->assertSee('O-0001');
    }

    public function test_order_pages_and_print_render(): void
    {
        $this->post('/admin/orders', $this->orderPayload());
        $order = Order::sole();

        $this->get('/admin/orders/create')->assertOk();
        $this->get("/admin/orders/{$order->id}/edit")->assertOk()->assertSee('O-0001');
        $this->get("/admin/orders/{$order->id}/print")->assertOk()->assertSee('KES 14,500')->assertSee('Balance due');
    }

    public function test_customer_can_order_a_product_from_the_website(): void
    {
        auth()->logout();
        $product = Product::create(['category' => 'refractory', 'name' => 'Fire Bricks', 'description' => 'Dense', 'status' => 'published', 'price' => 120]);

        $this->get('/products')->assertOk()->assertSee('Send order');

        $this->post('/orders', [
            'product_id' => $product->id, 'quantity' => 50, 'customer_name' => 'Jane Wanjiku',
            'phone' => '0712345678', 'delivery' => 'Thika', 'notes' => 'Need by Friday',
        ])->assertSessionHasNoErrors()->assertRedirect()->assertSessionHas('order_placed');

        $order = Order::sole();
        $this->assertSame('website', $order->source);
        $this->assertSame('pending', $order->status->value);
        $this->assertSame(6000, $order->total);
        $this->assertSame($product->id, $order->items->first()->product_id);
        $this->assertStringContainsString('Delivery: Thika', $order->notes);

        $this->get('/products')->assertSee('your order '.$order->reference.' is in', false);
    }

    public function test_price_on_request_orders_are_flagged_for_staff(): void
    {
        auth()->logout();
        $product = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Wool', 'status' => 'published']);

        $this->post('/orders', ['product_id' => $product->id, 'quantity' => 3, 'customer_name' => 'Jo', 'phone' => '0700000000']);

        $order = Order::sole();
        $this->assertSame(0, $order->total);
        $this->assertStringContainsString('Price on request', $order->notes);
    }

    public function test_website_orders_validate_and_reject_drafts_and_bots(): void
    {
        auth()->logout();
        $draft = Product::create(['category' => 'thermal', 'name' => 'Secret', 'description' => 'x', 'status' => 'draft']);

        $this->post('/orders', ['product_id' => $draft->id, 'quantity' => 0])
            ->assertSessionHasErrorsIn('order', ['product_id', 'quantity', 'customer_name', 'phone']);
        $this->post('/orders', ['website' => 'spam', 'product_id' => $draft->id])->assertRedirect('/products');

        $this->assertSame(0, Order::count());
    }

    public function test_admin_sees_website_orders_and_kpis(): void
    {
        $product = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Wool', 'status' => 'published', 'price' => 1000]);
        $this->post('/orders', ['product_id' => $product->id, 'quantity' => 2, 'customer_name' => 'Jo', 'phone' => '0700000000']);
        $this->post('/admin/orders', $this->orderPayload(['amount_paid' => 4000]));

        $this->get('/admin/orders')->assertOk()
            ->assertSee('Website')
            ->assertSee('1 NEW FROM WEBSITE')
            ->assertSee('KES 4,000')      // collected
            ->assertSee('KES 12,500')     // outstanding: 2,000 + (14,500 − 4,000)
            ->assertDontSee('overflow-x-auto');
        $this->get('/admin/orders?status=pending')->assertOk()->assertSee('O-0001')->assertDontSee('O-0002');
    }

    public function test_delete_order(): void
    {
        $this->post('/admin/orders', $this->orderPayload());
        $order = Order::sole();

        $this->delete("/admin/orders/{$order->id}")->assertRedirect('/admin/orders');
        $this->assertSame(0, Order::count());
    }
}
