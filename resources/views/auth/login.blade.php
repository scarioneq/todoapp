@extends('layouts.guest')

@section('title', 'Вход — TodoApp')

@section('content')
    <div class="card p-6 md:p-8">
        <h1 class="text-xl font-medium mb-1">С возвращением!</h1>
        <p class="text-sm mb-6" style="color: var(--c-muted)">
            Войдите, чтобы продолжить работу с задачами.
        </p>

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="input" placeholder="you@example.com">
            </label>

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Пароль</span>
                <input type="password" name="password" required class="input"
                       placeholder="Введите пароль" autocomplete="current-password">
            </label>

            <div class="flex items-center justify-between gap-3">
                <label class="flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="remember" value="1" style="accent-color: var(--c-accent)"
                           class="w-4 h-4 rounded">
                    Запомнить меня
                </label>

                <a href="{{ route('password.request') }}" class="text-sm accent-text hover:underline">
                    Забыли пароль?
                </a>
            </div>

            <button type="submit" class="btn-accent w-full">Войти</button>
        </form>

        <p class="text-sm text-center mt-6" style="color: var(--c-muted)">
            Нет аккаунта?
            <a href="{{ route('register') }}" class="accent-text hover:underline">Зарегистрироваться</a>
        </p>
    </div>

    <p class="text-xs text-center mt-4" style="color: var(--c-muted)">
        Демо-доступ: test@example.com
    </p>
@endsection
