<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Season extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id',
        'season_name',
        'start_year',
        'end_year',
        'notes',
    ];

    protected $casts = [
        'start_year' => 'integer',
        'end_year'   => 'integer',
    ];

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public function rounds(): HasMany
    {
        return $this->hasMany(Round::class)->orderBy('round_number');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(FootballMatch::class)->orderBy('match_datetime');
    }

    public function leagueTableEntries(): HasMany
    {
        return $this->hasMany(LeagueTableEntry::class)->orderBy('position');
    }
}
