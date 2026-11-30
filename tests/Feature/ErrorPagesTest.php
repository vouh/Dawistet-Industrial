<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Route;
use PDOException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.debug' => false]);

        Route::get('/_test/abort/{code}', fn (int $code) => abort($code));
        Route::get('/_test/db-down', fn () => throw new QueryException(
            'mysql', 'select 1', [], new PDOException('SQLSTATE[HY000] [2002] Connection refused'),
        ));
        Route::get('/_test/query-bug', fn () => throw new QueryException(
            'mysql', 'select * from nope', [], new PDOException("SQLSTATE[42S02]: Base table or view not found: 1146 Table 'nope' doesn't exist"),
        ));
    }

    public function test_missing_page_shows_friendly_pop_up(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound()
            ->assertSee("We couldn't find that page")
            ->assertSee('Home page')
            ->assertSee('WhatsApp us')
            ->assertDontSee('Try again');
    }

    public function test_admin_errors_point_back_to_the_dashboard(): void
    {
        $this->get('/admin/this-does-not-exist')->assertNotFound()->assertSee('Dashboard');
    }

    public function test_each_status_has_plain_wording(): void
    {
        $this->get('/_test/abort/403')->assertForbidden()->assertSee("You don't have access to this");
        $this->get('/_test/abort/419')->assertStatus(419)->assertSee('This page has expired')->assertSee('Try again');
        $this->get('/_test/abort/429')->assertStatus(429)->assertSee('Too many attempts');
        $this->get('/_test/abort/500')->assertStatus(500)->assertSee('Something went wrong on our side');
        $this->get('/_test/abort/503')->assertStatus(503)->assertSee("We're updating the site");
    }

    public function test_database_outage_is_a_friendly_503_not_a_500(): void
    {
        $this->get('/_test/db-down')->assertStatus(503)
            ->assertSee("We can't load this right now")
            ->assertDontSee('SQLSTATE')
            ->assertDontSee('Connection refused');

        $this->getJson('/_test/db-down')->assertStatus(503)
            ->assertJsonPath('title', "We can't load this right now");
    }

    public function test_a_query_bug_is_a_normal_server_error_without_details(): void
    {
        $this->get('/_test/query-bug')->assertStatus(500)
            ->assertSee('Something went wrong on our side')
            ->assertDontSee('SQLSTATE');
    }

    public function test_background_requests_get_the_same_wording_as_json(): void
    {
        $this->getJson('/_test/abort/500')->assertStatus(500)
            ->assertJsonPath('title', 'Something went wrong on our side')
            ->assertJsonPath('retry', true);
        $this->getJson('/_test/abort/419')->assertStatus(419)->assertJsonPath('title', 'This page has expired');
    }

    public function test_form_validation_errors_are_left_to_the_form(): void
    {
        // 422 keeps Laravel's field-by-field errors so forms can show them inline.
        $this->postJson('/orders', [])->assertStatus(422)->assertJsonStructure(['message', 'errors']);
    }
}
