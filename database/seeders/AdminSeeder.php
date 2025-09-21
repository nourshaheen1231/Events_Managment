<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'nour shaheen',
            'email'=>'nour@example.com',
            'password'=>Hash::make('nour1212'),
            'role'=>true,
        ]);
        User::create([
            'name'=>'naya salha',
            'email'=>'naya@example.com',
            'password'=>Hash::make('naya1212'),
            'role'=>true,
        ]);
    }
}
