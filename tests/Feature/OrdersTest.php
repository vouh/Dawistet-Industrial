<?php

namespace Tests\Feature;

use App\Mail\EnquiryReplyMail;
use App\Mail\NewEnquiryReceived;
use App\Mail\NewOrderReceived;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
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
        // The reference is built from the id (MySQL doesn't reset ids between tests).
        $this->assertSame('O-'.str_pad((string) $order->id, 4, '0', STR_PAD_LEFT), $order->reference);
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
        $this->get('/admin/orders')->assertOk()->assertSee($order->reference);
    }

    public function test_order_pages_and_print_render(): void
    {
        $this->post('/admin/orders', $this->orderPayload());
        $order = Order::sole();

        $this->get('/admin/orders/create')->assertOk();
        $this->get("/admin/orders/{$order->id}/edit")->assertOk()->assertSee($order->reference);
        $this->get("/admin/orders/{$order->id}/print")
            ->assertOk()
            ->assertSee('KES 14,500')
            ->assertSee('Balance due')
            ->assertSee('qr-dawistet.png')
            ->assertDontSee('window.print()');

        $pdf = $this->get("/admin/orders/{$order->id}/pdf")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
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
            ->assertSee('Orders worth')
            ->assertSee('KES 16,500')     // worth: 2,000 + 14,500
            ->assertDontSee('Outstanding')
            ->assertDontSee('overflow-x-auto');
        $website = Order::where('source', 'website')->sole();
        $admin = Order::where('source', 'admin')->sole();
        $this->get('/admin/orders?status=pending')->assertOk()->assertSee($website->reference)->assertDontSee($admin->reference);
    }

    public function test_delete_order(): void
    {
        $this->post('/admin/orders', $this->orderPayload());
        $order = Order::sole();

        $this->delete("/admin/orders/{$order->id}")->assertRedirect('/admin/orders');
        $this->assertSame(0, Order::count());
    }

    public function test_change_order_status_from_list(): void
    {
        $this->post('/admin/orders', $this->orderPayload());
        $order = Order::sole();

        $this->get('/admin/orders')->assertOk()->assertSee("/admin/orders/{$order->id}/status", false);

        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'completed'])
            ->assertRedirect()
            ->assertSessionHas('status', "{$order->reference} marked Completed");
        $this->assertSame('completed', $order->fresh()->status->value);

        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'bogus'])->assertSessionHasErrors('status');
        $this->assertSame('completed', $order->fresh()->status->value);
    }

    public function test_bulk_delete_orders(): void
    {
        $this->post('/admin/orders', $this->orderPayload());
        $this->post('/admin/orders', $this->orderPayload());
        $this->post('/admin/orders', $this->orderPayload());
        [$a, $b, $keep] = Order::orderBy('id')->pluck('id')->all();

        $this->delete('/admin/orders', ['ids' => [$a, $b]])
            ->assertRedirect('/admin/orders')
            ->assertSessionHas('status', '2 orders deleted');
        $this->assertSame([$keep], Order::pluck('id')->all());
        $this->delete('/admin/orders', [])->assertSessionHasErrors('ids');
    }

    public function test_enquiries_search_and_bulk_delete(): void
    {
        $a = Enquiry::create(['name' => 'Annabel Qwertyson', 'phone' => '0711', 'interest' => 'Rockwool', 'message' => 'Hi']);
        $b = Enquiry::create(['name' => 'Ben', 'phone' => '0722', 'interest' => 'Incinerator', 'message' => 'Hello']);
        $keep = Enquiry::create(['name' => 'Cy', 'phone' => '0733', 'interest' => 'Foam', 'message' => 'Hey']);

        $this->get('/admin/enquiries?q=incin')->assertOk()->assertSee('Ben')->assertDontSee('Annabel Qwertyson');

        $this->delete('/admin/enquiries', ['ids' => [$a->id, $b->id]])
            ->assertRedirect('/admin/enquiries')
            ->assertSessionHas('status', '2 enquiries deleted');
        $this->assertSame([$keep->id], Enquiry::pluck('id')->all());
    }

    public function test_reply_to_enquiry_by_email(): void
    {
        Mail::fake();
        $enquiry = Enquiry::create(['name' => 'Ann', 'phone' => '0711', 'email' => 'ann@example.com', 'interest' => 'Rockwool', 'message' => 'Price for 10 rolls?']);

        $this->post("/admin/enquiries/{$enquiry->id}/reply", ['subject' => '', 'body' => ''])
            ->assertSessionHasErrorsIn('reply', ['subject', 'body']);
        Mail::assertNothingSent();

        $this->post("/admin/enquiries/{$enquiry->id}/reply", ['subject' => 'Re: Rockwool', 'body' => 'KES 4,000 per roll.'])
            ->assertSessionHas('status', 'Reply sent to ann@example.com');

        Mail::assertSent(EnquiryReplyMail::class, fn ($m) => $m->hasTo('ann@example.com')
            && $m->hasReplyTo(config('site.email'))
            && $m->hasSubject('Re: Rockwool'));
        $this->assertSame('KES 4,000 per roll.', $enquiry->replies()->sole()->body);
        $this->assertSame('contacted', $enquiry->fresh()->status->value);

        $html = (new EnquiryReplyMail($enquiry, $enquiry->replies()->sole()))->render();
        $this->assertStringContainsString('Hi Ann,', $html);
        $this->assertStringContainsString('Price for 10 rolls?', $html);
        $this->assertStringNotContainsString('automated message', $html);

        $this->get('/admin/enquiries')->assertOk()->assertSee('KES 4,000 per roll.');
    }

    public function test_cannot_reply_to_enquiry_without_email(): void
    {
        Mail::fake();
        $enquiry = Enquiry::create(['name' => 'Ben', 'phone' => '0722', 'interest' => 'Foam', 'message' => 'Hi']);

        $this->post("/admin/enquiries/{$enquiry->id}/reply", ['subject' => 'Hi', 'body' => 'Hello'])->assertStatus(422);
        Mail::assertNothingSent();
    }

    public function test_settings_manage_notification_emails(): void
    {
        $this->get('/admin/settings')->assertOk()->assertSee('Notification emails');

        $this->post('/admin/settings/emails', ['email' => ' Sales@Example.com '])->assertSessionHasNoErrors();
        $this->post('/admin/settings/emails', ['email' => 'sales@example.com'])->assertSessionHasErrorsIn('notify', 'email');
        $this->post('/admin/settings/emails', ['email' => 'not-an-email'])->assertSessionHasErrorsIn('notify', 'email');
        $this->post('/admin/settings/emails', ['email' => 'boss@example.com']);
        $this->assertSame(['sales@example.com', 'boss@example.com'], Setting::notifyEmails());

        $this->delete('/admin/settings/emails', ['email' => 'sales@example.com']);
        $this->assertSame(['boss@example.com'], Setting::notifyEmails());
    }

    public function test_new_website_orders_and_enquiries_are_forwarded(): void
    {
        Mail::fake();
        Setting::put('notify_emails', ['sales@example.com', 'boss@example.com']);
        auth()->logout();

        $product = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Wool', 'status' => 'published', 'price' => 1000]);
        $this->post('/orders', ['product_id' => $product->id, 'quantity' => 2, 'customer_name' => 'Jo', 'phone' => '0700000000']);
        $this->post('/contact', ['name' => 'Ann', 'phone' => '0711111111', 'interest' => Arr::flatten(config('site.interests'))[0], 'message' => 'Quote please']);

        Mail::assertSent(NewOrderReceived::class, 2);
        Mail::assertSent(NewOrderReceived::class, fn ($m) => $m->hasTo('boss@example.com') && $m->order->customer_name === 'Jo');
        Mail::assertSent(NewEnquiryReceived::class, 2);
        Mail::assertSent(NewEnquiryReceived::class, fn ($m) => $m->hasTo('sales@example.com'));
    }

    public function test_nothing_is_forwarded_without_notification_emails(): void
    {
        Mail::fake();
        auth()->logout();

        $this->post('/contact', ['name' => 'Ann', 'phone' => '0711111111', 'interest' => Arr::flatten(config('site.interests'))[0], 'message' => 'Hi']);

        $this->assertSame(1, Enquiry::count());
        Mail::assertNothingSent();
    }

    public function test_notification_emails_render(): void
    {
        $order = Order::create(['customer_name' => 'Jo', 'phone' => '0700', 'notes' => 'Deliver to site']);
        $order->syncItems([['description' => 'Rockwool', 'quantity' => 2, 'unit_price' => 1000]]);
        $enquiry = Enquiry::create(['name' => 'Ann', 'phone' => '0711', 'interest' => 'Rockwool', 'message' => 'Quote please']);

        $this->assertStringContainsString('KES 2,000', (new NewOrderReceived($order))->render());
        $this->assertStringContainsString('Quote please', (new NewEnquiryReceived($enquiry))->render());
    }
}
