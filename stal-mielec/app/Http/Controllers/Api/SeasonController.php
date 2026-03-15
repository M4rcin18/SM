<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Season;
use App\Services\LeagueTableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SeasonController extends Controller
{
    public function __construct(
        private readonly LeagueTableService $tableService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $seasons = Season::with('competition')
            ->when($request->competition_id, fn($q) => $q->where('competition_id', $request->competition_id))
            ->orderByDesc('start_year')
            ->paginate(20);

        return response()->json($seasons);
    }

    public function show(Season $season): JsonResponse
    {
        $season->load('competition');
        $table = $this->tableService->getTable($season);

        return response()->json([
            'season' => $season,
            'table'  => $table,
        ]);
    }

    public function table(Season $season): JsonResponse
    {
        $table = $this->tableService->generateTable($season);

        return response()->json($table);
    }
}
