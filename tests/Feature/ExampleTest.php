<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_redirects_admin_when_guest(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }
}
