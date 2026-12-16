<?php

namespace App\Http\Controllers;

use App\Services\StatisticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __construct(private StatisticsService $stats) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('analytics.index', [
            'summary' => $this->stats->summary($user),
            'perDay' => $this->stats->completedPerDay($user),
            'completed' => $user->tasks()
                ->completed()
                ->with('project')
                ->limit(20)
                ->get(),
        ]);
    }
}
