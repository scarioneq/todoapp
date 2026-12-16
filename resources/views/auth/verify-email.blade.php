@extends('layouts.app')

@section('title', 'Подтверждение почты — TodoApp')

@section('content')
    <div class="max-w-lg mx-auto card p-8 text-center space-y-4">
        @if(auth()->user()->hasVerifiedEmail())
            @include('partials.icon', ['name' => 'check-circle', 'class' => 'w-8 h-8 mx-auto', 'style' => 'color: var(--c-accent)'])

            <h1 class="text-2xl font-medium">Почта подтверждена</h1>

            <p class="text-sm" style="color: var(--c-muted)">
                Адрес {{ auth()->user()->email }} подтверждён. Вам доступен лимит в 20 проектов.
            </p>
        @else
            @include('partials.icon', ['name' => 'mail', 'class' => 'w-8 h-8 mx-auto', 'style' => 'color: var(--c-accent)'])

            <h1 class="text-2xl font-medium">Подтвердите почту</h1>

            <p class="text-sm" style="color: var(--c-muted)">
                Мы отправили ссылку для подтверждения на <strong>{{ auth()->user()->email }}</strong>.
                Перейдите по ней, чтобы подтвердить адрес. До подтверждения действует лимит в 5 проектов,
                после подтверждения — 20.
            </p>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <button type="submit" class="btn-accent">Отправить письмо ещё раз</button>
            </form>
        @endif
    </div>
@endsection
