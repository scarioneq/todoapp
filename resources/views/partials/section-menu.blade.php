<details class="relative shrink-0">
    <summary class="btn-ghost !p-1 list-none cursor-pointer" title="Действия с категорией" aria-label="Действия с категорией">
        @include('partials.icon', ['name' => 'dots', 'class' => 'w-4 h-4'])
    </summary>

    <div class="absolute right-0 z-20 mt-1 card p-2.5 w-52 space-y-2 shadow-lg">
        <form method="POST" action="{{ route('sections.update', $section) }}">
            @csrf
            @method('PUT')

            <input type="text" name="name" value="{{ $section->name }}" required maxlength="255"
                   class="input mb-1.5 !py-1.5 text-xs">

            <button class="btn-accent w-full !py-1.5 text-xs">Переименовать</button>
        </form>

        <form method="POST" action="{{ route('sections.destroy', $section) }}"
              onsubmit="return confirm('Удалить категорию? Задачи останутся в проекте.')">
            @csrf
            @method('DELETE')

            <button class="btn-ghost w-full !py-1.5 text-xs !text-red-500">Удалить категорию</button>
        </form>
    </div>
</details>
