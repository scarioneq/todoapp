@extends('layouts.app')

@section('title', 'Метки — TodoApp')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-medium">Метки</h1>
        <p class="text-sm mt-1" style="color: var(--c-muted)">
            Метки группируют задачи по контексту: работа, дом, срочное.
        </p>
    </div>

    <div class="card p-5 sm:p-6 mb-6">
        <form method="POST" action="{{ route('tags.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="tag-name" class="block text-xs font-medium mb-1.5" style="color: var(--c-muted)">
                    Название метки
                </label>
                <input type="text" name="name" id="tag-name" value="{{ old('name') }}" required maxlength="50"
                       class="input w-full !py-3 !px-4 !text-sm" placeholder="Например: работа, срочное, дом">
            </div>

            <div>
                <span class="block text-xs font-medium mb-2" style="color: var(--c-muted)">Цвет</span>
                <div class="flex flex-wrap items-center gap-2.5">
                    @foreach(config('todo.accents') as $accentKey => $accent)
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="{{ $accentKey }}" class="peer sr-only"
                                   {{ old('color', 'purple') === $accentKey ? 'checked' : '' }}>
                            <span class="block w-7 h-7 rounded-full color-swatch peer-checked:color-swatch-selected"
                                  style="background: {{ $accent['color'] }}"></span>
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn-accent w-full sm:w-auto !px-6">Создать метку</button>
        </form>
    </div>

    @if($tags->isNotEmpty())
        <div class="space-y-2">
            @foreach($tags as $tag)
                <div class="card p-4">
                    <div class="flex items-center gap-3">
                        <span class="w-3.5 h-3.5 rounded-full shrink-0"
                              style="background: {{ config('todo.accents')[$tag->color]['color'] ?? 'var(--c-accent)' }}"></span>

                        <a href="{{ route('tags.show', $tag) }}"
                           class="text-sm font-medium flex-1 truncate hover:underline">{{ $tag->name }}</a>

                        <span class="text-xs shrink-0" style="color: var(--c-muted)">
                            {{ $tag->tasks_count }}
                        </span>

                        <details class="relative shrink-0">
                            <summary class="btn-ghost !p-1.5 list-none cursor-pointer" title="Изменить метку">
                                @include('partials.icon', ['name' => 'edit', 'class' => 'w-4 h-4'])
                            </summary>

                            <div class="absolute right-0 z-20 mt-1 w-72 card p-4 space-y-3">
                                <form method="POST" action="{{ route('tags.update', $tag) }}" class="space-y-3">
                                    @csrf
                                    @method('PUT')

                                    <input type="text" name="name" value="{{ $tag->name }}" required maxlength="50"
                                           class="input w-full !py-2.5 !px-3 !text-sm">

                                    <div class="flex flex-wrap items-center gap-2.5">
                                        @foreach(config('todo.accents') as $accentKey => $accent)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="color" value="{{ $accentKey }}"
                                                       class="peer sr-only" {{ $tag->color === $accentKey ? 'checked' : '' }}>
                                                <span class="block w-6 h-6 rounded-full color-swatch peer-checked:color-swatch-selected"
                                                      style="background: {{ $accent['color'] }}"></span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <button type="submit" class="btn-accent w-full !py-2 text-sm">Сохранить</button>
                                </form>

                                <form method="POST" action="{{ route('tags.destroy', $tag) }}"
                                      onsubmit="return confirm('Удалить метку «{{ $tag->name }}»?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-danger w-full !py-2 text-sm">Удалить метку</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card p-8 text-center">
            <p class="text-sm" style="color: var(--c-muted)">Меток пока нет — создайте первую выше.</p>
        </div>
    @endif
@endsection
