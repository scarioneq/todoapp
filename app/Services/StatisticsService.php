<?php

namespace App\Services;

use App\Models\User;

class StatisticsService
{

    public function summary(User $user): array
    {
        return [
            'active' => $user->tasks()->active()->count(),
            'today' => $user->tasks()->active()->dueToday()->count(),
            'upcoming' => $user->tasks()->active()->upcoming()->count(),
            'overdue' => $user->tasks()->active()
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', today())
                ->count(),
            'completed_total' => $user->tasks()->completed()->count(),
        ];
    }

    public function completedPerDay(User $user, int $days = 14): array
    {
        $from = today()->subDays($days - 1);

        $counts = $user->tasks()
            ->completed()
            ->whereDate('completed_at', '>=', $from)
            ->get(['completed_at'])
            ->groupBy(fn ($task) => $task->completed_at->toDateString())
            ->map->count();

        $result = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $result[] = [
                'date' => $date,
                'count' => $counts[$date->toDateString()] ?? 0,
            ];
        }

        return $result;
    }
}
