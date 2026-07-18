<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_experiments_page_returns_a_successful_response(): void
    {
        $response = $this->get('/experiments');

        $response->assertStatus(200);
    }

    public function test_the_gallery_page_is_removed(): void
    {
        $response = $this->get('/gallery');

        $response->assertNotFound();
    }
}
