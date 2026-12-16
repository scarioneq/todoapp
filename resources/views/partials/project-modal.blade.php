<div data-project-modal class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" data-modal-close></div>

    <div class="relative mx-auto mt-[12vh] w-[min(440px,94vw)] rounded-2xl border p-5 md:p-6 shadow-2xl"
         style="background: var(--c-surface); border-color: var(--c-line)">
        <div class="flex items-center justify-between mb-4">
            <h2 data-modal-title class="text-lg font-medium">Новый проект</h2>

            <button type="button" data-modal-close class="btn-ghost !p-1.5" aria-label="Закрыть">
                @include('partials.icon', ['name' => 'close', 'class' => 'w-5 h-5'])
            </button>
        </div>

        <form method="POST"
              action="{{ route('projects.store') }}"
              data-store-url="{{ route('projects.store') }}"
              class="space-y-4">
            @csrf
            <input type="hidden" name="_method" value="">

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Название</span>
                <input type="text" name="name" required maxlength="255" placeholder="Например: Работа" class="input">
            </label>

            <div>
                <span class="block text-xs mb-1.5" style="color: var(--c-muted)">Цвет</span>

                <div class="flex flex-wrap gap-2.5">
                    @foreach(config('todo.accents') as $key => $accent)
                        <label class="color-swatch" title="{{ $accent['label'] ?? $key }}">
                            <input type="radio" name="color" value="{{ $key }}" {{ $key === 'purple' ? 'checked' : '' }}>
                            <span style="background: {{ $accent['color'] }}"></span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="btn-ghost">Отмена</button>
                <button type="submit" class="btn-accent">Сохранить</button>
            </div>
        </form>
    </div>
</div>
