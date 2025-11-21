<?php

namespace Database\Factories;

use App\Models\Board;
use Illuminate\Database\Eloquent\Factories\Factory;

class FolderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'board_id' => Board::factory(),
            'parent_id' => null,
            'name' => ucfirst(fake()->word()).' Folder',
            'position' => rand(1, 10),
            'color' => fake()->hexColor(),
        ];
    }
}

