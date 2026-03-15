<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class CompetitionController extends Controller
{
    public function index(): View
    {
        $competitions = Competition::withCount('seasons')->orderBy('name')->get();
        return view('admin.competitions.index', compact('competitions'));
    }

    public function create(): View
    {
        return view('admin.competitions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'short_name'  => 'nullable|string|max:20',
            'country'     => 'required|string|max:100',
            'type'        => 'required|in:league,cup,supercup,friendly,playoff',
            'level'       => 'nullable|integer|min:1|max:10',
            'description' => 'nullable|string',
        ]);

        Competition::create(array_merge($validated, ['slug' => Str::slug($validated['name'])]));

        return redirect()->route('admin.competitions.index')->with('success', 'Competition created.');
    }

    public function edit(Competition $competition): View
    {
        return view('admin.competitions.edit', compact('competition'));
    }

    public function update(Request $request, Competition $competition): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'short_name'  => 'nullable|string|max:20',
            'country'     => 'required|string|max:100',
            'type'        => 'required|in:league,cup,supercup,friendly,playoff',
            'level'       => 'nullable|integer|min:1|max:10',
            'description' => 'nullable|string',
        ]);

        $competition->update($validated);

        return back()->with('success', 'Competition updated.');
    }

    public function destroy(Competition $competition): RedirectResponse
    {
        $competition->delete();
        return redirect()->route('admin.competitions.index')->with('success', 'Competition deleted.');
    }
}
