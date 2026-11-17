<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_can_switch_locale_to_indonesian(): void
    {
        $response = $this->get('/locale/id');
        $response->assertSessionHas('locale', 'id');
        $response->assertCookie('cargo_locale', 'id');
    }

    public function test_can_switch_locale_to_english(): void
    {
        $response = $this->get('/locale/en');
        $response->assertSessionHas('locale', 'en');
        $response->assertCookie('cargo_locale', 'en');
    }
}
