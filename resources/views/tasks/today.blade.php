@extends('layouts.app')

@section('title', 'Сегодня — TodoApp')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl font-medium">Сегодня</h1>
            <p class="text-sm mt-1" style="color: var(--c-muted)">
                {{ $tab === 'overdue'
                    ? 'Задачи, которые стоит закрыть как можно скорее.'
                    : 'То, что нужно сделать сегодня.' }}
            </p>
        </div>

        <div class="flex p-1 rounded-lg gap-1 shrink-0" style="background: var(--c-surface-2)">
            <a href="{{ route('tasks.today') }}"
               class="px-3.5 py-1.5 rounded-md text-xs font-medium transition-all {{ $tab === 'today' ? 'shadow-sm' : 'opacity-60 hover:opacity-100' }}"
               style="{{ $tab === 'today' ? 'background: var(--c-surface)' : '' }}">
                На сегодня
            </a>

            <a href="{{ route('tasks.today', ['tab' => 'overdue']) }}"
               class="px-3.5 py-1.5 rounded-md text-xs font-medium transition-all {{ $tab === 'overdue' ? 'shadow-sm' : 'opacity-60 hover:opacity-100' }}"
               style="{{ $tab === 'overdue' ? 'background: var(--c-surface)' : '' }}">
                Просрочено @if($overdueCount > 0) · {{ $overdueCount }} @endif
            </a>
        </div>
    </div>

    @if($tasks->isEmpty())
        <div class="card p-8 text-center">
            <p class="text-sm" style="color: var(--c-muted)">
                {{ $tab === 'overdue'
                    ? 'Просроченных задач нет — отличная новость!'
                    : 'На сегодня задач нет. Можно отдыхать или спланировать новые.' }}
            </p>
        </div>
    @else
        <div class="card divide-y" style="--c-line: var(--c-line)">
            @foreach($tasks as $task)
                @include('partials.task-item', ['task' => $task])
            @endforeach
        </div>
    @endif
@endsection
