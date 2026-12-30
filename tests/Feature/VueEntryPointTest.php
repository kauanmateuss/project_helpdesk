<?php

namespace Tests\Feature;

use Tests\TestCase;

class VueEntryPointTest extends TestCase
{
    public function test_the_vue_page_serves_the_mount_point_to_guests(): void
    {
        $this->withoutVite();

        foreach (['/', '/login', '/register'] as $path) {
            $this->get($path)->assertOk()
                ->assertSee('<div id="app"></div>', false);
        }
    }
}
