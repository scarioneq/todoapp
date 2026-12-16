<?php

namespace App\Http\Controllers;

use App\Http\Requests\Section\StoreSectionRequest;
use App\Http\Requests\Section\UpdateSectionRequest;
use App\Models\Project;
use App\Models\Section;
use App\Services\SectionService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;

class SectionController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private SectionService $sections) {}

    public function store(StoreSectionRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $this->sections->create($project, $request->validated());

        return back()->with('success', 'Категория добавлена.');
    }

    public function update(UpdateSectionRequest $request, Section $section): RedirectResponse
    {
        $this->authorize('update', $section->project);

        $this->sections->update($section, $request->validated());

        return back()->with('success', 'Категория переименована.');
    }

    public function destroy(Section $section): RedirectResponse
    {
        $this->authorize('delete', $section->project);

        $this->sections->delete($section);

        return back()->with('success', 'Категория удалена, задачи остались в проекте.');
    }
}
