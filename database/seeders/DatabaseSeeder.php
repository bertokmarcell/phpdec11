<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Place;
use App\Models\Competition;
use App\Models\Result;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();
        Place::factory(10)->create();
        Competition::factory(10)->create();
        Result::factory(10)->create();
        $this->call([
        UserSeeder::class
        ]);
    }
}
