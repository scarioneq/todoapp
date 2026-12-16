@extends('layouts.guest')

@section('title', 'Регистрация — TodoApp')

@section('content')
    <div class="card p-6 md:p-8">
        <h1 class="text-xl font-medium mb-1">Создать аккаунт</h1>
        <p class="text-sm mb-6" style="color: var(--c-muted)">
            Регистрация занимает меньше минуты.
        </p>

        <form method="POST" action="{{ route('register.attempt') }}" class="space-y-4">
            @csrf

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Имя</span>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus maxlength="255"
                       class="input" placeholder="Как к вам обращаться?">
            </label>

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="input" placeholder="you@example.com">
            </label>

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Пароль</span>
                <input type="password" name="password" required class="input"
                       placeholder="Минимум 8 символов" autocomplete="new-password">
            </label>

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Повторите пароль</span>
                <input type="password" name="password_confirmation" required class="input"
                       placeholder="Ещё раз" autocomplete="new-password">
            </label>

            <button type="submit" class="btn-accent w-full">Зарегистрироваться</button>
        </form>

        <p class="text-sm text-center mt-6" style="color: var(--c-muted)">
            Уже есть аккаунт?
            <a href="{{ route('login') }}" class="accent-text hover:underline">Войти</a>
        </p>
    </div>
@endsection
