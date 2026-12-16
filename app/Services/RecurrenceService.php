<?php

namespace App\Services;

use App\Models\Task;
use Carbon\Carbon;

class RecurrenceService
{

    public function nextDueDate(Task $task): ?Carbon
    {
        $base = $task->due_date?->copy() ?? today();

        return match ($task->recurrence) {
            'daily' => $base->addDay(),
            'weekly' => $this->nextWeeklyDate($base, $task->recurrence_days ?? []),
            'biweekly' => $base->addWeeks(2),
            'monthly' => $this->nextMonthlyDate($base),
            default => null,
        };
    }

    public function nextWeeklyDate(Carbon $base, array $days): Carbon
    {
        if (empty($days)) {
            return $base->addWeek();
        }

        sort($days);
        $current = (int) $base->format('N');

        foreach ($days as $day) {
            if ($day > $current) {
                return $base->copy()->startOfDay()->addDays($day - $current);
            }
        }

        return $base->copy()->startOfDay()->addWeek()->addDays($days[0] - $current);
    }

    private function nextMonthlyDate(Carbon $base): Carbon
    {
        $day = (int) $base->format('j');
        $nextMonth = $base->copy()->addMonthNoOverflow()->startOfMonth();

        return $nextMonth->setDate(
            $nextMonth->year,
            $nextMonth->month,
            min($day, $nextMonth->daysInMonth)
        );
    }
}
