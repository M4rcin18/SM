<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FootballMatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = FootballMatch::with(['homeClub', 'awayClub', 'season.competition', 'round'])
            ->orderByDesc('match_datetime');

        if ($request->filled('season_id')) {
            $query->where('season_id', $request->season_id);
        }

        if ($request->filled('club_id')) {
            $query->where(fn($q) =>
                $q->where('home_club_id', $request->club_id)
                  ->orWhere('away_club_id', $request->club_id)
            );
        }

        $matches = $query->paginate(20);

        return response()->json($matches);
    }

    public function show(FootballMatch $match): JsonResponse
    {
        $match->load([
            'homeClub', 'awayClub', 'season.competition', 'round',
            'events.player', 'events.relatedPlayer', 'events.club',
            'players.player', 'players.club',
        ]);

        return response()->json($match);
    }
}
