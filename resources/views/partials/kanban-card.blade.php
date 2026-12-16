@php
    $taskData = json_encode([
        'id' => $task->id,
        'title' => $task->title,
        'description' => $task->description,
        'project_id' => $task->project_id,
        'section_id' => $task->section_id,
        'due_date' => $task->due_date?->toDateString(),
        'priority' => $task->priority,
        'recurrence' => $task->recurrence,
        'recurrence_days' => $task->recurrence_days ?? [],
        'tags' => $task->tags->pluck('id')->all(),
        'updateUrl' => route('tasks.update', $task),
    ], JSON_UNESCAPED_UNICODE);
@endphp

<div data-task-id="{{ $task->id }}" data-task="{{ $taskData }}"
     data-search-text="{{ mb_strtolower($task->title . ' ' . ($task->description ?? '')) }}"
     class="kanban-card flex items-start gap-2.5">
    <form method="POST" action="{{ route('tasks.complete', $task) }}" data-task-complete class="pt-0.5 shrink-0">
        @csrf
        <button type="submit" class="task-check" title="Отметить выполненной" aria-label="Отметить выполненной"></button>
    </form>

    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium break-words">{{ $task->title }}</p>

        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 mt-1.5 text-[11px]" style="color: var(--c-muted)">
            @if($task->due_date)
                <span class="inline-flex items-center gap-1 {{ $task->due_date->isPast() ? 'text-red-500 font-medium' : '' }}">
                    @include('partials.icon', ['name' => 'today', 'class' => 'w-3 h-3'])
                    {{ $task->due_date->translatedFormat('j M') }}
                </span>
            @endif

            @if($task->isRecurring())
                @include('partials.icon', ['name' => 'repeat', 'class' => 'w-3 h-3'])
            @endif

            @foreach($task->tags as $tag)
                <span class="accent-soft-bg rounded-full px-1.5 py-0.5"
                      style="color: {{ config('todo.accents')[$tag->color]['color'] ?? 'var(--c-muted)' }}">
                    {{ $tag->name }}
                </span>
            @endforeach
        </div>
    </div>

    @if($task->priority < 4)
        <span class="priority-{{ $task->priority }} shrink-0">
            @include('partials.icon', ['name' => 'flag', 'class' => 'w-3.5 h-3.5'])
        </span>
    @endif
</div>
