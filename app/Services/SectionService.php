<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Section;

class SectionService
{
    public function create(Project $project, array $data): Section
    {
        return $project->sections()->create([
            'name' => $data['name'],
            'position' => ((int) $project->sections()->max('position')) + 1,
        ]);
    }

    public function update(Section $section, array $data): Section
    {
        $section->update(['name' => $data['name'] ?? $section->name]);

        return $section;
    }

    public function delete(Section $section): void
    {

        $section->delete();
    }
}
