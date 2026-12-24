<?php

namespace Tests\Feature;

use Tests\TestCase;

class WebsiteRoutesTest extends TestCase
{
    public function test_home_page_route_is_registered(): void
    {
        $this->get('/')->assertOk();
    }
}
