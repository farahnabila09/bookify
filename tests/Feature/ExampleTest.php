<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_the_homepage_and_the_login_page(): void
    {
        $this->get('/')->assertOk();

        $this->get(route('login'))->assertOk();
    }
}
