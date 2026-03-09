<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'owner_id'    => User::factory(),
            'name'        => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'status'      => fake()->randomElement(Project::STATUSES),
            'priority'    => fake()->randomElement(Project::PRIORITIES),
            'start_date'  => fake()->dateTimeBetween('-30 days', 'now'),
            'due_date'    => fake()->dateTimeBetween('now', '+60 days'),
            'color'       => fake()->hexColor(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => ['status' => 'active']);
    }
}
