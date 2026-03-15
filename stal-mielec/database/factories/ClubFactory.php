<?php

namespace Database\Factories;

use App\Models\Club;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ClubFactory extends Factory
{
    protected $model = Club::class;

    public function definition(): array
    {
        $name = fake()->company() . ' FC';
        return [
            'name'         => $name,
            'slug'         => Str::slug($name) . '-' . fake()->unique()->randomNumber(4),
            'short_name'   => strtoupper(Str::limit(Str::slug($name), 3, '')),
            'city'         => fake()->city(),
            'is_main_club' => false,
        ];
    }

    public function main(): static
    {
        return $this->state(fn() => [
            'name'         => 'Stal Mielec',
            'slug'         => 'stal-mielec',
            'city'         => 'Mielec',
            'is_main_club' => true,
        ]);
    }
}
