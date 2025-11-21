<?php

namespace Database\Factories;

use App\Models\Board;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FieldFactory extends Factory
{
    public function definition(): array
    {
        $name = ucfirst(fake()->word());

        return [
            'board_id' => Board::factory(),
            'name' => $name,
            'key' => Str::slug($name).'_'.Str::lower(Str::random(3)),
            'type' => fake()->randomElement(['text', 'number', 'date', 'select']),
            'description' => fake()->sentence(),
            'config' => [],
            'position' => rand(1, 6),
        ];
    }
}

