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
            ->assertSee('1750°C')
            ->assertDontSee('Perlite');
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
