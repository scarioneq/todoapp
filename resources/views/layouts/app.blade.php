<!DOCTYPE html>
<html lang="ru"
      data-theme="{{ auth()->user()->theme }}"
      style="--c-accent: {{ config('todo.accents')[auth()->user()->accent_color]['color'] ?? '#7C3AED' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @php
        auth()->user()->load('projects.sections', 'tags');
    @endphp

    <div class="flex h-dvh overflow-hidden">
        @include('partials.sidebar')
        <div data-sidebar-overlay class="sidebar-overlay"></div>

        <div class="flex-1 flex flex-col min-w-0">

            <header class="md:hidden flex items-center gap-2 px-4 py-3 border-b"
                    style="background: var(--c-surface); border-color: var(--c-line)">
                <button data-sidebar-toggle class="btn-ghost !p-2" aria-label="Открыть меню">
                    @include('partials.icon', ['name' => 'menu', 'class' => 'w-5 h-5'])
                </button>

                <a href="{{ route('tasks.inbox') }}" class="inline-flex">
                    @include('partials.logo', ['markSize' => 'w-7 h-7', 'wordClass' => 'text-xl'])
                </a>

                <button data-theme-toggle class="btn-ghost !p-2 ml-auto" aria-label="Сменить тему">
                    @include('partials.icon', ['name' => 'moon', 'class' => 'w-5 h-5'])
                </button>
            </header>

            <main class="flex-1 overflow-y-auto">
                @php($fullBleed = request()->routeIs('projects.show') && request()->query('view') === 'kanban')
                <div class="{{ $fullBleed ? 'max-w-none' : 'max-w-4xl' }} mx-auto px-4 md:px-8 py-6 md:py-10">
                    @include('partials.flash')

                    @include('partials.back-button')

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @include('partials.task-modal')
    @include('partials.project-modal')
    @include('partials.section-modal')
</body>
</html>
