<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Round extends Model
{
    use HasFactory;

    protected $fillable = [
        'season_id',
        'round_number',
        'round_name',
        'round_date',
    ];

    protected $casts = [
        'round_date' => 'date',
    ];

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(FootballMatch::class)->orderBy('match_datetime');
    }

    public function getLabelAttribute(): string
    {
        return $this->round_name ?? ('Round ' . $this->round_number);
    }
}
