<?php

namespace Tests\Feature;

use Tests\TestCase;

class VueEntryPointTest extends TestCase
{
    public function test_the_vue_page_serves_the_mount_point_to_guests(): void
    {
        $this->withoutVite();

        $response = $this->get('/vue');

        $response->assertOk()
            ->assertSee('<div id="app"></div>', false);
    }
}
