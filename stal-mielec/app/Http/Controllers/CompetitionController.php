<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::withCount('seasons')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        return view('competitions.index', compact('competitions'));
    }

    public function show(Competition $competition)
    {
        $competition->load(['seasons' => fn($q) => $q->orderByDesc('start_year')]);
        $title = $competition->name . ' | Stal Mielec Archive';

        return view('competitions.show', compact('competition', 'title'));
    }
}
