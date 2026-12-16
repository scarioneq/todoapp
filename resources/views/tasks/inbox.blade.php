@extends('layouts.app')

@section('title', 'Входящие — TodoApp')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-medium">Входящие</h1>
            <p class="text-sm mt-1" style="color: var(--c-muted)">
                Задачи без проекта. Разложите их по проектам, когда появится время.
            </p>
        </div>

        <button data-task-create class="btn-accent">
            @include('partials.icon', ['name' => 'plus', 'class' => 'w-4 h-4'])
            Добавить
        </button>
    </div>

    @if($tasks->isNotEmpty())
        <form method="GET" action="{{ route('tasks.inbox') }}" class="relative mb-4">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color: var(--c-muted)">
                @include('partials.icon', ['name' => 'search', 'class' => 'w-4 h-4'])
            </span>
            <input type="text" name="q" value="{{ $query }}" placeholder="Поиск по входящим..." class="input !pl-9" data-live-search>
        </form>
    @endif

    <p data-search-empty class="hidden text-sm text-center py-6" style="color: var(--c-muted)">
        Ничего не найдено. Попробуйте изменить запрос.
    </p>

    <div class="space-y-2">
        @forelse($tasks as $task)
            @include('partials.task-item', ['task' => $task, 'showProject' => true])
        @empty
            <div class="card px-6 py-12 text-center">
                <p class="text-lg font-medium">
                    {{ $query !== '' ? 'Ничего не найдено' : 'Здесь пока пусто' }}
                </p>
                <p class="text-sm mt-1" style="color: var(--c-muted)">
                    @if($query !== '')
                        По запросу «{{ $query }}» задач во Входящих нет.
                    @else
                        Добавьте первую задачу — она появится во Входящих.
                    @endif
                </p>

                @if($query === '')
                    <button data-task-create class="btn-accent mt-4">Добавить задачу</button>
                @endif
            </div>
        @endforelse
    </div>

    @if($completed->isNotEmpty())
        <details class="mt-8">
            <summary class="cursor-pointer text-sm font-medium select-none" style="color: var(--c-muted)">
                Выполненные ({{ $completed->count() }})
            </summary>

            <div class="space-y-2 mt-3 opacity-75">
                @foreach($completed as $task)
                    <div class="card flex items-start gap-3 px-4 py-3">
                        <form method="POST" action="{{ route('tasks.uncomplete', $task) }}" class="pt-0.5 shrink-0">
                            @csrf
                            <button type="submit" class="task-check task-check-done"
                                    title="Вернуть в работу" aria-label="Вернуть в работу"></button>
                        </form>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium break-words line-through" style="color: var(--c-muted)">
                                {{ $task->title }}
                            </p>
                            @if($task->completed_at)
                                <p class="text-xs mt-0.5" style="color: var(--c-muted)">
                                    Выполнена {{ $task->completed_at->translatedFormat('j M, H:i') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </details>
    @endif
@endsection
