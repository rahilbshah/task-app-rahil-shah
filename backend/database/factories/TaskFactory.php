<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['pending', 'in_progress', 'completed'];
        
        $taskTitles = [
            'Complete project documentation',
            'Review pull requests',
            'Fix critical bug in production',
            'Implement user authentication',
            'Design database schema',
            'Write unit tests',
            'Update API endpoints',
            'Refactor legacy code',
            'Prepare quarterly report',
            'Conduct team meeting',
            'Deploy to staging environment',
            'Optimize database queries',
        ];
        
        return [
            'title' => fake()->randomElement($taskTitles),
            'description' => fake()->optional(0.7)->sentence(rand(10, 20)),
            'status' => fake()->randomElement($statuses),
            'due_date' => fake()->optional(0.8)->dateTimeBetween('-7 days', '+30 days')->format('Y-m-d'),
        ];
    }
}