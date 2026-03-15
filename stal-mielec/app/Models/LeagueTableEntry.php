<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeagueTableEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'season_id', 'club_id', 'position', 'played',
        'won', 'drawn', 'lost', 'goals_for', 'goals_against',
        'goal_difference', 'points', 'points_deducted', 'form',
    ];

    protected $casts = [
        'position'         => 'integer',
        'played'           => 'integer',
        'won'              => 'integer',
        'drawn'            => 'integer',
        'lost'             => 'integer',
        'goals_for'        => 'integer',
        'goals_against'    => 'integer',
        'goal_difference'  => 'integer',
        'points'           => 'integer',
        'points_deducted'  => 'integer',
    ];

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function getFormResultsAttribute(): array
    {
        if (!$this->form) return [];
        return str_split($this->form);
    }
}
