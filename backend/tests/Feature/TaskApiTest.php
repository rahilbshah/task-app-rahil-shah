<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Can create a task successfully.
     */
    public function test_can_create_task_successfully(): void
    {
        $taskData = [
            'title' => 'Complete project documentation',
            'description' => 'Write comprehensive README and API docs',
            'status' => 'pending',
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'title', 'description', 'status', 'due_date', 'created_at', 'updated_at']
            ])
            ->assertJson([
                'data' => [
                    'title' => 'Complete project documentation',
                    'status' => 'pending',
                ]
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Complete project documentation',
            'status' => 'pending',
        ]);
    }

    /**
     * Test: Create task fails without required title.
     */
    public function test_create_task_validation_fails_without_title(): void
    {
        $response = $this->postJson('/api/tasks', [
            'status' => 'pending',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    /**
     * Test: Create task fails with invalid status.
     */
    public function test_create_task_validation_fails_with_invalid_status(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'status' => 'invalid_status',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    /**
     * Test: Create task fails with past due date.
     */
    public function test_create_task_validation_fails_with_past_due_date(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'status' => 'pending',
            'due_date' => now()->subDays(1)->format('Y-m-d'),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['due_date']);
    }

    /**
     * Test: Can list all tasks with pagination.
     */
    public function test_can_list_all_tasks_with_pagination(): void
    {
        Task::factory()->count(15)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'description', 'status', 'due_date']
                ],
                'meta' => ['total', 'per_page', 'current_page', 'last_page']
            ])
            ->assertJsonCount(10, 'data'); // 10 per page
        
        // Verify total count
        $this->assertEquals(15, $response->json()['meta']['total']);
    }

    /**
     * Test: Can filter tasks by status.
     */
    public function test_can_filter_tasks_by_status(): void
    {
        Task::factory()->create(['status' => 'pending']);
        Task::factory()->create(['status' => 'in_progress']);
        Task::factory()->create(['status' => 'completed']);

        $response = $this->getJson('/api/tasks?status=pending');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJson([
                'data' => [
                    ['status' => 'pending']
                ]
            ]);
    }

    /**
     * Test: Can retrieve a single task.
     */
    public function test_can_retrieve_single_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Specific Task',
            'status' => 'in_progress',
        ]);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $task->id,
                    'title' => 'Specific Task',
                    'status' => 'in_progress',
                ]
            ]);
    }

    /**
     * Test: Returns 404 for non-existent task.
      */
    public function test_returns_404_for_non_existent_task(): void
    {
        $response = $this->getJson('/api/tasks/999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Task not found.']);
    }

    /**
     * Test: Can update a task.
     */
    public function test_can_update_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Original Title',
            'status' => 'pending',
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated Title',
            'status' => 'completed',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'title' => 'Updated Title',
                    'status' => 'completed',
                ]
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title',
            'status' => 'completed',
        ]);
    }

    /**
     * Test: Can partially update a task.
     */
    public function test_can_partially_update_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Original Title',
            'status' => 'pending',
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'in_progress',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original Title', // Unchanged
            'status' => 'in_progress', // Changed
        ]);
    }

    /**
     * Test: Can delete a task (soft delete).
     */
    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(204);

        // Task should be soft deleted
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    /**
     * Test: Deleted tasks are not included in list.
     */
    public function test_soft_deleted_tasks_not_in_list(): void
    {
        $task1 = Task::factory()->create();
        $task2 = Task::factory()->create();

        $task1->delete(); // Soft delete

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data'); // Only task2
    }
}