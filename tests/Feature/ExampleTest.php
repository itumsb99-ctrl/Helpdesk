<?php

namespace Tests\\Feature;

use Tests\\TestCase;

class ExampleTest extends TestCase
{
    public function test_guest_can_open_login_page(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
    }
}
