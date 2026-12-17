<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Section;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (User::where('email', 'test@example.com')->exists()) {
            return;
        }

        $user = User::factory()->create([
            'name' => 'Тест Тестов',
            'email' => 'test@example.com',
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $work = Project::factory()->create([
            'user_id' => $user->id,
            'name' => 'Работа',
            'color' => 'blue',
            'position' => 1,
        ]);

        $personal = Project::factory()->create([
            'user_id' => $user->id,
            'name' => 'Личное',
            'color' => 'green',
            'position' => 2,
        ]);

        $study = Project::factory()->create([
            'user_id' => $user->id,
            'name' => 'Учёба',
            'color' => 'yellow',
            'position' => 3,
        ]);

        $current = Section::factory()->create([
            'project_id' => $work->id,
            'name' => 'Текущие',
            'position' => 1,
        ]);

        $waiting = Section::factory()->create([
            'project_id' => $work->id,
            'name' => 'Ждёт ответа',
            'position' => 2,
        ]);

        $urgent = Tag::factory()->create([
            'user_id' => $user->id,
            'name' => 'срочно',
            'color' => 'red',
        ]);

        $important = Tag::factory()->create([
            'user_id' => $user->id,
            'name' => 'важное',
            'color' => 'orange',
        ]);

        $home = Tag::factory()->create([
            'user_id' => $user->id,
            'name' => 'дом',
            'color' => 'teal',
        ]);

        $today = Carbon::today();

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $work->id,
            'section_id' => $current->id,
            'title' => 'Сдать отчёт по курсовому проекту',
            'description' => 'Не забыть приложить диаграммы вариантов использования.',
            'due_date' => $today,
            'priority' => 1,
            'position' => 1,
        ])->tags()->attach([$urgent->id, $important->id]);

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $work->id,
            'section_id' => $current->id,
            'title' => 'Созвон с командой в 15:00',
            'description' => 'Обсудить статус по спринту и распределить задачи на неделю.',
            'due_date' => $today,
            'priority' => 2,
            'position' => 2,
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $personal->id,
            'title' => 'Купить продукты',
            'description' => 'Молоко, хлеб, фрукты и что-то к ужину.',
            'due_date' => $today,
            'priority' => 3,
            'position' => 1,
        ])->tags()->attach($home->id);

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $study->id,
            'title' => 'Подготовить презентацию',
            'description' => 'Слайды по результатам работы за семестр.',
            'due_date' => $today->copy()->addDays(2),
            'priority' => 2,
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $work->id,
            'section_id' => $waiting->id,
            'title' => 'Ждать ответ от заказчика',
            'description' => 'Ждём согласование макетов главной страницы.',
            'due_date' => $today->copy()->addDays(5),
            'priority' => 4,
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $personal->id,
            'title' => 'Записаться в бассейн',
            'description' => 'Уточнить расписание и цены в ближайшем зале.',
            'due_date' => null,
            'priority' => 4,
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => null,
            'title' => 'Разобрать идеи для нового проекта',
            'description' => 'Выписать идеи и отсортировать по полезности.',
            'due_date' => null,
            'priority' => 4,
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => null,
            'title' => 'Узнать про новую функцию в Todoist',
            'description' => 'Посмотреть обзор релиза и завести задачу, если понравится.',
            'due_date' => null,
            'priority' => 3,
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $personal->id,
            'title' => 'Зарядка',
            'description' => '10 минут утра.',
            'due_date' => $today,
            'priority' => 3,
            'recurrence' => 'daily',
        ]);

        $done = Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $work->id,
            'title' => 'Настроить окружение для проекта',
            'description' => 'PHP, Composer, Node и база данных.',
            'due_date' => $today->copy()->subDays(1),
            'priority' => 2,
        ]);
        $done->update(['completed_at' => $today->copy()->subDays(1)->addHours(3)]);

        $done2 = Task::factory()->create([
            'user_id' => $user->id,
            'project_id' => $study->id,
            'title' => 'Прочитать главу по БД',
            'description' => 'Нормализация и индексы.',
            'due_date' => $today->copy()->subDays(2),
            'priority' => 3,
        ]);
        $done2->update(['completed_at' => $today->copy()->subDays(2)->addHours(5)]);

        // Учётная запись без подтверждённой электронной почты (лимит — 5 проектов)
        $demo = User::factory()->unverified()->create([
            'name' => 'Новый пользователь',
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        $demoProject = Project::factory()->create([
            'user_id' => $demo->id,
            'name' => 'Личное',
            'color' => 'green',
            'position' => 1,
        ]);

        Task::factory()->create([
            'user_id' => $demo->id,
            'title' => 'Разобраться в интерфейсе системы',
            'description' => 'Откройте разделы «Сегодня», «Входящие» и настройки оформления.',
            'due_date' => $today,
            'priority' => 2,
            'position' => 1,
        ]);

        Task::factory()->create([
            'user_id' => $demo->id,
            'project_id' => $demoProject->id,
            'title' => 'Создать первую задачу в проекте',
            'description' => 'Нажмите кнопку добавления задачи внутри проекта.',
            'due_date' => null,
            'priority' => 3,
        ]);
    }
}
