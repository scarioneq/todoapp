<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BackupService
{

    public function export(User $user): array
    {
        return [
            'app' => config('app.name'),
            'version' => 1,
            'exported_at' => now()->toIso8601String(),
            'projects' => $user->projects()->with('sections')->get()->map(fn ($project) => [
                'name' => $project->name,
                'color' => $project->color,
                'sections' => $project->sections->map(fn ($section) => [
                    'name' => $section->name,
                ])->values()->all(),
            ])->all(),
            'tags' => $user->tags->map(fn ($tag) => [
                'name' => $tag->name,
                'color' => $tag->color,
            ])->all(),
            'tasks' => $user->tasks()->with('tags', 'section', 'project')->get()->map(fn ($task) => [
                'title' => $task->title,
                'description' => $task->description,
                'project' => $task->project?->name,
                'section' => $task->section?->name,
                'due_date' => $task->due_date?->toDateString(),
                'priority' => $task->priority,
                'recurrence' => $task->recurrence,
                'recurrence_days' => $task->recurrence_days,
                'completed_at' => $task->completed_at?->toIso8601String(),
                'tags' => $task->tags->pluck('name')->all(),
            ])->all(),
        ];
    }

    public function import(User $user, array $backup): void
    {
        if (! isset($backup['tasks']) || ! is_array($backup['tasks'])) {
            throw ValidationException::withMessages([
                'backup' => 'Файл повреждён или не является резервной копией TodoApp.',
            ]);
        }

        DB::transaction(function () use ($user, $backup) {
            $user->tasks()->delete();
            $user->projects()->delete();
            $user->tags()->delete();

            $projects = [];
            foreach ($backup['projects'] ?? [] as $projectData) {
                $project = $user->projects()->create([
                    'name' => $projectData['name'] ?? 'Без названия',
                    'color' => $projectData['color'] ?? null,
                ]);

                $sections = [];
                foreach ($projectData['sections'] ?? [] as $sectionData) {
                    $sections[$sectionData['name']] = $project->sections()->create([
                        'name' => $sectionData['name'],
                    ])->id;
                }

                $projects[$project->name] = ['model' => $project, 'sections' => $sections];
            }

            $tags = [];
            foreach ($backup['tags'] ?? [] as $tagData) {
                $tags[$tagData['name']] = $user->tags()->create([
                    'name' => $tagData['name'],
                    'color' => $tagData['color'] ?? null,
                ])->id;
            }

            foreach ($backup['tasks'] as $taskData) {
                $project = isset($taskData['project'])
                    ? $projects[$taskData['project']]['model'] ?? null
                    : null;

                $sectionId = null;
                if ($project && isset($taskData['section'])) {
                    $sectionId = $projects[$project->name]['sections'][$taskData['section']] ?? null;
                }

                $task = $user->tasks()->create([
                    'project_id' => $project?->id,
                    'section_id' => $sectionId,
                    'title' => $taskData['title'] ?? 'Без названия',
                    'description' => $taskData['description'] ?? null,
                    'due_date' => $taskData['due_date'] ?? null,
                    'priority' => $taskData['priority'] ?? 4,
                    'recurrence' => $taskData['recurrence'] ?? null,
                    'recurrence_days' => $taskData['recurrence_days'] ?? null,
                    'completed_at' => $taskData['completed_at'] ?? null,
                ]);

                $tagIds = array_values(array_intersect(
                    $taskData['tags'] ?? [],
                    array_keys($tags)
                ));

                if (! empty($tagIds)) {
                    $task->tags()->sync(array_map(fn ($name) => $tags[$name], $tagIds));
                }
            }
        });
    }
}
