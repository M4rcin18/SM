<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class ClubController extends Controller
{
    public function index(): View
    {
        $clubs = Club::orderBy('name')->paginate(25);
        return view('admin.clubs.index', compact('clubs'));
    }

    public function create(): View
    {
        return view('admin.clubs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:150',
            'short_name'       => 'nullable|string|max:10',
            'city'             => 'required|string|max:100',
            'stadium'          => 'nullable|string|max:200',
            'stadium_address'  => 'nullable|string|max:300',
            'founded_year'     => 'nullable|integer|min:1800|max:2100',
            'primary_color'    => 'nullable|string|max:7',
            'secondary_color'  => 'nullable|string|max:7',
            'description'      => 'nullable|string',
            'is_main_club'     => 'boolean',
        ]);

        Club::create(array_merge($validated, [
            'slug'         => Str::slug($validated['name']),
            'is_main_club' => $request->boolean('is_main_club'),
        ]));

        return redirect()->route('admin.clubs.index')->with('success', 'Club created.');
    }

    public function edit(Club $club): View
    {
        return view('admin.clubs.edit', compact('club'));
    }

    public function update(Request $request, Club $club): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:150',
            'short_name'       => 'nullable|string|max:10',
            'city'             => 'required|string|max:100',
            'stadium'          => 'nullable|string|max:200',
            'stadium_address'  => 'nullable|string|max:300',
            'founded_year'     => 'nullable|integer|min:1800|max:2100',
            'primary_color'    => 'nullable|string|max:7',
            'secondary_color'  => 'nullable|string|max:7',
            'description'      => 'nullable|string',
            'is_main_club'     => 'boolean',
        ]);

        $club->update(array_merge($validated, [
            'is_main_club' => $request->boolean('is_main_club'),
        ]));

        return back()->with('success', 'Club updated.');
    }

    public function destroy(Club $club): RedirectResponse
    {
        $club->delete();
        return redirect()->route('admin.clubs.index')->with('success', 'Club deleted.');
    }
}
