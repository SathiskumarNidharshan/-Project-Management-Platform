<?php

namespace Database\Factories;

use App\Models\Board;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'board_id' => Board::factory(),
            'folder_id' => null,
            'created_by' => User::factory(),
            'assignee_id' => User::factory(),
            'title' => ucfirst(fake()->words(3, true)),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(['Backlog', 'In Progress', 'Review', 'Done']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'start_date' => now()->subDays(rand(1, 10)),
            'due_date' => now()->addDays(rand(1, 10)),
            'position' => rand(1, 100),
            'metadata' => [
                'tags' => fake()->words(2),
            ],
        ];
    }
}

