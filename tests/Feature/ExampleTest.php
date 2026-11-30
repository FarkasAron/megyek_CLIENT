<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A főoldal a városlistára irányít.
     */
    public function test_the_root_redirects_to_cities(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/cities');
    }
}
