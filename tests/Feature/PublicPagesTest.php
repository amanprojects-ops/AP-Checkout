<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_public_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Accept');
        $response->assertSee('UPI Payments');
        $response->assertSee(route('public.docs'), false);
    }

    public function test_public_api_documentation_page_renders_successfully(): void
    {
        $response = $this->get('/docs');

        $response->assertStatus(200);
        $response->assertSee('UPI Gateway REST API');
        $response->assertSee('/api/v1/payment/create-order');
        $response->assertSee('/api/v1/payment/status');
        $response->assertSee('YOUR_USER_TOKEN');
    }
}
