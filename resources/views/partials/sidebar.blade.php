@php
    $user = auth()->user();
    $currentProject = request()->route('project');

    $mainLinks = [
        ['route' => route('tasks.inbox'), 'label' => 'Входящие', 'icon' => 'inbox', 'active' => request()->routeIs('tasks.inbox')],
        ['route' => route('tasks.today'), 'label' => 'Сегодня', 'icon' => 'today', 'active' => request()->routeIs('tasks.today')],
        ['route' => route('tasks.upcoming'), 'label' => 'Предстоящие', 'icon' => 'upcoming', 'active' => request()->routeIs('tasks.upcoming')],
    ];

    $sideLinks = [
        ['route' => route('analytics.index'), 'label' => 'Анализ', 'icon' => 'chart', 'active' => request()->routeIs('analytics.*')],
        ['route' => route('tags.index'), 'label' => 'Метки', 'icon' => 'tag', 'active' => request()->routeIs('tags.*')],
    ];
@endphp

<aside class="sidebar flex flex-col">
    <div class="px-5 pt-5 pb-4 flex items-center justify-between">
        <a href="{{ route('tasks.inbox') }}" class="inline-flex">
            @include('partials.logo', ['markSize' => 'w-8 h-8'])
        </a>

        <button class="md:hidden btn-ghost !p-1.5" data-sidebar-toggle aria-label="Закрыть меню">
            @include('partials.icon', ['name' => 'close', 'class' => 'w-5 h-5'])
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 pb-4">
        <div class="space-y-0.5">
            @foreach($mainLinks as $link)
                <a href="{{ $link['route'] }}"
                   class="nav-item {{ $link['active'] ? 'nav-item-active' : '' }}">
                    @include('partials.icon', ['name' => $link['icon']])
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        @if(! $user->hasVerifiedEmail())
            <div class="mx-3 mt-3 rounded-lg px-3 py-2.5 text-xs" style="background: var(--c-accent-soft); color: var(--c-ink)">
                Почта не подтверждена — лимит 5 проектов.
                <a href="{{ route('verification.notice') }}" class="underline font-medium accent-text">Подтвердить</a>
            </div>
        @endif

        <div class="pt-3 mt-3 border-t" style="border-color: var(--c-line)">
            <div class="flex items-center justify-between px-3 pb-1.5">
                <span class="text-xs font-medium uppercase tracking-wider" style="color: var(--c-muted)">Проекты</span>

                <button data-project-create class="btn-ghost !p-1" title="Новый проект" aria-label="Новый проект">
                    @include('partials.icon', ['name' => 'plus', 'class' => 'w-4 h-4'])
                </button>
            </div>

            <div class="space-y-0.5">
                @foreach($user->projects as $project)
                    <a href="{{ route('projects.show', $project) }}"
                       class="nav-item {{ $currentProject?->id === $project->id ? 'nav-item-active' : '' }}">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0"
                              style="background: {{ config('todo.accents')[$project->color]['color'] ?? 'var(--c-muted)' }}"></span>
                        <span class="truncate">{{ $project->name }}</span>
                    </a>
                @endforeach

                @if($user->projects->isEmpty())
                    <p class="px-3 py-1 text-xs" style="color: var(--c-muted)">
                        Пока пусто. Нажмите «+», чтобы создать проект.
                    </p>
                @endif
            </div>
        </div>

        <div class="pt-3 mt-3 border-t space-y-0.5" style="border-color: var(--c-line)">
            @foreach($sideLinks as $link)
                <a href="{{ $link['route'] }}"
                   class="nav-item {{ $link['active'] ? 'nav-item-active' : '' }}">
                    @include('partials.icon', ['name' => $link['icon']])
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
    </nav>

    <div class="p-3 border-t" style="border-color: var(--c-line)">
        <div class="flex items-center gap-1">
            <a href="{{ route('settings.profile') }}"
               class="flex items-center gap-2.5 flex-1 min-w-0 rounded-lg px-2 py-2 transition-colors hover:bg-[var(--c-accent-soft)]">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-8 h-8 rounded-full object-cover shrink-0">
                @else
                    <span class="w-8 h-8 rounded-full shrink-0 flex items-center justify-center text-sm font-medium accent-soft-bg accent-text">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                @endif

                <span class="min-w-0">
                    <span class="block text-sm font-medium truncate">{{ $user->name }}</span>
                    <span class="block text-xs truncate" style="color: var(--c-muted)">{{ $user->email }}</span>
                </span>
            </a>

            <button data-theme-toggle class="btn-ghost !p-2" title="Сменить тему" aria-label="Сменить тему">
                @include('partials.icon', ['name' => 'moon', 'class' => 'w-[18px] h-[18px]'])
            </button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-ghost !p-2" title="Выйти" aria-label="Выйти">
                    @include('partials.icon', ['name' => 'logout', 'class' => 'w-[18px] h-[18px]'])
                </button>
            </form>
        </div>
    </div>
</aside>
