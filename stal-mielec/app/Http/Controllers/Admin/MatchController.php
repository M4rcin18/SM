<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\FootballMatch;
use App\Models\MatchEvent;
use App\Models\MatchPlayer;
use App\Models\Player;
use App\Models\Round;
use App\Models\Season;
use App\Services\LeagueTableService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MatchController extends Controller
{
    public function __construct(
        private readonly LeagueTableService $tableService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', FootballMatch::class);

        $matches = FootballMatch::with(['homeClub', 'awayClub', 'season.competition'])
            ->orderByDesc('match_datetime')
            ->paginate(25);

        return view('admin.matches.index', compact('matches'));
    }

    public function create(): View
    {
        $this->authorize('create', FootballMatch::class);

        $seasons = Season::with('competition')->orderByDesc('start_year')->get();
        $clubs   = Club::orderBy('name')->get();
        $rounds  = Round::with('season')->orderByDesc('id')->get();

        return view('admin.matches.create', compact('seasons', 'clubs', 'rounds'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', FootballMatch::class);

        $validated = $request->validate([
            'season_id'           => 'required|exists:seasons,id',
            'round_id'            => 'nullable|exists:rounds,id',
            'home_club_id'        => 'required|exists:clubs,id',
            'away_club_id'        => 'required|exists:clubs,id|different:home_club_id',
            'match_datetime'      => 'nullable|date',
            'stadium'             => 'nullable|string|max:200',
            'attendance'          => 'nullable|integer|min:0|max:200000',
            'weather'             => 'nullable|string|max:100',
            'tv_broadcast'        => 'nullable|string|max:100',
            'home_score'          => 'nullable|integer|min:0|max:50',
            'away_score'          => 'nullable|integer|min:0|max:50',
            'home_score_ht'       => 'nullable|integer|min:0|max:50',
            'away_score_ht'       => 'nullable|integer|min:0|max:50',
            'status'              => 'required|in:scheduled,in_progress,finished,postponed,cancelled,abandoned',
            'referee'             => 'nullable|string|max:100',
            'match_report'        => 'nullable|string|max:10000',
            'highlight_video_url' => 'nullable|url|max:500',
        ]);

        $match = FootballMatch::create($validated);

        if ($match->status === 'finished') {
            $this->tableService->generateTable($match->season);
        }

        return redirect()->route('admin.matches.show', $match)
            ->with('success', 'Mecz został zapisany pomyślnie.');
    }

    public function show(FootballMatch $match): View
    {
        $this->authorize('view', $match);

        $match->load([
            'homeClub', 'awayClub', 'season.competition', 'round',
            'events.player', 'events.relatedPlayer', 'events.club',
            'players.player', 'players.club',
        ]);

        $players = Player::orderBy('full_name')->get();
        $clubs   = Club::orderBy('name')->get();

        return view('admin.matches.show', compact('match', 'players', 'clubs'));
    }

    public function edit(FootballMatch $match): View
    {
        $this->authorize('update', $match);

        $seasons = Season::with('competition')->orderByDesc('start_year')->get();
        $clubs   = Club::orderBy('name')->get();
        $rounds  = Round::where('season_id', $match->season_id)->orderBy('round_number')->get();

        return view('admin.matches.edit', compact('match', 'seasons', 'clubs', 'rounds'));
    }

    public function update(Request $request, FootballMatch $match): RedirectResponse
    {
        $this->authorize('update', $match);

        $validated = $request->validate([
            'season_id'           => 'required|exists:seasons,id',
            'round_id'            => 'nullable|exists:rounds,id',
            'home_club_id'        => 'required|exists:clubs,id',
            'away_club_id'        => 'required|exists:clubs,id|different:home_club_id',
            'match_datetime'      => 'nullable|date',
            'stadium'             => 'nullable|string|max:200',
            'attendance'          => 'nullable|integer|min:0|max:200000',
            'weather'             => 'nullable|string|max:100',
            'tv_broadcast'        => 'nullable|string|max:100',
            'home_score'          => 'nullable|integer|min:0|max:50',
            'away_score'          => 'nullable|integer|min:0|max:50',
            'home_score_ht'       => 'nullable|integer|min:0|max:50',
            'away_score_ht'       => 'nullable|integer|min:0|max:50',
            'status'              => 'required|in:scheduled,in_progress,finished,postponed,cancelled,abandoned',
            'referee'             => 'nullable|string|max:100',
            'match_report'        => 'nullable|string|max:10000',
            'highlight_video_url' => 'nullable|url|max:500',
        ]);

        $match->update($validated);

        if ($match->status === 'finished') {
            $this->tableService->generateTable($match->season);
        }

        return redirect()->route('admin.matches.show', $match)
            ->with('success', 'Mecz zaktualizowany.');
    }

    public function destroy(FootballMatch $match): RedirectResponse
    {
        $this->authorize('delete', $match);

        $season = $match->season;
        $match->delete();
        $this->tableService->generateTable($season);

        return redirect()->route('admin.matches.index')
            ->with('success', 'Mecz usunięty.');
    }

    public function storeEvent(Request $request, FootballMatch $match): RedirectResponse
    {
        $this->authorize('manageEvents', $match);

        $validated = $request->validate([
            'player_id'         => 'nullable|exists:players,id',
            'club_id'           => 'required|exists:clubs,id|in:' . $match->home_club_id . ',' . $match->away_club_id,
            'event_type'        => 'required|in:' . implode(',', array_keys(MatchEvent::EVENT_TYPES)),
            'minute'            => 'required|integer|min:1|max:120',
            'minute_extra'      => 'nullable|integer|min:1|max:30',
            'related_player_id' => 'nullable|exists:players,id',
            'additional_data'   => 'nullable|array',
        ]);

        $match->events()->create($validated);

        return back()->with('success', 'Zdarzenie dodane.');
    }

    public function destroyEvent(FootballMatch $match, MatchEvent $event): RedirectResponse
    {
        $this->authorize('manageEvents', $match);

        if ($event->match_id !== $match->id) {
            abort(403);
        }

        $event->delete();

        return back()->with('success', 'Zdarzenie usunięte.');
    }

    public function storePlayer(Request $request, FootballMatch $match): RedirectResponse
    {
        $this->authorize('manageLineup', $match);

        $validated = $request->validate([
            'player_id'      => 'required|exists:players,id',
            'club_id'        => 'required|exists:clubs,id|in:' . $match->home_club_id . ',' . $match->away_club_id,
            'is_starting'    => 'boolean',
            'minutes_played' => 'nullable|integer|min:0|max:120',
            'position'       => 'nullable|in:GK,DEF,MID,FWD',
            'shirt_number'   => 'nullable|integer|min:1|max:99',
        ]);

        MatchPlayer::updateOrCreate(
            ['match_id' => $match->id, 'player_id' => $validated['player_id']],
            array_merge($validated, ['match_id' => $match->id])
        );

        return back()->with('success', 'Zawodnik dodany do składu.');
    }
}
