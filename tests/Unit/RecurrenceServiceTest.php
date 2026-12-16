<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Services\RecurrenceService;
use Carbon\Carbon;
use Tests\TestCase;

class RecurrenceServiceTest extends TestCase
{

    public function test_weekly_recurrence_picks_next_selected_weekday(): void
    {
        $service = new RecurrenceService();

        $this->assertSame(
            '2026-12-16',
            $service->nextWeeklyDate(Carbon::parse('2026-12-15'), [1, 3, 5])->toDateString()
        );

        $this->assertSame(
            '2026-12-18',
            $service->nextWeeklyDate(Carbon::parse('2026-12-16'), [1, 3, 5])->toDateString()
        );

        $this->assertSame(
            '2026-12-16',
            $service->nextWeeklyDate(Carbon::parse('2026-12-14'), [1, 3, 5])->toDateString()
        );

        $task = new Task([
            'recurrence' => 'weekly',
            'recurrence_days' => [1, 3, 5],
            'due_date' => '2026-12-15',
        ]);

        $this->assertSame('2026-12-16', $service->nextDueDate($task)->toDateString());
    }

    public function test_daily_recurrence_advances_by_one_day(): void
    {
        $service = new RecurrenceService();

        $task = new Task(['recurrence' => 'daily', 'due_date' => '2026-12-15']);

        $this->assertSame('2026-12-16', $service->nextDueDate($task)->toDateString());
    }

    public function test_weekly_recurrence(): void
    {
        $service = new RecurrenceService();

        $task = new Task(['recurrence' => 'weekly', 'due_date' => '2026-12-15']);

        $this->assertSame('2026-12-22', $service->nextDueDate($task)->toDateString());
    }

    public function test_biweekly_recurrence(): void
    {
        $service = new RecurrenceService();

        $task = new Task(['recurrence' => 'biweekly', 'due_date' => '2026-12-15']);

        $this->assertSame('2026-12-29', $service->nextDueDate($task)->toDateString());
    }

    public function test_monthly_recurrence(): void
    {
        $service = new RecurrenceService();

        $task = new Task(['recurrence' => 'monthly', 'due_date' => '2026-01-31']);

        $this->assertSame('2026-02-28', $service->nextDueDate($task)->toDateString());
    }

    public function test_non_recurring_task_returns_null(): void
    {
        $service = new RecurrenceService();

        $task = new Task(['recurrence' => null, 'due_date' => '2026-12-15']);

        $this->assertNull($service->nextDueDate($task));
    }
}
