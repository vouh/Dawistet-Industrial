<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    public function test_terms_and_privacy_pages_render(): void
    {
        $this->get('/terms')->assertOk()->assertSee('Terms of Use')->assertSee('governed by the laws of Kenya');
        $this->get('/privacy')->assertOk()->assertSee('Privacy Policy')->assertSee('Data Protection Act, 2019');
    }

    public function test_footer_has_copyright_legal_links_and_credit(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('© '.date('Y').' Dawistet Technology Industrial Limited. All rights reserved.', false)
            ->assertSee(route('terms'))
            ->assertSee(route('privacy'))
            ->assertSee('This website is powered by')
            ->assertSee('href="https://spectretechltd.com"', false)
            ->assertDontSee('Global Solutions')
            ->assertSee('dawistettechnologyindustrial@gmail.com');
    }

    public function test_admin_sign_in_shows_credit(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Spectre Tech Limited')->assertDontSee('Global Solutions');
    }
}
