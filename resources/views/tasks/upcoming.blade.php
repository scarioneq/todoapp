@extends('layouts.app')

@section('title', 'Предстоящие — TodoApp')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-medium">Предстоящие</h1>
        <p class="text-sm mt-1" style="color: var(--c-muted)">
            Задачи с установленным сроком, начиная с сегодняшнего дня.
        </p>
    </div>

    @forelse($groups as $date => $dayTasks)
        <div class="mb-6">
            <h2 class="text-sm font-medium uppercase tracking-wide mb-2" style="color: var(--c-muted)">
                {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('j F, l') }}
            </h2>

            <div class="space-y-2">
                @foreach($dayTasks as $task)
                    @include('partials.task-item', ['task' => $task, 'showProject' => true])
                @endforeach
            </div>
        </div>
    @empty
        <div class="card px-6 py-12 text-center">
            <p class="text-lg font-medium">Предстоящих задач нет</p>
            <p class="text-sm mt-1" style="color: var(--c-muted)">
                Поставьте задачам срок — и они появятся здесь.
            </p>

            <button data-task-create class="btn-accent mt-4">Добавить задачу</button>
        </div>
    @endforelse
@endsection
