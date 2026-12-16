<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->post('/tasks', [
            'title' => 'Новая задача',
            'priority' => 2,
            'project_id' => $project->id,
            'due_date' => '2026-12-20',
        ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Новая задача',
            'user_id' => $user->id,
            'project_id' => $project->id,
        ]);
    }

    public function test_completing_recurring_task_creates_next_copy(): void
    {
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Зарядка',
            'recurrence' => 'daily',
            'due_date' => '2026-12-15',
        ]);

        $this->actingAs($user)
            ->post("/tasks/{$task->id}/complete")
            ->assertRedirect();

        $this->assertNotNull($task->fresh()->completed_at);

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Зарядка',
            'due_date' => '2026-12-16 00:00:00',
            'completed_at' => null,
        ]);
    }

    public function test_search_matches_cyrillic_regardless_of_case(): void
    {
        $user = User::factory()->create();

        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Созвон с командой',
        ]);

        $result = app(\App\Services\TaskService::class)->search($user, 'созвон', null);

        $this->assertCount(1, $result);
        $this->assertSame('Созвон с командой', $result->first()->title);
    }

    public function test_user_cannot_see_others_tasks(): void
    {
        $owner = User::factory()->create();
        $thief = User::factory()->create();

        $project = Project::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($thief)
            ->get("/projects/{$project->id}")
            ->assertForbidden();
    }
}
