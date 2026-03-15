<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ClubSeeder::class,
            CompetitionSeeder::class,
            SeasonSeeder::class,
            RoundSeeder::class,
            PlayerSeeder::class,
            CoachSeeder::class,
            MatchSeeder::class,
            MatchEventSeeder::class,
            UserSeeder::class,
        ]);
    }
}
