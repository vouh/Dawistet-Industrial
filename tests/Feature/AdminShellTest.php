<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminShellTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['name' => 'Peter Kelvin Kibiru']));
    }

    public function test_top_bar_greets_by_first_name_and_time_of_day(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-28 09:00', 'Africa/Nairobi'));
        $this->get('/admin')->assertSee('Good morning')->assertSee('Peter')->assertDontSee('Control room');

        // Hours apart, so each visit starts a fresh session (idle admins are signed out).
        Carbon::setTestNow(Carbon::parse('2026-11-28 14:00', 'Africa/Nairobi'));
        $this->flushSession();
        $this->get('/admin')->assertSee('Good afternoon');

        Carbon::setTestNow(Carbon::parse('2026-11-28 19:30', 'Africa/Nairobi'));
        $this->flushSession();
        $this->get('/admin')->assertSee('Good evening');

        Carbon::setTestNow();
    }

    public function test_top_bar_has_search_and_side_panel_toggle(): void
    {
        $this->get('/admin/products')->assertOk()
            ->assertSee(route('admin.search'))
            ->assertSee('Toggle side panel');
    }

    public function test_sidebar_items_can_collapse_to_icons(): void
    {
        // Labels are wrapped so the collapsed rail can hide them; each item keeps a tooltip.
        $this->get('/admin')->assertOk()
            ->assertSee('<span class="sb-text">Products</span>', false)
            ->assertSee('title="Orders"', false)
            ->assertSee('title="Sign out"', false);
    }

    public function test_search_finds_records_across_sections(): void
    {
        Product::create(['category' => 'thermal', 'name' => 'Rockwool Slab', 'description' => 'Mineral wool', 'status' => 'published']);
        Enquiry::create(['name' => 'Jane Rock', 'phone' => '0712345678', 'interest' => 'Incinerator', 'message' => 'Hi']);
        $order = Order::create(['customer_name' => 'Acme Ltd']);

        $this->get('/admin/search?q=rock')->assertOk()
            ->assertSee('Rockwool Slab')
            ->assertSee('Jane Rock')
            ->assertSee('2 results');

        $this->get('/admin/search?q='.$order->reference)->assertOk()->assertSee('Acme Ltd');
        $this->get('/admin/search?q=zzzz')->assertOk()->assertSee('No results');
        $this->get('/admin/search?q=a')->assertOk()->assertSee('at least 2 characters');
    }

    public function test_search_requires_login(): void
    {
        auth()->logout();
        $this->get('/admin/search?q=rock')->assertRedirect('/admin/login');
    }
}
