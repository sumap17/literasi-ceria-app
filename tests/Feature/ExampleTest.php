<?php

namespace Tests\Feature;

use Database\Seeders\LiterasiCeriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Huruf b dan d');
    }
}
