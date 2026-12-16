<!DOCTYPE html>
<html lang="ru" data-theme="light" style="--c-accent: #7C3AED">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-dvh flex flex-col">
        <header class="px-6 py-4 flex items-center justify-between max-w-5xl mx-auto w-full">
            <a href="{{ route('landing') }}" class="inline-flex items-center">
                @include('partials.logo', ['markSize' => 'w-8 h-8'])
            </a>

            <nav class="flex items-center gap-2">
                @auth
                    <a href="{{ route('tasks.inbox') }}" class="btn-accent">Открыть приложение</a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Войти</a>
                    <a href="{{ route('register') }}" class="btn-accent">Регистрация</a>
                @endauth
            </nav>
        </header>

        <main class="flex-1 flex items-center justify-center px-4 py-8">
            <div class="w-full @yield('container-class', 'max-w-md')">
                @include('partials.flash')

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
