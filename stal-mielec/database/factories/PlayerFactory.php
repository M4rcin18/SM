<?php

namespace Database\Factories;

use App\Models\Player;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PlayerFactory extends Factory
{
    protected $model = Player::class;

    public function definition(): array
    {
        $name = fake()->name();
        return [
            'full_name'      => $name,
            'slug'           => Str::slug($name) . '-' . fake()->unique()->randomNumber(4),
            'birth_date'     => fake()->dateTimeBetween('-45 years', '-16 years')->format('Y-m-d'),
            'nationality'    => 'Polish',
            'position'       => fake()->randomElement(['GK', 'DEF', 'MID', 'FWD']),
            'shirt_number'   => fake()->numberBetween(1, 99),
            'status_in_club' => 'inactive',
        ];
    }

    public function active(): static
    {
        return $this->state(fn() => ['status_in_club' => 'active']);
    }
}
