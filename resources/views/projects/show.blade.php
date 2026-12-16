@extends('layouts.app')

@section('title', $project->name . ' — TodoApp')

@section('content')
    @php
        $groupedTasks = $tasks->groupBy(fn ($task) => $task->section_id);
        $noSectionTasks = $tasks->whereNull('section_id');
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-medium">{{ $project->name }}</h1>

        @if($project->description)
            <p class="text-sm mt-1" style="color: var(--c-muted)">{{ $project->description }}</p>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-2 mb-4">
        <button data-open-task-modal class="btn-accent" data-project-id="{{ $project->id }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
            </svg>
            Задача
        </button>

        <button data-open-project-modal class="btn-outline" data-mode="create-section" data-project-id="{{ $project->id }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
            </svg>
            Категория
        </button>

        <div class="ml-auto flex items-center gap-1">
            <form method="GET" action="{{ route('projects.show', $project) }}" class="relative hidden sm:block">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 pointer-events-none"
                     style="color: var(--c-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5" stroke-linecap="round"/>
                </svg>

                <input type="text" name="q" value="{{ $query }}" aria-label="Поиск"
                       class="input !pl-9 !py-1.5 w-44 text-xs" data-live-search>
            </form>

            <a href="{{ route('projects.show', ['project' => $project, 'view' => 'list']) }}"
               class="btn-ghost !p-2 {{ $view === 'list' ? 'active-nav' : '' }}" title="Режим списка">
                @include('partials.icon', ['name' => 'list', 'class' => 'w-4 h-4'])
            </a>

            <a href="{{ $view === 'kanban'
                    ? route('projects.show', ['project' => $project, 'view' => 'list'])
                    : route('projects.show', ['project' => $project, 'view' => 'kanban']) }}"
               class="btn-ghost !p-2 {{ $view === 'kanban' ? 'active-nav' : '' }}"
               title="{{ $view === 'kanban' ? 'Вернуться к списку' : 'Режим канбана' }}">
                @include('partials.icon', ['name' => 'kanban', 'class' => 'w-4 h-4'])
            </a>

            <button data-open-project-modal class="btn-ghost !p-2" data-mode="edit-project"
                    data-project-id="{{ $project->id }}" data-project='@json($project)' title="Настройки проекта">
                @include('partials.icon', ['name' => 'settings', 'class' => 'w-4 h-4'])
            </button>

            <button data-open-project-modal class="btn-ghost !p-2 text-red-500" data-mode="delete-project"
                    data-project-id="{{ $project->id }}" data-project-name="{{ $project->name }}"
                    title="Удалить проект">
                @include('partials.icon', ['name' => 'trash', 'class' => 'w-4 h-4'])
            </button>
        </div>
    </div>

    <p data-search-empty class="hidden text-sm text-center py-6" style="color: var(--c-muted)">
        Ничего не найдено. Попробуйте изменить запрос.
    </p>

    @if($view === 'kanban' && $query === '')

        <div class="flex gap-3 overflow-x-auto pb-2 -mx-4 px-4 md:mx-0 md:px-0">
            @foreach($sections as $section)
                @php($sectionTasks = ($groupedTasks[$section->id] ?? collect()))

                <div class="w-72 shrink-0">
                    <div class="flex items-center gap-1 px-1 pb-2">
                        <h3 class="text-sm font-medium truncate">{{ $section->name }}</h3>
                        <span class="text-xs" style="color: var(--c-muted)">({{ $sectionTasks->count() }})</span>

                        <button data-open-project-modal class="btn-ghost !p-1 shrink-0" data-mode="edit-section"
                                data-section-id="{{ $section->id }}" data-project-id="{{ $project->id }}"
                                data-section-name="{{ $section->name }}" data-sort="{{ $section->sort_order }}"
                                title="Переименовать категорию">
                            @include('partials.icon', ['name' => 'edit', 'class' => 'w-3.5 h-3.5'])
                        </button>

                        <div class="ml-auto flex items-center">
                            <button data-open-project-modal class="btn-ghost !p-1" data-mode="edit-section"
                                    data-section-id="{{ $section->id }}" data-project-id="{{ $project->id }}"
                                    data-section-name="{{ $section->name }}" data-sort="{{ $section->sort_order }}"
                                    title="Настройки категории">
                                @include('partials.icon', ['name' => 'settings', 'class' => 'w-3.5 h-3.5'])
                            </button>

                            <button data-open-project-modal class="btn-ghost !p-1 text-red-500" data-mode="delete-section"
                                    data-section-id="{{ $section->id }}" data-section-name="{{ $section->name }}"
                                    title="Удалить категорию">
                                @include('partials.icon', ['name' => 'trash', 'class' => 'w-3.5 h-3.5'])
                            </button>
                        </div>
                    </div>

                    <div data-kanban-col="{{ $section->id }}" class="kanban-col space-y-2 p-2">
                        @foreach($sectionTasks as $task)
                            @include('partials.kanban-card', ['task' => $task])
                        @endforeach

                        <button data-open-task-modal class="btn-ghost w-full text-xs !py-1.5"
                                data-project-id="{{ $project->id }}" data-section-id="{{ $section->id }}">
                            + Задача
                        </button>
                    </div>
                </div>
            @endforeach

            <div data-nosection-block class="w-72 shrink-0">
                <div class="flex items-center gap-1 px-1 pb-2">
                    <h3 class="text-sm font-medium truncate" style="color: var(--c-muted)">
                        Без категории
                        <span class="font-normal">({{ $noSectionTasks->count() }})</span>
                    </h3>


                </div>

                <div data-kanban-col="" class="kanban-col space-y-2 p-2">
                    @foreach($noSectionTasks as $task)
                        @include('partials.kanban-card', ['task' => $task])
                    @endforeach

                    <button data-open-task-modal class="btn-ghost w-full text-xs !py-1.5" data-project-id="{{ $project->id }}">
                        + Задача
                    </button>
                </div>
            </div>
        </div>
    @elseif($query !== '')

        <div class="space-y-2">
            @forelse($tasks as $task)
                @include('partials.task-item', ['task' => $task])
            @empty
                <p class="text-sm text-center py-6" style="color: var(--c-muted)">Задач не найдено.</p>
            @endforelse
        </div>
    @else

        @foreach($sections as $section)
            @php($sectionTasks = ($groupedTasks[$section->id] ?? collect()))

            <div class="mb-5">
                <div class="flex items-center gap-2 mb-2 px-1">
                    <h2 class="text-sm font-medium">{{ $section->name }}</h2>
                    <span class="text-xs" style="color: var(--c-muted)">({{ $sectionTasks->count() }})</span>

                    <button data-open-project-modal class="btn-ghost !p-1" data-mode="edit-section"
                            data-section-id="{{ $section->id }}" data-project-id="{{ $project->id }}"
                            data-section-name="{{ $section->name }}" data-sort="{{ $section->sort_order }}"
                            title="Переименовать категорию">
                        @include('partials.icon', ['name' => 'edit', 'class' => 'w-3.5 h-3.5'])
                    </button>

                    <div class="ml-auto flex items-center">
                        <button data-open-project-modal class="btn-ghost !p-1" data-mode="edit-section"
                                data-section-id="{{ $section->id }}" data-project-id="{{ $project->id }}"
                                data-section-name="{{ $section->name }}" data-sort="{{ $section->sort_order }}"
                                title="Настройки категории">
                            @include('partials.icon', ['name' => 'settings', 'class' => 'w-3.5 h-3.5'])
                        </button>

                        <button data-open-project-modal class="btn-ghost !p-1 text-red-500" data-mode="delete-section"
                                data-section-id="{{ $section->id }}" data-section-name="{{ $section->name }}"
                                title="Удалить категорию">
                            @include('partials.icon', ['name' => 'trash', 'class' => 'w-3.5 h-3.5'])
                        </button>
                    </div>
                </div>

                <div class="space-y-2">
                    @forelse($sectionTasks as $task)
                        @include('partials.task-item', ['task' => $task])
                    @empty
                        <p class="text-xs px-1 py-2" style="color: var(--c-muted)">Пусто</p>
                    @endforelse

                    <button data-open-task-modal class="btn-ghost text-xs !py-1.5"
                            data-project-id="{{ $project->id }}" data-section-id="{{ $section->id }}">
                        + Задача
                    </button>
                </div>
            </div>
        @endforeach

        <div data-nosection-block class="mb-5">
            <div class="flex items-center gap-2 mb-2 px-1">
                <h2 class="text-sm font-medium" style="color: var(--c-muted)">Без категории</h2>
                <span class="text-xs" style="color: var(--c-muted)">({{ $noSectionTasks->count() }})</span>


            </div>

            <div class="space-y-2">
                @forelse($noSectionTasks as $task)
                    @include('partials.task-item', ['task' => $task])
                @empty
                    <p class="text-xs px-1 py-2" style="color: var(--c-muted)">Пусто</p>
                @endforelse

                <button data-open-task-modal class="btn-ghost text-xs !py-1.5" data-project-id="{{ $project->id }}">
                    + Задача
                </button>
            </div>
        </div>
    @endif
@endsection
