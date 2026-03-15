<?php

namespace Database\Factories;

use App\Models\Competition;
use App\Models\Season;
use Illuminate\Database\Eloquent\Factories\Factory;

class SeasonFactory extends Factory
{
    protected $model = Season::class;

    public function definition(): array
    {
        $year = fake()->numberBetween(2015, 2024);
        return [
            'competition_id' => Competition::factory(),
            'season_name'    => $year . '/' . ($year + 1),
            'start_year'     => $year,
            'end_year'       => $year + 1,
        ];
    }
}
