<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Services\PlayerStatisticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function __construct(
        private readonly PlayerStatisticsService $statsService
    ) {}

    public function index(Request $request): JsonResponse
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

        return response()->json($query->paginate(20));
    }

    public function show(Player $player): JsonResponse
    {
        $player->load(['transfers.fromClub', 'transfers.toClub']);
        $stats = $this->statsService->getStats($player);

        return response()->json([
            'player' => $player,
            'stats'  => $stats,
        ]);
    }

    public function stats(Player $player, Request $request): JsonResponse
    {
        $stats         = $this->statsService->getStats($player, $request->season_id, $request->competition_id);
        $statsBySeason = $this->statsService->getStatsBySeason($player);

        return response()->json([
            'overall'    => $stats,
            'by_season'  => $statsBySeason,
        ]);
    }
}
