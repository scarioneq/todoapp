@php($user = auth()->user())

<div data-task-modal data-current-task-id="" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" data-modal-close></div>

    <div class="relative mx-auto mt-[6vh] w-[min(560px,94vw)] max-h-[88vh] overflow-y-auto rounded-2xl border p-5 md:p-6 shadow-2xl"
         style="background: var(--c-surface); border-color: var(--c-line)">
        <div class="flex items-center justify-between mb-4">
            <h2 data-modal-title class="text-lg font-medium">Новая задача</h2>

            <button type="button" data-modal-close class="btn-ghost !p-1.5" aria-label="Закрыть">
                @include('partials.icon', ['name' => 'close', 'class' => 'w-5 h-5'])
            </button>
        </div>

        <form method="POST"
              action="{{ route('tasks.store') }}"
              data-store-url="{{ route('tasks.store') }}"
              data-sections="{{ $user->projects->mapWithKeys(fn ($project) => [$project->id => $project->sections->map(fn ($section) => ['id' => $section->id, 'name' => $section->name])])->toJson() }}"
              class="space-y-4">
            @csrf
            <input type="hidden" name="_method" value="">

            <div>
                <input type="text" name="title" required maxlength="255" placeholder="Название задачи" class="input">
            </div>

            <textarea name="description" rows="2" maxlength="5000" placeholder="Описание (необязательно)"
                      class="input resize-none"></textarea>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="block">
                    <span class="block text-xs mb-1" style="color: var(--c-muted)">Проект</span>
                    <select name="project_id" class="input">
                        <option value="">Входящие</option>
                        @foreach($user->projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="block text-xs mb-1" style="color: var(--c-muted)">Категория</span>
                    <select name="section_id" class="input">
                        <option value="">Без категории</option>
                    </select>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <span class="block text-xs mb-1" style="color: var(--c-muted)">Срок</span>
                    <input type="date" name="due_date" class="input">

                    <div class="flex gap-1.5 mt-1.5">
                        <button type="button" data-due-quick="today" class="btn-outline !px-2 !py-1 text-xs">Сегодня</button>
                        <button type="button" data-due-quick="tomorrow" class="btn-outline !px-2 !py-1 text-xs">Завтра</button>
                        <button type="button" data-due-quick="" class="btn-outline !px-2 !py-1 text-xs">Без даты</button>
                    </div>
                </div>

                <label class="block">
                    <span class="block text-xs mb-1" style="color: var(--c-muted)">Приоритет</span>
                    <select name="priority" class="input">
                        @foreach(config('todo.priorities') as $id => $priority)
                            <option value="{{ $id }}" {{ $id === 4 ? 'selected' : '' }}>{{ $priority['label'] }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <label class="block">
                <span class="block text-xs mb-1" style="color: var(--c-muted)">Повтор</span>
                <select name="recurrence" class="input">
                    <option value="">Без повтора</option>
                    @foreach(config('todo.recurrences') as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <div data-recurrence-fields class="hidden">
                <span class="block text-xs mb-1.5" style="color: var(--c-muted)">Дни недели</span>

                <div class="flex flex-wrap gap-1.5">
                    @foreach(config('todo.weekdays') as $number => $label)
                        <label class="pill">
                            <input type="checkbox" name="recurrence_days[]" value="{{ $number }}">
                            <span class="pill-body">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            @if($user->tags->isNotEmpty())
                <div>
                    <span class="block text-xs mb-1.5" style="color: var(--c-muted)">Метки</span>

                    <div class="flex flex-wrap gap-1.5">
                        @foreach($user->tags as $tag)
                            <label class="pill">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}">
                                <span class="pill-body"
                                      style="color: {{ config('todo.accents')[$tag->color]['color'] ?? 'var(--c-ink)' }}; border-color: {{ config('todo.accents')[$tag->color]['color'] ?? 'var(--c-line)' }}">
                                    {{ $tag->name }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex items-center justify-between gap-2 pt-3 border-t" style="border-color: var(--c-line)">
                <button type="button" data-task-delete class="btn-ghost !text-red-500 hidden">
                    @include('partials.icon', ['name' => 'trash', 'class' => 'w-4 h-4'])
                    Удалить
                </button>

                <div class="flex gap-2 ml-auto">
                    <button type="button" data-modal-close class="btn-ghost">Отмена</button>
                    <button type="submit" class="btn-accent">Сохранить</button>
                </div>
            </div>
        </form>
    </div>
</div>
