@extends('layouts.app')

@section('title', 'Настройки — TodoApp')

@section('content')
    @php($user = auth()->user())

    <div class="mb-6">
        <h1 class="text-2xl font-medium">Настройки</h1>
        <p class="text-sm mt-1" style="color: var(--c-muted)">
            Тема, акцентный цвет и уведомления. Экспорт и импорт данных — в профиле.
        </p>
    </div>

    <form method="POST" action="{{ route('settings.general.update') }}" class="card p-5 mb-6 space-y-5">
        @csrf
        @method('PUT')

        <h2 class="text-sm font-medium">Оформление</h2>

        <div>
            <span class="block text-xs mb-2" style="color: var(--c-muted)">Тема</span>

            <div class="grid grid-cols-2 gap-3 max-w-sm">
                <label class="theme-option">
                    <input type="radio" name="theme" value="light" {{ $user->theme === 'light' ? 'checked' : '' }}>
                    <span class="block text-sm font-medium">Светлая</span>
                    <span class="block text-xs" style="color: var(--c-muted)">Светлый фон, тёмный текст</span>
                </label>

                <label class="theme-option">
                    <input type="radio" name="theme" value="dark" {{ $user->theme === 'dark' ? 'checked' : '' }}>
                    <span class="block text-sm font-medium">Тёмная</span>
                    <span class="block text-xs" style="color: var(--c-muted)">Тёмный фон, светлый текст</span>
                </label>
            </div>
        </div>

        <div>
            <span class="block text-xs mb-2" style="color: var(--c-muted)">Акцентный цвет</span>

            <div class="flex flex-wrap gap-2.5">
                @foreach(config('todo.accents') as $key => $accent)
                    <label class="color-swatch" title="{{ $accent['label'] ?? $key }}">
                        <input type="radio" name="accent_color" value="{{ $key }}" {{ $user->accent_color === $key ? 'checked' : '' }}>
                        <span style="background: {{ $accent['color'] }}"></span>
                    </label>
                @endforeach
            </div>
        </div>

        <label class="flex items-center gap-3 cursor-pointer">

            <input type="hidden" name="notifications_enabled" value="0">

            <input type="checkbox" name="notifications_enabled" value="1"
                   style="accent-color: var(--c-accent)" class="w-4 h-4 rounded"
                   {{ $user->notifications_enabled ? 'checked' : '' }}>

            <span>
                <span class="block text-sm font-medium">Уведомления</span>
                <span class="block text-xs" style="color: var(--c-muted)">Показывать напоминания о задачах со сроком сегодня</span>
            </span>
        </label>

        <div class="flex justify-end pt-1">
            <button type="submit" class="btn-accent">Сохранить</button>
        </div>
    </form>

@endsection
