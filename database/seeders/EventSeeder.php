<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'name' => 'Football match',
            'description' => 'A decisive football match between Real Madrid and Barcelona',
            'location' => 'Spain/ Madrid / Santiago Bernabeu Stadium',
            'numOfSeats' => 100,
            'price' => 75,
            'DateTime' => '2025-5-10 18:30:00',
        ]);

        Event::create([
            'name' => 'tennis match',
            'description' => 'Serena vs. Nadal: Intense exhibition match.',
            'location' => 'Wimbledon/London',
            'numOfSeats' => 50,
            'price' => 35,
            'DateTime' => '2025-4-16 15:00:00',
        ]);

        Event::create([
            'name' => 'Lana Del Rey concert.',
            'description' => 'A special music concert by the owner of the angelic voice.',
            'location' => 'Canada/Ottawa',
            'numOfSeats' => 300,
            'price' => 150,
            'DateTime' => '2025-3-20 19:00:00',
        ]);

        Event::create([
            'name' => 'The Black Swan play',
            'description' => 'captivating ballet solo from "Swan Lake.',
            'location' => 'Damascus/Syria.',
            'numOfSeats' => 100,
            'price' => 80,
            'DateTime' => '2025-7-20 19:00:00',
        ]);
        
        
    }
}
