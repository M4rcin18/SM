<?php

namespace App\Http\Controllers;

use App\Models\FootballMatch;
use App\Models\Season;
use App\Models\Competition;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $query = FootballMatch::query()
            ->with(['homeClub', 'awayClub', 'season.competition', 'round'])
            ->orderByDesc('match_datetime');

        if ($request->filled('season_id')) {
            $query->where('season_id', $request->season_id);
        }

        if ($request->filled('competition_id')) {
            $query->whereHas('season', fn($q) =>
                $q->where('competition_id', $request->competition_id)
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('homeClub', fn($q) => $q->where('name', 'ilike', "%{$search}%"))
                  ->orWhereHas('awayClub', fn($q) => $q->where('name', 'ilike', "%{$search}%"));
        }

        $matches      = $query->paginate(20)->withQueryString();
        $seasons      = Season::with('competition')->orderByDesc('start_year')->get();
        $competitions = Competition::orderBy('name')->get();

        return view('matches.index', compact('matches', 'seasons', 'competitions'));
    }

    public function show(FootballMatch $match)
    {
        $match->load([
            'homeClub',
            'awayClub',
            'season.competition',
            'round',
            'events.player',
            'events.relatedPlayer',
            'events.club',
            'players.player',
            'players.club',
        ]);

        $homeLineup     = $match->players->where('club_id', $match->home_club_id)->where('is_starting', true)->sortBy('shirt_number');
        $homeSubs       = $match->players->where('club_id', $match->home_club_id)->where('is_starting', false)->sortBy('shirt_number');
        $awayLineup     = $match->players->where('club_id', $match->away_club_id)->where('is_starting', true)->sortBy('shirt_number');
        $awaySubs       = $match->players->where('club_id', $match->away_club_id)->where('is_starting', false)->sortBy('shirt_number');

        $goalEvents     = $match->events->whereIn('event_type', ['goal', 'own_goal', 'penalty_scored']);
        $cardEvents     = $match->events->whereIn('event_type', ['yellow_card', 'red_card', 'second_yellow']);
        $subEvents      = $match->events->where('event_type', 'substitution_out');
        $timeline       = $match->events->sortBy(['minute', 'minute_extra']);

        $title = "{$match->homeClub->name} vs {$match->awayClub->name}";
        if ($match->is_finished) {
            $title .= " {$match->score}";
        }

        return view('matches.show', compact(
            'match', 'homeLineup', 'homeSubs', 'awayLineup', 'awaySubs',
            'goalEvents', 'cardEvents', 'subEvents', 'timeline', 'title'
        ));
    }
}
