<?php

namespace Database\Factories;

use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BoardFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(2, true);

        return [
            'workspace_id' => Workspace::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'description' => fake()->sentence(),
            'icon' => '📋',
            'color' => fake()->hexColor(),
            'visibility' => 'workspace',
            'default_view_type' => 'table',
            'position' => 1,
            'settings' => [
                'statuses' => ['Backlog', 'In Progress', 'Review', 'Done'],
            ],
        ];
    }
}

