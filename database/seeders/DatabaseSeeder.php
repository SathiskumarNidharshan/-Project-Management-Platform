<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\Field;
use App\Models\FieldOption;
use App\Models\Item;
use App\Models\User;
use App\Models\Workspace;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = FakerFactory::create();

        $admin = User::factory()->create([
            'name' => 'Workspace Admin',
            'username' => 'workspace-admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $workspace = Workspace::factory()->create([
            'owner_id' => $admin->id,
            'name' => 'Product Ops',
            'slug' => 'product-ops',
            'description' => 'Demo workspace for product and marketing teams.',
            'color' => '#0ea5e9',
        ]);

        $workspace->members()->attach($admin->id, ['role' => 'admin']);

        $members = User::factory(4)->create();

        foreach ($members as $member) {
            $workspace->members()->attach($member->id, ['role' => 'member']);
        }

        $boardDefinitions = [
            ['name' => 'Product Roadmap', 'icon' => '🚀', 'color' => '#8b5cf6'],
            ['name' => 'Marketing Calendar', 'icon' => '📆', 'color' => '#14b8a6'],
            ['name' => 'Engineering Sprint', 'icon' => '🛠', 'color' => '#f97316'],
        ];

        foreach ($boardDefinitions as $index => $definition) {
            $board = Board::factory()->create([
                'workspace_id' => $workspace->id,
                'name' => $definition['name'],
                'slug' => Str::slug($definition['name']),
                'icon' => $definition['icon'],
                'color' => $definition['color'],
                'position' => $index + 1,
                'settings' => [
                    'statuses' => ['Backlog', 'In Progress', 'Review', 'Done'],
                    'swimlanes' => ['Feature', 'Bug', 'Chore'],
                ],
            ]);

            $board->views()->createMany([
                ['name' => 'Table', 'type' => 'table', 'config' => [], 'is_default' => true, 'position' => 1],
                ['name' => 'Kanban', 'type' => 'kanban', 'config' => [], 'position' => 2],
                ['name' => 'Calendar', 'type' => 'calendar', 'config' => [], 'position' => 3],
            ]);

            $statusField = Field::create([
                'board_id' => $board->id,
                'name' => 'Status',
                'key' => 'status_custom',
                'type' => 'select',
                'is_primary' => true,
                'position' => 1,
            ]);

            foreach (['Backlog', 'In Progress', 'Review', 'Done'] as $pos => $label) {
                FieldOption::create([
                    'field_id' => $statusField->id,
                    'label' => $label,
                    'value' => Str::slug($label),
                    'color' => ['Backlog' => '#94a3b8', 'In Progress' => '#0ea5e9', 'Review' => '#facc15', 'Done' => '#22c55e'][$label],
                    'position' => $pos + 1,
                ]);
            }

            $estimateField = Field::create([
                'board_id' => $board->id,
                'name' => 'Estimate (hrs)',
                'key' => 'estimate',
                'type' => 'number',
                'position' => 2,
            ]);

            Item::factory()
                ->count(12)
                ->create([
                    'board_id' => $board->id,
                    'created_by' => $admin->id,
                    'assignee_id' => $members->random()->id,
                ])->each(function (Item $item) use ($statusField, $estimateField, $faker) {
                    $item->fieldValues()->createMany([
                        [
                            'field_id' => $statusField->id,
                            'value_text' => $faker->randomElement(['Backlog', 'In Progress', 'Review', 'Done']),
                        ],
                        [
                            'field_id' => $estimateField->id,
                            'value_number' => $faker->randomFloat(1, 2, 16),
                        ],
                    ]);
                });
        }

        $this->command?->info('Seeded demo workspace with boards and items.');
    }
}
