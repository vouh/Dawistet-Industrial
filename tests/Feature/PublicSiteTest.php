<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return [['/'], ['/about'], ['/products'], ['/services'], ['/projects'], ['/contact']];
    }

    #[DataProvider('pages')]
    public function test_pages_render(string $url): void
    {
        $this->seed(ProductSeeder::class);

        $this->get($url)->assertOk()->assertSee('Dawistet');
    }

    public function test_old_html_urls_redirect(): void
    {
        $this->get('/about.html')->assertRedirect('/about')->assertStatus(301);
        $this->get('/index.html')->assertRedirect('/');
    }

    public function test_products_page_lists_only_published_products(): void
    {
        $this->seed(ProductSeeder::class);
        Product::where('name', 'Perlite')->update(['status' => 'draft']);

        $this->get('/products')
            ->assertSee('Maxheat A')
            ->assertDontSee('Perlite');

        // Cards stay minimal; the rating lives on the product's own page.
        $this->get(Product::where('name', 'Maxheat A')->first()->url())->assertOk()->assertSee('1750°C');
    }

    public function test_product_cards_link_to_a_details_page(): void
    {
        $this->seed(ProductSeeder::class);
        $product = Product::where('name', 'Maxheat K')->sole();

        $this->get('/products')->assertSee($product->url())->assertSee('Learn more');

        $this->get($product->url())->assertOk()
            ->assertSee('Maxheat K')
            ->assertSee('1600°C')
            ->assertSee('Typical applications')
            ->assertSee('Incinerators')          // from the uses list
            ->assertSee('Order')
            ->assertSee('Send order')            // order form on the page
            ->assertSee(route('contact', ['product' => 'Maxheat K']), false)
            ->assertSee('Maxheat A');            // related refractory product
    }

    public function test_products_without_a_price_show_no_price_text(): void
    {
        $this->seed(ProductSeeder::class); // the starter catalogue has no prices
        Product::where('name', 'Perlite')->update(['price' => 2500]);
        $unpriced = Product::where('name', 'Maxheat K')->sole();

        $this->get('/products')->assertDontSee('on request', false)->assertDontSee('On request', false)->assertSee('KES 2,500');
        $this->get($unpriced->url())->assertOk()->assertDontSee('on request', false)->assertDontSee('On request', false);
    }

    public function test_product_details_redirect_to_canonical_url_and_hide_drafts(): void
    {
        $this->seed(ProductSeeder::class);
        $product = Product::where('name', 'Perlite')->sole();

        $this->get("/products/{$product->id}")->assertRedirect($product->url())->assertStatus(301);
        $this->get("/products/{$product->id}/wrong-name")->assertRedirect($product->url());

        $product->update(['status' => 'draft']);
        $this->get($product->url())->assertNotFound();
    }

    public function test_order_from_details_page_returns_there(): void
    {
        $this->seed(ProductSeeder::class);
        $product = Product::where('name', 'Rockwool')->sole();

        $this->from($product->url())->post('/orders', [
            'product_id' => $product->id, 'quantity' => 2, 'customer_name' => 'Jo', 'phone' => '0700000000',
        ])->assertRedirect($product->url().'#order-placed');

        $this->get($product->url())->assertSee('Order received');
    }

    public function test_contact_prefills_product_from_query(): void
    {
        $this->get('/contact?product=Rockwool')->assertSee("I'd like a quote for: Rockwool");
    }

    public function test_quote_request_is_saved_and_offers_whatsapp(): void
    {
        $this->post('/contact', [
            'name' => 'Jane Wanjiku',
            'phone' => '0712 345 678',
            'interest' => 'Boiler installation',
            'message' => 'Need firebox relining.',
        ])->assertRedirect()->assertSessionHas('enquiry_whatsapp');

        $enquiry = Enquiry::sole();
        $this->assertSame('new', $enquiry->status->value);
        $this->assertStringContainsString('wa.me/254755522218', $enquiry->whatsappUrl());
        $this->assertSame('https://wa.me/254712345678', $enquiry->replyUrl());
    }

    public function test_quote_request_validates_input(): void
    {
        $this->post('/contact', ['name' => '', 'interest' => 'Not an option'])
            ->assertSessionHasErrors(['name', 'phone', 'interest', 'message']);

        $this->assertSame(0, Enquiry::count());
    }

    public function test_honeypot_submissions_are_dropped(): void
    {
        $this->post('/contact', [
            'name' => 'Bot', 'phone' => '1', 'interest' => 'Something else', 'message' => 'spam', 'website' => 'http://spam.test',
        ])->assertRedirect('/contact');

        $this->assertSame(0, Enquiry::count());
    }
}
