<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureAdminSessionFresh;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSessionTimeoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_activity_within_three_hours_keeps_admin_signed_in(): void
    {
        $this->get('/admin')->assertOk();

        // Tab stays open (pings), next click shortly before the three-hour limit.
        foreach (range(1, 179) as $minute) {
            $this->travel(1)->minutes();
            $this->get('/admin/ping')->assertNoContent();
        }
        $this->get('/admin')->assertOk();
        $this->assertAuthenticated();
    }

    public function test_three_hours_without_activity_signs_admin_out_even_with_tab_open(): void
    {
        $this->get('/admin')->assertOk();

        foreach (range(1, 181) as $minute) {
            $this->travel(1)->minutes();
            $this->get('/admin/ping');
        }

        $this->assertGuest();
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_closed_browser_keeps_admin_signed_in_before_three_hours(): void
    {
        $this->get('/admin')->assertOk();

        // No pings while Chrome is closed; reopening inside the three-hour window stays signed in.
        $this->travel(179)->minutes();

        $this->get('/admin/products')
            ->assertOk();
        $this->assertAuthenticated();
    }

    public function test_closed_browser_session_expires_after_three_hours(): void
    {
        $this->get('/admin')->assertOk();
        $this->travel(181)->minutes();

        $this->get('/admin/products')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => EnsureAdminSessionFresh::EXPIRED_MESSAGE]);
        $this->assertGuest();
    }

    public function test_expired_ping_returns_401(): void
    {
        $this->get('/admin')->assertOk();
        $this->travel(181)->minutes();

        $this->getJson('/admin/ping')->assertUnauthorized();
        $this->assertGuest();
    }

    public function test_admin_pages_ping_the_server(): void
    {
        $this->get('/admin')->assertOk()->assertSee(str_replace('/', '\/', route('admin.ping')), false);
    }
}
