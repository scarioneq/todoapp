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

<div data-task="{{ $taskData }}"
     data-search-text="{{ mb_strtolower($task->title . ' ' . ($task->description ?? '')) }}"
     class="card card-hover flex items-start gap-3 px-4 py-3 cursor-pointer transition-colors">
    <form method="POST" action="{{ route('tasks.complete', $task) }}" data-task-complete class="pt-0.5 shrink-0">
        @csrf
        <button type="submit" class="task-check" title="Отметить выполненной" aria-label="Отметить выполненной"></button>
    </form>

    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium break-words">{{ $task->title }}</p>

        @if($task->description)
            <p class="text-xs mt-0.5 line-clamp-2" style="color: var(--c-muted)">{{ $task->description }}</p>
        @endif

        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1.5 text-xs" style="color: var(--c-muted)">
            @if($showProject ?? false)
                @if($task->project)
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full shrink-0"
                              style="background: {{ config('todo.accents')[$task->project->color]['color'] ?? 'var(--c-muted)' }}"></span>
                        {{ $task->project->name }}
                    </span>
                @endif
            @endif

            @if($task->due_date)
                <span class="inline-flex items-center gap-1 {{ $task->due_date->isPast() ? 'text-red-500 font-medium' : '' }}">
                    @include('partials.icon', ['name' => 'today', 'class' => 'w-3.5 h-3.5'])
                    {{ $task->due_date->translatedFormat('j M') }}
                </span>
            @endif

            @if($task->isRecurring())
                <span class="inline-flex items-center gap-1">
                    @include('partials.icon', ['name' => 'repeat', 'class' => 'w-3.5 h-3.5'])
                    {{ config('todo.recurrences')[$task->recurrence] ?? $task->recurrence }}
                </span>
            @endif

            @foreach($task->tags as $tag)
                <span class="rounded-full px-2 py-0.5 accent-soft-bg"
                      style="color: {{ config('todo.accents')[$tag->color]['color'] ?? 'var(--c-muted)' }}">
                    {{ $tag->name }}
                </span>
            @endforeach
        </div>
    </div>

    @if($task->priority < 4)
        <span class="priority-{{ $task->priority }} shrink-0 pt-0.5"
              title="{{ config('todo.priorities')[$task->priority]['label'] ?? '' }}">
            @include('partials.icon', ['name' => 'flag', 'class' => 'w-4 h-4'])
        </span>
    @endif
</div>
