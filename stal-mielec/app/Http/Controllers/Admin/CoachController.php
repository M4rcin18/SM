<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Coach;
use App\Models\CoachPeriod;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class CoachController extends Controller
{
    public function index(): View
    {
        $coaches = Coach::withCount('periods')->orderBy('full_name')->paginate(25);
        return view('admin.coaches.index', compact('coaches'));
    }

    public function create(): View
    {
        $clubs = Club::orderBy('name')->get();
        return view('admin.coaches.create', compact('clubs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:150',
            'birth_date'      => 'nullable|date',
            'birth_place'     => 'nullable|string|max:100',
            'nationality'     => 'nullable|string|max:100',
            'nationality_code'=> 'nullable|string|max:3',
            'biography'       => 'nullable|string',
        ]);

        $coach = Coach::create(array_merge($validated, ['slug' => Str::slug($validated['full_name'])]));

        // Optionally create a period
        if ($request->filled('club_id') && $request->filled('start_date')) {
            CoachPeriod::create([
                'coach_id'   => $coach->id,
                'club_id'    => $request->club_id,
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date ?: null,
                'role'       => $request->role ?? 'head_coach',
            ]);
        }

        return redirect()->route('admin.coaches.edit', $coach)->with('success', 'Coach created.');
    }

    public function edit(Coach $coach): View
    {
        $coach->load(['periods.club']);
        $clubs = Club::orderBy('name')->get();
        return view('admin.coaches.edit', compact('coach', 'clubs'));
    }

    public function update(Request $request, Coach $coach): RedirectResponse
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:150',
            'birth_date'      => 'nullable|date',
            'birth_place'     => 'nullable|string|max:100',
            'nationality'     => 'nullable|string|max:100',
            'nationality_code'=> 'nullable|string|max:3',
            'biography'       => 'nullable|string',
        ]);

        $coach->update($validated);

        return back()->with('success', 'Coach updated.');
    }

    public function destroy(Coach $coach): RedirectResponse
    {
        $coach->delete();
        return redirect()->route('admin.coaches.index')->with('success', 'Coach deleted.');
    }

    public function storePeriod(Request $request, Coach $coach): RedirectResponse
    {
        $validated = $request->validate([
            'club_id'    => 'required|exists:clubs,id',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date|after:start_date',
            'role'       => 'required|in:head_coach,assistant,caretaker,interim',
            'notes'      => 'nullable|string',
        ]);

        $coach->periods()->create($validated);

        return back()->with('success', 'Period added.');
    }
}
