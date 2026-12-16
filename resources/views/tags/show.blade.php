@extends('layouts.app')

@section('title', $tag->name . ' — TodoApp')

@section('content')
    @php($tagColor = config('todo.accents')[$tag->color]['color'] ?? 'var(--c-muted)')

    <div class="flex flex-wrap items-center gap-3 mb-6">
        <a href="{{ route('tags.index') }}" class="btn-ghost !p-2" title="К списку меток">
            @include('partials.icon', ['name' => 'arrow-left', 'class' => 'w-4 h-4'])
        </a>

        <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background: {{ $tagColor }}"></span>

        <h1 class="text-2xl font-medium">{{ $tag->name }}</h1>

        <span class="text-sm" style="color: var(--c-muted)">
            {{ $tasks->count() }} {{ \App\Support\PluralRu::pluralize($tasks->count(), 'активная задача', 'активные задачи', 'активных задач') }}
        </span>
    </div>

    <div class="space-y-2">
        @forelse($tasks as $task)
            @include('partials.task-item', ['task' => $task, 'showProject' => true])
        @empty
            <div class="card px-6 py-12 text-center">
                <p class="text-lg font-medium">Задач с этой меткой нет</p>
                <p class="text-sm mt-1" style="color: var(--c-muted)">
                    Добавьте метку «{{ $tag->name }}» к любой задаче — и она появится здесь.
                </p>

                <a href="{{ route('tags.index') }}" class="btn-outline mt-4">
                    @include('partials.icon', ['name' => 'arrow-left', 'class' => 'w-4 h-4'])
                    Вернуться к списку меток
                </a>
            </div>
        @endforelse
    </div>
@endsection
