<?php

namespace Database\Factories;

use App\Models\Competition;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompetitionFactory extends Factory
{
    protected $model = Competition::class;

    public function definition(): array
    {
        $name = fake()->words(2, true) . ' League';
        return [
            'name'    => $name,
            'slug'    => Str::slug($name) . '-' . fake()->unique()->randomNumber(3),
            'country' => 'Poland',
            'type'    => 'league',
            'level'   => 1,
        ];
    }
}
