@extends('layouts.guest')

@section('title', 'TodoApp — планируйте задачи со смыслом')

@section('content')

    <div class="text-center max-w-2xl mx-auto">
        <h1 class="text-4xl md:text-5xl font-medium leading-tight">
            Планируйте задачи
            <span class="accent-text relative inline-block">со смыслом
                <svg class="absolute -bottom-1.5 left-0 w-full" height="8" viewBox="0 0 120 8"
                     preserveAspectRatio="none" fill="none" aria-hidden="true">
                    <path d="M2 5.5c22-3.5 44 2.5 66-1s34-2 50 1" stroke="var(--c-accent)"
                          stroke-width="2.5" stroke-linecap="round" opacity=".55"/>
                </svg>
            </span>
        </h1>

        <p class="text-base md:text-lg mt-5" style="color: var(--c-muted)">
            TodoApp — трекер задач с проектами, категориями, повторами и метками.
            Наведите порядок в делах и не теряйте ни одну задачу.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-8">
            @auth
                <a href="{{ route('tasks.inbox') }}" class="btn-accent !px-6 !py-3 text-base">Открыть приложение</a>
            @else
                <a href="{{ route('register') }}" class="btn-accent !px-6 !py-3 text-base">Начать бесплатно</a>
                <a href="{{ route('login') }}" class="btn-outline !px-6 !py-3 text-base">У меня есть аккаунт</a>
            @endauth
        </div>
    </div>

    <div class="relative max-w-3xl mx-auto mt-16">
        <div class="absolute -top-6 -left-8 w-24 h-24 rounded-full accent-soft-bg blur-2xl opacity-70" aria-hidden="true"></div>
        <div class="absolute -bottom-8 -right-6 w-28 h-28 rounded-full accent-soft-bg blur-2xl opacity-60" aria-hidden="true"></div>

        <div class="relative card !p-0 -rotate-1 overflow-hidden"
             style="box-shadow: 0 24px 60px -18px color-mix(in srgb, var(--c-accent) 35%, transparent), 0 8px 24px rgba(0, 0, 0, .08)">

            <div class="flex items-center gap-1.5 px-4 py-2.5 border-b" style="border-color: var(--c-line)">
                <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                <span class="ml-3 text-xs" style="color: var(--c-muted)">todoapp · рабочий стол</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-5 gap-0">
                <div class="sm:col-span-3 p-4 sm:p-5 space-y-2.5">
                    <p class="text-xs font-medium mb-3" style="color: var(--c-muted)">Сегодня</p>

                    @foreach([
                        ['Сдать курсач по ТРИТ', 'сегодня', true],
                        ['Позвонить в деканат', 'завтра', false],
                        ['Оплатить хостинг', 'просрочено', false],
                    ] as [$title, $when, $urgent])
                        <div class="flex items-center gap-2.5 rounded-lg border px-3 py-2"
                             style="border-color: var(--c-line); background: var(--c-surface)">
                            <span class="w-4 h-4 rounded-full border-2 shrink-0"
                                  style="border-color: {{ $urgent ? 'var(--c-accent)' : 'var(--c-line)' }} {{ $urgent ? 'background: color-mix(in srgb, var(--c-accent) 25%, transparent)' : '' }}"></span>
                            <span class="text-sm truncate">{{ $title }}</span>
                            <span class="ml-auto text-[10px] px-1.5 py-0.5 rounded-full shrink-0 {{ $urgent ? 'accent-soft-bg accent-text' : '' }}"
                                  style="{{ $urgent ? '' : 'color: var(--c-muted); background: color-mix(in srgb, var(--c-muted) 12%, transparent)' }}">
                                {{ $when }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="sm:col-span-2 p-4 sm:p-5 border-t sm:border-t-0 sm:border-l grid grid-cols-2 gap-3"
                     style="border-color: var(--c-line)">
                    @foreach(['Работа' => ['Слайды к защите', 'План на неделю'], 'Личное' => ['Купить билеты']] as $col => $cards)
                        <div>
                            <p class="text-[11px] font-medium mb-2" style="color: var(--c-muted)">{{ $col }}</p>
                            <div class="space-y-2">
                                @foreach($cards as $card)
                                    <div class="rounded-lg border px-2.5 py-2 text-xs shadow-sm"
                                         style="border-color: var(--c-line); background: var(--c-surface)">
                                        {{ $card }}
                                    </div>
                                @endforeach
                                <div class="rounded-lg border border-dashed px-2.5 py-1.5 text-[11px] text-center"
                                     style="border-color: var(--c-line); color: var(--c-muted)">+ задача</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="absolute -top-4 right-6 rotate-3 card !px-3 !py-1.5 text-xs font-medium accent-text"
             style="box-shadow: 0 8px 20px -6px color-mix(in srgb, var(--c-accent) 45%, transparent)">
            3 задачи на сегодня
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-16 max-w-3xl mx-auto">
        @foreach([
            ['folder', 'Проекты', 'Отдельные проекты со своими категориями и задачами.'],
            ['kanban', 'Список и канбан', 'Работай в режиме списка или перетаскивай карточки по канбан-доске.'],
            ['chart', 'Анализ', 'Смотри статистику: что выполнено, что горит, что просрочено.'],
            ['sun', 'Кастомизация приложения', 'Тёмная и светлая темы, кастомизация'],
        ] as $feature)
            <div class="card card-hover p-6 sm:p-7">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl accent-soft-bg accent-text mb-4">
                    @include('partials.icon', ['name' => $feature[0], 'class' => 'w-6 h-6'])
                </span>

                <h3 class="text-base font-medium mb-1.5">{{ $feature[1] }}</h3>
                <p class="text-sm leading-relaxed" style="color: var(--c-muted)">{{ $feature[2] }}</p>
            </div>
        @endforeach
    </div>

    @unless(auth()->check())
        <div class="text-center mt-16 card p-8 md:p-10 max-w-2xl mx-auto" style="border-color: var(--c-accent)">
            <h2 class="text-xl font-medium">Готовы навести порядок?</h2>
            <p class="text-sm mt-2" style="color: var(--c-muted)">
                Создайте аккаунт — первые 10 секунд всё готово к работе.
            </p>

            <a href="{{ route('register') }}" class="btn-accent mt-5 !px-6 !py-3">Создать аккаунт</a>
        </div>
    @endunless
@endsection
