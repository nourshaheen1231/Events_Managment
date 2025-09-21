<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_adding_event(): void
    {
        $this->withHeaders(['Accept' => 'application/json']);

        $admin = \App\Models\User::factory()->create();

        $token = auth()->login($admin);

        $headers = [
            'Authorization' => "Bearer $token",
            'Accept' => 'application/json',
        ];

        $event = [
            'name' => 'Football match',
            'description' => 'A decisive football match between Real Madrid and Barcelona',
            'location' => 'Spain/ Madrid / Santiago Bernabeu Stadium',
            'numOfSeats' => 100,
            'price' => 75,
            'DateTime' => '2025-5-10 18:30:00',
        ];

        $response = $this->withHeaders($headers)->post(route('admin.addEvent'), $event);

        $response->assertStatus(200);
    }
}
