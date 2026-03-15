<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Coach;
use App\Services\CoachStatisticsService;
use Illuminate\Http\Request;

class CoachController extends Controller
{
    public function __construct(
        private readonly CoachStatisticsService $statsService
    ) {}

    public function index()
    {
        $coaches = Coach::withCount('periods')
            ->orderBy('full_name')
            ->paginate(20);

        return view('coaches.index', compact('coaches'));
    }

    public function show(Coach $coach)
    {
        $coach->load(['periods.club']);

        $mainClub = Club::where('is_main_club', true)->first();
        $stats    = $mainClub
            ? $this->statsService->getStats($coach, $mainClub->id)
            : null;

        $title = $coach->full_name . ' – Coach | Stal Mielec Archive';

        return view('coaches.show', compact('coach', 'stats', 'title'));
    }
}
