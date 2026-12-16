<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tag\StoreTagRequest;
use App\Http\Requests\Tag\UpdateTagRequest;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private TagService $tags) {}

    public function index(Request $request): View
    {
        return view('tags.index', [
            'tags' => $request->user()->tags()->withCount('tasks')->get(),
        ]);
    }

    public function show(Request $request, Tag $tag): View
    {
        $this->authorize('view', $tag);

        $tasks = $tag->tasks()
            ->active()
            ->where('user_id', $request->user()->id)
            ->with('project')
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->get();

        return view('tags.show', ['tag' => $tag, 'tasks' => $tasks]);
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        $this->tags->create($request->user(), $request->validated());

        return back()->with('success', 'Метка создана.');
    }

    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        $this->authorize('update', $tag);

        $this->tags->update($tag, $request->validated());

        return back()->with('success', 'Метка обновлена.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $this->authorize('delete', $tag);

        $this->tags->delete($tag);

        return redirect()->route('tags.index')->with('success', 'Метка удалена.');
    }
}
