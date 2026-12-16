@extends('layouts.guest')

@section('title', 'Восстановление пароля — TodoApp')

@section('content')
    <div class="card p-6 md:p-8">
        <h1 class="text-xl font-medium mb-1">Забыли пароль?</h1>
        <p class="text-sm mb-6" style="color: var(--c-muted)">
            Укажите email — отправим ссылку для сброса пароля.
        </p>

        @if(session('status'))
            <div class="mb-4 rounded-lg px-4 py-3 text-sm accent-soft-bg accent-text">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="input" placeholder="you@example.com">
            </label>

            <button type="submit" class="btn-accent w-full">Отправить ссылку</button>
        </form>

        <p class="text-sm text-center mt-6" style="color: var(--c-muted)">
            Вспомнили пароль?
            <a href="{{ route('login') }}" class="accent-text hover:underline">Войти</a>
        </p>
    </div>

    <p class="text-xs text-center mt-4" style="color: var(--c-muted)">
        В режиме разработки письмо с ссылкой пишется в файл логов (storage/logs/laravel.log).
    </p>
@endsection
