<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    /** JSON-LD graph printed in the page head. */
    private function graph(string $html): array
    {
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $this->assertNotEmpty($m, 'No JSON-LD on the page');

        return json_decode($m[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
    }

    public function test_every_public_page_has_meta_tags_and_business_data(): void
    {
        foreach (['/', '/about', '/products', '/services', '/projects', '/contact', '/terms', '/privacy'] as $path) {
            $html = $this->get($path)->assertOk()
                ->assertSee('<link rel="canonical" href="'.url($path === '/' ? '' : $path).'"', false)
                ->assertSee('<meta name="keywords"', false)
                ->assertSee('<meta property="og:title"', false)
                ->assertSee('<meta property="og:image" content="http', false)
                ->assertSee('<meta name="description"', false)
                ->getContent();

            $types = array_column($this->graph($html), '@type');
            $this->assertContains(['Organization', 'LocalBusiness'], $types, $path);
            $this->assertContains('WebSite', $types, $path);
        }
    }

    public function test_product_page_has_product_data_and_keywords(): void
    {
        $priced = Product::create(['category' => 'refractory', 'name' => 'Maxheat K', 'spec' => '1600°C', 'description' => 'Castable.', 'uses' => 'Kilns · Furnaces', 'price' => 5200, 'status' => 'published', 'image' => 'images/8.webp']);
        $onRequest = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Wool.', 'status' => 'published']);

        $html = $this->get($priced->url())->assertOk()
            ->assertSee('Maxheat K Kenya, Maxheat K Nairobi, Maxheat K price in Kenya', false)
            ->assertSee('<meta property="og:type" content="product"', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/8.webp').'"', false)
            ->getContent();

        $product = collect($this->graph($html))->firstWhere('@type', 'Product');
        $this->assertSame('Maxheat K', $product['name']);
        $this->assertSame(5200, $product['offers']['price']);
        $this->assertSame('KES', $product['offers']['priceCurrency']);
        $this->assertSame(4, count(collect($this->graph($html))->firstWhere('@type', 'BreadcrumbList')['itemListElement']));

        // No price: listed without an offer rather than with an invalid one.
        $product = collect($this->graph($this->get($onRequest->url())->getContent()))->firstWhere('@type', 'Product');
        $this->assertArrayNotHasKey('offers', $product);
    }

    public function test_products_and_services_pages_list_their_items(): void
    {
        Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Wool.', 'status' => 'published']);
        Product::create(['category' => 'thermal', 'name' => 'Hidden Draft', 'description' => 'Wool.', 'status' => 'draft']);

        $list = collect($this->graph($this->get('/products')->getContent()))->firstWhere('@type', 'ItemList');
        $this->assertSame(['Rockwool'], array_column($list['itemListElement'], 'name'));

        $services = collect($this->graph($this->get('/services')->getContent()))->firstWhere('@type', 'ItemList');
        $this->assertSame('Boiler Installation', $services['itemListElement'][0]['item']['name']);
        $this->assertSame('Service', $services['itemListElement'][0]['item']['@type']);
    }

    public function test_sitemap_lists_pages_and_published_products_only(): void
    {
        $live = Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'description' => 'Wool.', 'status' => 'published', 'image' => 'images/20.webp']);
        $draft = Product::create(['category' => 'thermal', 'name' => 'Hidden Draft', 'description' => 'Wool.', 'status' => 'draft']);

        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<loc>'.route('services').'</loc>', false)
            ->assertSee('<loc>'.$live->url().'</loc>', false)
            ->assertSee('<image:loc>'.asset('images/20.webp').'</image:loc>', false)
            ->assertDontSee($draft->url(), false);

        $this->assertNotFalse(simplexml_load_string($this->get('/sitemap.xml')->getContent()));
    }

    public function test_robots_points_to_sitemap_and_hides_admin(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: https://dawistetindustrial.com/sitemap.xml', $robots);
    }

    public function test_hostile_product_text_cannot_break_out_of_the_json_ld_script(): void
    {
        $product = Product::create(['category' => 'thermal', 'name' => 'Wool </script><b>x', 'description' => 'Wool.', 'status' => 'published']);

        $html = $this->get($product->url())->assertOk()->getContent();
        $this->assertSame('Wool </script><b>x', collect($this->graph($html))->firstWhere('@type', 'Product')['name']);
    }
}
