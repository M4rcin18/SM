<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FootballMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'season_id',
        'round_id',
        'home_club_id',
        'away_club_id',
        'match_datetime',
        'stadium',
        'attendance',
        'weather',
        'tv_broadcast',
        'home_score',
        'away_score',
        'home_score_ht',
        'away_score_ht',
        'status',
        'referee',
        'match_report',
        'highlight_video_url',
    ];

    protected $casts = [
        'match_datetime' => 'datetime',
        'home_score'     => 'integer',
        'away_score'     => 'integer',
        'home_score_ht'  => 'integer',
        'away_score_ht'  => 'integer',
        'attendance'     => 'integer',
    ];

    // Relationships
    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function round(): BelongsTo
    {
        return $this->belongsTo(Round::class);
    }

    public function homeClub(): BelongsTo
    {
        return $this->belongsTo(Club::class, 'home_club_id');
    }

    public function awayClub(): BelongsTo
    {
        return $this->belongsTo(Club::class, 'away_club_id');
    }

    public function players(): HasMany
    {
        return $this->hasMany(MatchPlayer::class, 'match_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(MatchEvent::class, 'match_id')
            ->orderBy('minute')
            ->orderBy('minute_extra');
    }

    // Scopes
    public function scopeFinished($query)
    {
        return $query->where('status', 'finished');
    }

    public function scopeForClub($query, int $clubId)
    {
        return $query->where('home_club_id', $clubId)
            ->orWhere('away_club_id', $clubId);
    }

    // Computed helpers
    public function getResultForClub(int $clubId): string
    {
        if ($this->home_score === null || $this->away_score === null) {
            return '-';
        }
        if ($clubId === $this->home_club_id) {
            if ($this->home_score > $this->away_score) return 'W';
            if ($this->home_score < $this->away_score) return 'L';
            return 'D';
        }
        if ($this->away_score > $this->home_score) return 'W';
        if ($this->away_score < $this->home_score) return 'L';
        return 'D';
    }

    public function getScoreAttribute(): string
    {
        if ($this->home_score === null) return 'vs';
        return $this->home_score . ' - ' . $this->away_score;
    }

    public function getIsFinishedAttribute(): bool
    {
        return $this->status === 'finished';
    }

    public function getStartingLineupFor(int $clubId)
    {
        return $this->players()
            ->where('club_id', $clubId)
            ->where('is_starting', true)
            ->with('player')
            ->get();
    }

    public function getSubstitutesFor(int $clubId)
    {
        return $this->players()
            ->where('club_id', $clubId)
            ->where('is_starting', false)
            ->with('player')
            ->get();
    }

    public function getGoalEvents()
    {
        return $this->events()
            ->whereIn('event_type', ['goal', 'own_goal', 'penalty_scored'])
            ->with(['player', 'club'])
            ->get();
    }

    public function getCardEvents()
    {
        return $this->events()
            ->whereIn('event_type', ['yellow_card', 'red_card', 'second_yellow'])
            ->with(['player', 'club'])
            ->get();
    }

    public function getSubstitutionEvents()
    {
        return $this->events()
            ->where('event_type', 'substitution_out')
            ->with(['player', 'relatedPlayer', 'club'])
            ->get();
    }
}
