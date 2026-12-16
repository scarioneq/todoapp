@extends('layouts.app')

@section('title', 'Анализ — TodoApp')

@section('content')
    @php
        $cards = [
            ['label' => 'Активные задачи', 'value' => $summary['active'], 'icon' => 'list'],
            ['label' => 'На сегодня', 'value' => $summary['today'], 'icon' => 'today'],
            ['label' => 'Предстоящие', 'value' => $summary['upcoming'], 'icon' => 'upcoming'],
            ['label' => 'Просроченные', 'value' => $summary['overdue'], 'icon' => 'flag'],
            ['label' => 'Выполнено всего', 'value' => $summary['completed_total'], 'icon' => 'check'],
        ];

        $counts = array_column($perDay, 'count');
        $maxPerDay = $counts ? max(1, max($counts)) : 1;
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-medium">Анализ</h1>
        <p class="text-sm mt-1" style="color: var(--c-muted)">
            Статистика по вашим задачам.
        </p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-8">
        @foreach($cards as $card)
            <div class="card p-4">
                <div class="flex items-center gap-2 text-xs mb-2" style="color: var(--c-muted)">
                    @include('partials.icon', ['name' => $card['icon'], 'class' => 'w-4 h-4'])
                    {{ $card['label'] }}
                </div>

                <p class="text-2xl font-medium accent-text">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="card p-5 mb-8">
        <h2 class="text-sm font-medium mb-4">Выполнено за последние 14 дней</h2>

        <div class="flex items-end gap-1.5 h-36">
            @foreach($perDay as $day)
                <div class="flex-1 flex flex-col items-center gap-1 h-full justify-end"
                     title="{{ $day['date']->format('d.m') }}: {{ $day['count'] }}">
                    <span class="text-[10px]" style="color: var(--c-muted)">{{ $day['count'] ?: '' }}</span>

                    <div class="w-full rounded-t accent-bg transition-all"
                         style="height: {{ max($day['count'] / $maxPerDay * 100, 3) }}%; min-height: 3px; opacity: {{ $day['count'] > 0 ? 1 : 0.25 }}"></div>

                    <span class="text-[10px]" style="color: var(--c-muted)">{{ $day['date']->format('d') }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card p-5">
        <h2 class="text-sm font-medium mb-3">Последние выполненные задачи</h2>

        <div class="divide-y" style="border-color: var(--c-line)">
            @forelse($completed as $task)
                <div class="py-2.5 flex items-center gap-3">
                    @include('partials.icon', ['name' => 'check', 'class' => 'w-4 h-4 shrink-0 accent-text'])

                    <div class="flex-1 min-w-0">
                        <p class="text-sm truncate">{{ $task->title }}</p>

                        @if($task->project)
                            <p class="text-xs" style="color: var(--c-muted)">в проекте «{{ $task->project->name }}»</p>
                        @endif
                    </div>

                    <span class="text-xs shrink-0" style="color: var(--c-muted)">
                        {{ $task->completed_at?->translatedFormat('d M, H:i') }}
                    </span>
                </div>
            @empty
                <p class="py-4 text-sm text-center" style="color: var(--c-muted)">
                    Выполненных задач пока нет. Отметьте первую задачу галочкой!
                </p>
            @endforelse
        </div>
    </div>
@endsection
