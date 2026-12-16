@extends('layouts.app')

@section('title', 'Профиль — TodoApp')

@section('content')
    @php($user = auth()->user())

    <div class="mb-6">
        <h1 class="text-2xl font-medium">Профиль</h1>
        <p class="text-sm mt-1" style="color: var(--c-muted)">
            Личные данные, пароль и аккаунт.
        </p>
    </div>

    <a href="{{ route('settings.general') }}"
       class="card card-hover p-4 mb-6 flex items-center gap-3 text-sm">
        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg accent-soft-bg accent-text shrink-0">
            @include('partials.icon', ['name' => 'sun', 'class' => 'w-4 h-4'])
        </span>

        <span class="flex-1">Оформление: светлая и тёмная тема, акцентный цвет</span>

        @include('partials.icon', ['name' => 'settings', 'class' => 'w-4 h-4 shrink-0 opacity-60'])
    </a>

    <form method="POST" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data"
          class="card p-5 mb-6 space-y-4">
        @csrf
        @method('PUT')

        <h2 class="text-sm font-medium">Личные данные</h2>

        <div class="flex items-center gap-4">
            @if($user->avatar)
                <img src="{{ Storage::url($user->avatar) }}" alt="Аватар" class="w-16 h-16 rounded-full object-cover shrink-0">
            @else
                <span class="w-16 h-16 rounded-full shrink-0 flex items-center justify-center text-xl font-medium accent-soft-bg accent-text">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
            @endif

            <label class="block flex-1">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Аватар (JPEG, PNG, до 2 МБ)</span>
                <input type="file" name="avatar" accept="image/*" class="input !py-1.5 text-xs">
            </label>
        </div>

        <label class="block">
            <span class="block text-xs mb-1" style="color: var(--c-muted)">Имя</span>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" class="input">
        </label>

        <label class="block">
            <span class="block text-xs mb-1" style="color: var(--c-muted)">Email</span>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="input">
        </label>

        <div class="flex justify-end">
            <button type="submit" class="btn-accent">Сохранить</button>
        </div>
    </form>

    <form method="POST" action="{{ route('settings.password.update') }}" class="card p-5 mb-6 space-y-4">
        @csrf
        @method('PUT')

        <h2 class="text-sm font-medium">Смена пароля</h2>

        <label class="block">
            <span class="block text-xs mb-1" style="color: var(--c-muted)">Текущий пароль</span>
            <input type="password" name="current_password" class="input" autocomplete="current-password">
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Новый пароль</span>
                <input type="password" name="password" class="input" autocomplete="new-password">
            </label>

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Повторите новый пароль</span>
                <input type="password" name="password_confirmation" class="input" autocomplete="new-password">
            </label>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-accent">Изменить пароль</button>
        </div>
    </form>

    <div class="card p-5 mb-6 space-y-4">
        <div>
            <h2 class="text-sm font-medium">Экспорт и импорт данных</h2>
            <p class="text-xs mt-1" style="color: var(--c-muted)">
                Экспортируйте все свои проекты, категории, задачи и метки в файл JSON.
                Импорт заменяет текущие данные — будьте осторожны.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('settings.backup.export') }}" class="btn-outline flex-1 justify-center">
                @include('partials.icon', ['name' => 'download', 'class' => 'w-4 h-4'])
                Экспорт в JSON
            </a>

            <form method="POST" action="{{ route('settings.backup.import') }}" enctype="multipart/form-data"
                  class="flex-1 flex gap-2">
                @csrf

                <input type="file" name="backup" accept=".json,application/json" required
                       class="input flex-1 !py-1.5 text-xs file:mr-2 file:text-inherit">

                <button type="submit" class="btn-accent shrink-0"
                        onclick="return confirm('Импорт заменит все текущие данные. Продолжить?')">
                    @include('partials.icon', ['name' => 'upload', 'class' => 'w-4 h-4'])
                    Импорт
                </button>
            </form>
        </div>
    </div>

    <div class="card p-5 space-y-3" style="border-color: #fca5a5">
        <h2 class="text-sm font-medium text-red-500">Удаление аккаунта</h2>

        <p class="text-xs" style="color: var(--c-muted)">
            Удаление аккаунта необратимо: вместе с аккаунтом исчезнут все проекты,
            категории, задачи и метки. Резервная копия — кнопкой «Экспорт в JSON» выше.
        </p>

        <form method="POST" action="{{ route('settings.account.destroy') }}"
              onsubmit="return confirm('Точно удалить аккаунт? Это действие нельзя отменить.')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn-danger">Удалить аккаунт</button>
        </form>
    </div>
@endsection
