<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SiteSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_has_search_button_and_overlay(): void
    {
        $this->get('/')->assertOk()->assertSee('aria-label="Search the site"', false)->assertSee('siteSearch(', false);
    }

    public function test_suggestions_cover_products_services_and_pages(): void
    {
        Product::create(['category' => 'thermal', 'name' => 'Rockwool', 'spec' => 'Mineral wool', 'description' => 'Wool', 'status' => 'published', 'image' => 'images/20.webp']);
        Product::create(['category' => 'thermal', 'name' => 'Secret Wool', 'description' => 'Hidden', 'status' => 'draft']);

        $this->getJson('/search/suggest?q=wool')->assertOk()
            ->assertJsonPath('results.0.label', 'Rockwool')
            ->assertJsonPath('results.0.type', 'Product')
            ->assertJsonPath('results.0.image', asset('images/20.webp'))
            ->assertJsonMissing(['label' => 'Secret Wool']);

        $this->getJson('/search/suggest?q=incinerator')->assertJsonFragment(['type' => 'Service', 'label' => 'Incinerators']);
        $this->getJson('/search/suggest?q=quote')->assertJsonFragment(['type' => 'Page', 'label' => 'Contact', 'url' => route('contact')]);
    }

    public function test_short_long_and_hostile_queries_are_safe(): void
    {
        $this->getJson('/search/suggest?q=a')->assertExactJson(['results' => []]);
        $this->getJson('/search/suggest?q='.urlencode("' OR 1=1 --"))->assertOk()->assertExactJson(['results' => []]);
        $this->getJson('/search/suggest?q='.Str::repeat('a', 5000))->assertOk();
    }
}
