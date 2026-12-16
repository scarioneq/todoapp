<?php

namespace App\Http\Controllers;

use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use App\Services\TaskService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private ProjectService $projects,
        private TaskService $tasks,
    ) {}

    public function show(Request $request, Project $project): View
    {
        $this->authorize('view', $project);

        $view = $request->query('view', 'list');
        $query = trim((string) $request->query('q', ''));

        if ($query !== '') {
            $tasks = $this->tasks->search($request->user(), $query, $project);
            $sections = collect();
        } else {
            $project->load(['sections' => fn ($q) => $q->orderBy('position')]);
            $tasks = $project->tasks()
                ->active()
                ->orderBy('position')
                ->with('tags', 'section')
                ->get();
            $sections = $project->sections;
        }

        return view('projects.show', [
            'project' => $project,
            'view' => $view,
            'query' => $query,
            'tasks' => $tasks,
            'sections' => $sections,
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $user = $request->user();

        $limit = $user->hasVerifiedEmail() ? 20 : 5;

        if ($user->projects()->count() >= $limit) {
            return back()->withErrors(['projects' => $user->hasVerifiedEmail()
                ? 'Достигнут лимит в 20 проектов. Удалите лишний проект.'
                : 'Для неподтверждённой почты действует лимит в 5 проектов. Подтвердите почту, чтобы открыть лимит в 20 проектов.']);
        }

        $project = $this->projects->create($user, $request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Проект создан.');
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $this->projects->update($project, $request->validated());

        return back()->with('success', 'Проект обновлён.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $this->projects->delete($project);

        return redirect()->route('tasks.inbox')->with('success', 'Проект удалён.');
    }
}
