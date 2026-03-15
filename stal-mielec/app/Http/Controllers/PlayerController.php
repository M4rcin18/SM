<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Services\PlayerStatisticsService;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function __construct(
        private readonly PlayerStatisticsService $statsService
    ) {}

    public function index(Request $request)
    {
        $query = Player::query()->orderBy('full_name');

        if ($request->filled('position')) {
            $query->where('position', $request->position);
        }

        if ($request->filled('status')) {
            $query->where('status_in_club', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('full_name', 'ilike', '%' . $request->search . '%');
        }

        $players   = $query->paginate(24)->withQueryString();
        $positions = Player::POSITIONS;
        $statuses  = Player::STATUSES;

        return view('players.index', compact('players', 'positions', 'statuses'));
    }

    public function show(Player $player, Request $request)
    {
        $player->load(['transfers.fromClub', 'transfers.toClub']);

        $seasonId      = $request->integer('season_id') ?: null;
        $competitionId = $request->integer('competition_id') ?: null;

        $stats          = $this->statsService->getStats($player, $seasonId, $competitionId);
        $statsBySeason  = $this->statsService->getStatsBySeason($player);

        $title = $player->full_name . ' – Player Profile | Stal Mielec Archive';

        return view('players.show', compact('player', 'stats', 'statsBySeason', 'title'));
    }
}
