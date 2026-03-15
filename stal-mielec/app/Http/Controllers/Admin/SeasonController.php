<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Season;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SeasonController extends Controller
{
    public function index(): View
    {
        $seasons = Season::with('competition')
            ->orderByDesc('start_year')
            ->paginate(25);

        return view('admin.seasons.index', compact('seasons'));
    }

    public function create(): View
    {
        $competitions = Competition::orderBy('name')->get();
        return view('admin.seasons.create', compact('competitions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'competition_id' => 'required|exists:competitions,id',
            'season_name'    => 'required|string|max:20',
            'start_year'     => 'required|integer|min:1939|max:2100',
            'end_year'       => 'required|integer|min:1939|max:2100|gte:start_year',
            'notes'          => 'nullable|string',
        ]);

        $season = Season::create($validated);

        return redirect()->route('admin.seasons.index')
            ->with('success', 'Season created.');
    }

    public function edit(Season $season): View
    {
        $competitions = Competition::orderBy('name')->get();
        return view('admin.seasons.edit', compact('season', 'competitions'));
    }

    public function update(Request $request, Season $season): RedirectResponse
    {
        $validated = $request->validate([
            'competition_id' => 'required|exists:competitions,id',
            'season_name'    => 'required|string|max:20',
            'start_year'     => 'required|integer|min:1939|max:2100',
            'end_year'       => 'required|integer|min:1939|max:2100|gte:start_year',
            'notes'          => 'nullable|string',
        ]);

        $season->update($validated);

        return back()->with('success', 'Season updated.');
    }

    public function destroy(Season $season): RedirectResponse
    {
        $season->delete();
        return redirect()->route('admin.seasons.index')->with('success', 'Season deleted.');
    }
}
