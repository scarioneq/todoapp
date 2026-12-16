<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;

class ProjectService
{
    public function create(User $user, array $data): Project
    {
        return Project::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'color' => $data['color'] ?? null,
            'position' => ((int) $user->projects()->max('position')) + 1,
        ]);
    }

    public function update(Project $project, array $data): Project
    {
        $project->update([
            'name' => $data['name'] ?? $project->name,
            'color' => $data['color'] ?? $project->color,
        ]);

        return $project;
    }

    public function delete(Project $project): void
    {
        $project->delete();
    }
}
