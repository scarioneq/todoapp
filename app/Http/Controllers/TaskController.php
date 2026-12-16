<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private TaskService $tasks) {}

    public function inbox(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $tasks = $query !== ''
            ? $this->tasks->search($request->user(), $query, null)
            : $request->user()->tasks()
                ->whereNull('project_id')
                ->active()
                ->orderBy('position')
                ->with('tags', 'project')
                ->get();

        $completed = $request->user()->tasks()
            ->whereNull('project_id')
            ->completed()
            ->limit(20)
            ->with('tags', 'project')
            ->get();

        return view('tasks.inbox', ['tasks' => $tasks, 'completed' => $completed, 'query' => $query]);
    }

    public function today(Request $request): View
    {
        $isOverdueTab = $request->query('tab') === 'overdue';

        $overdueCount = $request->user()->tasks()
            ->active()
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->count();

        $tasks = $isOverdueTab
            ? $request->user()->tasks()
                ->active()
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', today())
                ->orderBy('due_date')
                ->with('tags', 'project', 'section')
                ->get()
            : $request->user()->tasks()
                ->active()
                ->dueToday()
                ->orderBy('priority')
                ->with('tags', 'project', 'section')
                ->get();

        return view('tasks.today', [
            'tasks' => $tasks,
            'tab' => $isOverdueTab ? 'overdue' : 'today',
            'overdueCount' => $overdueCount,
        ]);
    }

    public function upcoming(Request $request): View
    {
        $tasks = $request->user()->tasks()
            ->active()
            ->upcoming()
            ->with('tags', 'project')
            ->get()
            ->groupBy(fn (Task $task) => $task->due_date->toDateString());

        return view('tasks.upcoming', ['groups' => $tasks]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['tags'] = $request->input('tags', []);

        $this->tasks->create($request->user(), $data);

        return back()->with('success', 'Задача добавлена.');
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $data = $request->validated();
        $data['tags'] = $request->input('tags', []);

        $this->tasks->update($task, $data);

        return back()->with('success', 'Задача обновлена.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $this->tasks->delete($task);

        return back()->with('success', 'Задача удалена.');
    }

    public function complete(Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $this->tasks->complete($task);

        return back()->with('success', 'Задача выполнена.');
    }

    public function uncomplete(Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $this->tasks->uncomplete($task);

        return back();
    }

    public function move(Request $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'section_id' => ['nullable', 'integer'],
            'index' => ['required', 'integer', 'min:0'],
        ]);

        $this->tasks->move($task, $data['section_id'], $data['index']);

        return response()->json(['ok' => true]);
    }
}
