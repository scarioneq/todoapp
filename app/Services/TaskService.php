<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function __construct(private RecurrenceService $recurrence) {}

    public function create(User $user, array $data): Task
    {
        $projectId = $data['project_id'] ?? null;
        $sectionId = $data['section_id'] ?? null;

        $task = Task::create([
            'user_id' => $user->id,
            'project_id' => $projectId,
            'section_id' => $sectionId,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'priority' => $data['priority'] ?? 4,
            'recurrence' => $data['recurrence'] ?? null,
            'recurrence_days' => ($data['recurrence'] ?? null) === 'weekly'
                ? ($data['recurrence_days'] ?? [])
                : null,
            'position' => $this->nextPosition($user, $projectId, $sectionId),
        ]);

        if (!empty($data['tags'])) {
            $task->tags()->sync($this->ownedTagIds($user, $data['tags']));
        }

        return $task;
    }

    public function update(Task $task, array $data): Task
    {
        $oldProjectId = $task->project_id;
        $oldSectionId = $task->section_id;

        $projectId = $data['project_id'] ?? $oldProjectId;
        $sectionId = $data['section_id'] ?? $oldSectionId;

        $task->update([
            'project_id' => $projectId,
            'section_id' => $sectionId,
            'title' => $data['title'] ?? $task->title,
            'description' => $data['description'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'priority' => $data['priority'] ?? $task->priority,
            'recurrence' => $data['recurrence'] ?? null,
            'recurrence_days' => ($data['recurrence'] ?? null) === 'weekly'
                ? ($data['recurrence_days'] ?? [])
                : null,
        ]);

        if ($projectId !== $oldProjectId || $sectionId !== $oldSectionId) {
            $task->update(['position' => $this->nextPosition($task->user, $projectId, $sectionId)]);
        }

        if (array_key_exists('tags', $data)) {
            $task->tags()->sync($this->ownedTagIds($task->user, $data['tags'] ?? []));
        }

        return $task->refresh();
    }

    public function complete(Task $task): Task
    {
        $task->update(['completed_at' => now()]);

        if ($task->isRecurring()) {
            $this->spawnNextOccurrence($task);
        }

        return $task;
    }

    public function uncomplete(Task $task): Task
    {
        $task->update(['completed_at' => null]);

        return $task;
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }

    public function move(Task $task, ?int $sectionId, int $index): void
    {
        $ids = Task::query()
            ->where('user_id', $task->user_id)
            ->where('project_id', $task->project_id)
            ->whereNull('completed_at')
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->when($sectionId === null, fn ($q) => $q->whereNull('section_id'))
            ->where('id', '!=', $task->id)
            ->orderBy('position')
            ->pluck('id')
            ->all();

        $task->update(['section_id' => $sectionId]);

        array_splice($ids, $index, 0, [$task->id]);

        foreach ($ids as $position => $id) {
            Task::where('id', $id)->update(['position' => $position + 1]);
        }
    }

    public function search(User $user, string $term, ?Project $project): Collection
    {
        $term = trim($term);

        return $user->tasks()
            ->active()
            ->when($project !== null, fn ($q) => $q->where('project_id', $project->id))
            ->when($project === null, fn ($q) => $q->whereNull('project_id'))
            ->orderBy('position')
            ->get()
            ->filter(fn (Task $task) => mb_stripos($task->title, $term) !== false
                || mb_stripos($task->description ?? '', $term) !== false)
            ->values();
    }

    private function spawnNextOccurrence(Task $task): void
    {
        $next = $task->replicate();
        $next->completed_at = null;
        $next->due_date = $this->recurrence->nextDueDate($task);
        $next->position = 0;
        $next->save();

        $next->tags()->sync($task->tags->pluck('id')->all());
    }

    private function nextPosition(User $user, ?int $projectId, ?int $sectionId): int
    {
        return (int) Task::query()
            ->where('user_id', $user->id)
            ->when($projectId, fn ($q) => $q->where('project_id', $projectId))
            ->when($projectId === null, fn ($q) => $q->whereNull('project_id'))
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->when($sectionId === null, fn ($q) => $q->whereNull('section_id'))
            ->max('position')
            + 1;
    }

    private function ownedTagIds(User $user, array $tagIds): array
    {
        return Tag::query()
            ->where('user_id', $user->id)
            ->whereIn('id', $tagIds)
            ->pluck('id')
            ->all();
    }
}
