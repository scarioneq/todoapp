@extends('layouts.guest')

@section('title', 'Сброс пароля — TodoApp')

@section('content')
    <div class="card p-6 md:p-8">
        <h1 class="text-xl font-medium mb-1">Новый пароль</h1>
        <p class="text-sm mb-6" style="color: var(--c-muted)">
            Придумайте новый пароль для входа.
        </p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Новый пароль</span>
                <input type="password" name="password" required autofocus class="input"
                       placeholder="Минимум 8 символов" autocomplete="new-password">
            </label>

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Повторите пароль</span>
                <input type="password" name="password_confirmation" required class="input"
                       placeholder="Ещё раз" autocomplete="new-password">
            </label>

            <button type="submit" class="btn-accent w-full">Сохранить пароль</button>
        </form>
    </div>
@endsection
