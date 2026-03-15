<?php

namespace App\Http\Controllers;

use App\Models\Season;
use App\Models\Competition;
use App\Services\LeagueTableService;
use Illuminate\Http\Request;

class SeasonController extends Controller
{
    public function __construct(
        private readonly LeagueTableService $tableService
    ) {}

    public function index(Request $request)
    {
        $query = Season::with('competition')->orderByDesc('start_year');

        if ($request->filled('competition_id')) {
            $query->where('competition_id', $request->competition_id);
        }

        $seasons      = $query->paginate(20)->withQueryString();
        $competitions = Competition::orderBy('name')->get();

        return view('seasons.index', compact('seasons', 'competitions'));
    }

    public function show(Season $season)
    {
        $season->load(['competition', 'rounds.matches.homeClub', 'rounds.matches.awayClub']);

        $leagueTable = $this->tableService->getTable($season);

        // Matches without rounds
        $standaloneMatches = $season->matches()
            ->whereNull('round_id')
            ->with(['homeClub', 'awayClub'])
            ->orderBy('match_datetime')
            ->get();

        $title = "{$season->competition->name} {$season->season_name} | Stal Mielec Archive";

        return view('seasons.show', compact('season', 'leagueTable', 'standaloneMatches', 'title'));
    }
}
