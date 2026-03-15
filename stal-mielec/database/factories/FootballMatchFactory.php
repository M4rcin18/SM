<?php

namespace Database\Factories;

use App\Models\Club;
use App\Models\FootballMatch;
use App\Models\Season;
use Illuminate\Database\Eloquent\Factories\Factory;

class FootballMatchFactory extends Factory
{
    protected $model = FootballMatch::class;

    public function definition(): array
    {
        return [
            'season_id'      => Season::factory(),
            'home_club_id'   => Club::factory(),
            'away_club_id'   => Club::factory(),
            'match_datetime' => fake()->dateTimeBetween('-1 year', '+1 month'),
            'status'         => 'scheduled',
            'home_score'     => null,
            'away_score'     => null,
        ];
    }

    public function finished(): static
    {
        return $this->state(fn() => [
            'status'         => 'finished',
            'home_score'     => fake()->numberBetween(0, 5),
            'away_score'     => fake()->numberBetween(0, 4),
            'home_score_ht'  => fake()->numberBetween(0, 3),
            'away_score_ht'  => fake()->numberBetween(0, 2),
        ]);
    }
}
