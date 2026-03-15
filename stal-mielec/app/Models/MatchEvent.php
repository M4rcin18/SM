<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchEvent extends Model
{
    use HasFactory;

    const EVENT_TYPES = [
        'goal'             => 'Goal',
        'own_goal'         => 'Own Goal',
        'assist'           => 'Assist',
        'yellow_card'      => 'Yellow Card',
        'red_card'         => 'Red Card',
        'second_yellow'    => 'Second Yellow (Red)',
        'substitution_in'  => 'Substitution In',
        'substitution_out' => 'Substitution Out',
        'penalty_scored'   => 'Penalty Scored',
        'penalty_missed'   => 'Penalty Missed',
        'var_decision'     => 'VAR Decision',
    ];

    const EVENT_ICONS = [
        'goal'             => '⚽',
        'own_goal'         => '⚽',
        'yellow_card'      => '🟨',
        'red_card'         => '🟥',
        'second_yellow'    => '🟨🟥',
        'substitution_in'  => '↑',
        'substitution_out' => '↓',
        'penalty_scored'   => '⚽ (P)',
        'penalty_missed'   => '✗ (P)',
    ];

    protected $fillable = [
        'match_id',
        'player_id',
        'club_id',
        'event_type',
        'minute',
        'minute_extra',
        'related_player_id',
        'additional_data',
    ];

    protected $casts = [
        'minute'          => 'integer',
        'minute_extra'    => 'integer',
        'additional_data' => 'array',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(FootballMatch::class, 'match_id');
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function relatedPlayer(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'related_player_id');
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function getMinuteLabelAttribute(): string
    {
        if ($this->minute_extra) {
            return $this->minute . "+{$this->minute_extra}'";
        }
        return $this->minute . "'";
    }

    public function getIconAttribute(): string
    {
        return self::EVENT_ICONS[$this->event_type] ?? '•';
    }

    public function getLabelAttribute(): string
    {
        return self::EVENT_TYPES[$this->event_type] ?? $this->event_type;
    }
}
