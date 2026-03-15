<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\FootballMatch;
use App\Models\Player;
use App\Models\Season;
use App\Services\PlayerStatisticsService;

class HomeController extends Controller
{
    public function __construct(
        private readonly PlayerStatisticsService $statsService
    ) {}

    public function index()
    {
        $mainClub = Club::where('is_main_club', true)->first();

        $recentMatches = FootballMatch::query()
            ->where(fn($q) => $q->where('home_club_id', $mainClub?->id)
                                ->orWhere('away_club_id', $mainClub?->id))
            ->where('status', 'finished')
            ->with(['homeClub', 'awayClub', 'season.competition'])
            ->orderByDesc('match_datetime')
            ->take(5)
            ->get();

        $upcomingMatches = FootballMatch::query()
            ->where(fn($q) => $q->where('home_club_id', $mainClub?->id)
                                ->orWhere('away_club_id', $mainClub?->id))
            ->where('status', 'scheduled')
            ->with(['homeClub', 'awayClub', 'season.competition'])
            ->orderBy('match_datetime')
            ->take(3)
            ->get();

        $topScorers = $mainClub
            ? $this->statsService->getTopScorers($mainClub->id, 5)
            : collect();

        $currentSeason = Season::with('competition')
            ->orderByDesc('start_year')
            ->first();

        return view('home', compact(
            'mainClub', 'recentMatches', 'upcomingMatches', 'topScorers', 'currentSeason'
        ));
    }
}
