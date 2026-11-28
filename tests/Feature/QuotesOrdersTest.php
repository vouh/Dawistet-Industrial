<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotesOrdersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function quotePayload(array $overrides = []): array
    {
        return [
            'customer_name' => 'Jane Wanjiku',
            'company' => 'Acme Bakers',
            'phone' => '0712 345 678',
            'status' => 'draft',
            'valid_until' => now()->addDays(14)->toDateString(),
            'discount' => 500,
            'vat_rate' => 16,
            'items' => [
                ['description' => 'Ceramic Fibre Blanket', 'quantity' => '2.5', 'unit' => 'roll', 'unit_price' => 4000],
                ['description' => 'Installation labour', 'quantity' => 1, 'unit_price' => 3000],
            ],
            ...$overrides,
        ];
    }

    public function test_pages_require_login(): void
    {
        auth()->logout();
        $this->get('/admin/quotes')->assertRedirect('/admin/login');
        $this->get('/admin/orders')->assertRedirect('/admin/login');
    }

    public function test_sidebar_shows_quotes_and_orders_but_not_analytics(): void
    {
        $this->get('/admin')->assertOk()
            ->assertSee(route('admin.quotes.index'))
            ->assertSee(route('admin.orders.index'))
            ->assertDontSee('Analytics')
            ->assertDontSee('SOON');
    }

    public function test_quote_totals_reference_and_enquiry_link(): void
    {
        $enquiry = Enquiry::create(['name' => 'Jane Wanjiku', 'phone' => '0712345678', 'interest' => 'Pizza oven / fireplace', 'message' => 'Oven']);

        $this->get("/admin/quotes/create?enquiry={$enquiry->id}")->assertOk()->assertSee('Jane Wanjiku');

        $this->post('/admin/quotes', $this->quotePayload(['enquiry_id' => $enquiry->id]))
            ->assertSessionHasNoErrors()->assertRedirect();

        $quote = Quote::sole();
        // 2.5 × 4000 + 3000 = 13000; − 500 = 12500; VAT 16% = 2000; total 14500
        $this->assertSame('Q-0001', $quote->reference);
        $this->assertSame([13000, 500, 2000, 14500], [$quote->subtotal, $quote->discount, $quote->vat_amount, $quote->total]);
        $this->assertCount(2, $quote->items);
        $this->assertSame('quoted', $enquiry->fresh()->status->value);
        $this->assertStringContainsString('wa.me/254712345678', $quote->customerWhatsappUrl($quote->whatsappSummary()));
    }

    public function test_quote_update_replaces_items(): void
    {
        $this->post('/admin/quotes', $this->quotePayload());
        $quote = Quote::sole();

        $this->put("/admin/quotes/{$quote->id}", $this->quotePayload([
            'discount' => 0, 'vat_rate' => 0, 'status' => 'sent',
            'items' => [['description' => 'Rockwool', 'quantity' => 3, 'unit_price' => 1000]],
        ]))->assertSessionHasNoErrors();

        $quote->refresh();
        $this->assertSame(3000, $quote->total);
        $this->assertSame('sent', $quote->status->value);
        $this->assertCount(1, $quote->items);
    }

    public function test_quote_requires_items(): void
    {
        $this->post('/admin/quotes', $this->quotePayload(['items' => []]))->assertSessionHasErrors('items');
        $this->assertSame(0, Quote::count());
    }

    public function test_line_items_can_link_catalogue_products(): void
    {
        $product = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Mineral wool', 'status' => 'published']);

        $this->post('/admin/quotes', $this->quotePayload([
            'items' => [['product_id' => $product->id, 'description' => 'Rockwool', 'quantity' => 1, 'unit_price' => 900]],
        ]))->assertSessionHasNoErrors();

        $this->assertSame($product->id, Quote::sole()->items->first()->product_id);
    }

    public function test_convert_quote_to_order_once(): void
    {
        $this->post('/admin/quotes', $this->quotePayload());
        $quote = Quote::sole();

        $this->post("/admin/quotes/{$quote->id}/convert")->assertRedirect();
        $this->post("/admin/quotes/{$quote->id}/convert")->assertRedirect(); // second click opens the same order

        $order = Order::sole();
        $this->assertSame('O-0001', $order->reference);
        $this->assertSame('accepted', $quote->fresh()->status->value);
        $this->assertSame($quote->total, $order->total);
        $this->assertCount(2, $order->items);
        $this->assertSame('unpaid', $order->paymentStatus());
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

    public function test_print_pages_and_lists_render(): void
    {
        $this->post('/admin/quotes', $this->quotePayload());
        $quote = Quote::sole();
        $this->post("/admin/quotes/{$quote->id}/convert");
        $order = Order::sole();

        $this->get('/admin/quotes')->assertOk()->assertSee('Q-0001');
        $this->get("/admin/quotes/{$quote->id}/edit")->assertOk()->assertSee('Q-0001');
        $this->get("/admin/quotes/{$quote->id}/print")->assertOk()->assertSee('Quotation')->assertSee('KES 14,500');
        $this->get("/admin/orders/{$order->id}/edit")->assertOk()->assertSee('O-0001');
        $this->get("/admin/orders/{$order->id}/print")->assertOk()->assertSee('Balance due');
    }

    public function test_delete_quote_keeps_its_order(): void
    {
        $this->post('/admin/quotes', $this->quotePayload());
        $quote = Quote::sole();
        $this->post("/admin/quotes/{$quote->id}/convert");

        $this->delete("/admin/quotes/{$quote->id}")->assertRedirect('/admin/quotes');

        $this->assertSame(0, Quote::count());
        $this->assertNull(Order::sole()->quote_id);
    }
}
