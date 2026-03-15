<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Player;
use App\Models\PlayerTransfer;
use App\Services\PlayerStatisticsService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlayerController extends Controller
{
    public function __construct(
        private readonly PlayerStatisticsService $statsService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Player::class);
        $players = Player::orderBy('full_name')->paginate(30);
        return view('admin.players.index', compact('players'));
    }

    public function create(): View
    {
        $this->authorize('create', Player::class);
        return view('admin.players.create', [
            'positions' => Player::POSITIONS,
            'statuses'  => Player::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Player::class);

        $validated = $request->validate([
            'full_name'             => 'required|string|max:150',
            'birth_date'            => 'nullable|date|before:today',
            'birth_place'           => 'nullable|string|max:100',
            'nationality'           => 'nullable|string|max:100',
            'nationality_code'      => 'nullable|alpha|size:3',
            'height'                => 'nullable|integer|min:140|max:220',
            'position'              => 'nullable|in:GK,DEF,MID,FWD',
            'shirt_number'          => 'nullable|integer|min:1|max:99',
            'status_in_club'        => 'required|in:active,inactive,loan',
            'biography'             => 'nullable|string|max:5000',
            'is_stal_mielec_legend' => 'boolean',
        ]);

        $player = Player::create($validated);

        return redirect()->route('admin.players.edit', $player)
            ->with('success', 'Zawodnik utworzony.');
    }

    public function edit(Player $player): View
    {
        $this->authorize('update', $player);
        $player->load(['transfers.fromClub', 'transfers.toClub']);

        return view('admin.players.edit', [
            'player'    => $player,
            'positions' => Player::POSITIONS,
            'statuses'  => Player::STATUSES,
            'clubs'     => Club::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Player $player): RedirectResponse
    {
        $this->authorize('update', $player);

        $validated = $request->validate([
            'full_name'             => 'required|string|max:150',
            'birth_date'            => 'nullable|date|before:today',
            'birth_place'           => 'nullable|string|max:100',
            'nationality'           => 'nullable|string|max:100',
            'nationality_code'      => 'nullable|alpha|size:3',
            'height'                => 'nullable|integer|min:140|max:220',
            'position'              => 'nullable|in:GK,DEF,MID,FWD',
            'shirt_number'          => 'nullable|integer|min:1|max:99',
            'status_in_club'        => 'required|in:active,inactive,loan',
            'biography'             => 'nullable|string|max:5000',
            'is_stal_mielec_legend' => 'boolean',
        ]);

        $player->update($validated);
        $this->statsService->invalidateCache($player);

        return back()->with('success', 'Zmiany zapisane.');
    }

    public function destroy(Player $player): RedirectResponse
    {
        $this->authorize('delete', $player);
        $player->delete();
        return redirect()->route('admin.players.index')->with('success', 'Zawodnik usunięty.');
    }

    public function storeTransfer(Request $request, Player $player): RedirectResponse
    {
        $this->authorize('manageTransfers', $player);

        $validated = $request->validate([
            'from_club_id'  => 'nullable|exists:clubs,id',
            'to_club_id'    => 'nullable|exists:clubs,id',
            'transfer_type' => 'required|in:' . implode(',', array_keys(PlayerTransfer::TYPES)),
            'transfer_fee'  => 'nullable|numeric|min:0|max:999999999',
            'transfer_date' => 'required|date',
            'notes'         => 'nullable|string|max:500',
        ]);

        $player->transfers()->create($validated);

        return back()->with('success', 'Transfer dodany.');
    }
}
