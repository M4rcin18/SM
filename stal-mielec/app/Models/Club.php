<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Club extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'short_name',
        'city',
        'stadium',
        'stadium_address',
        'founded_year',
        'logo_path',
        'primary_color',
        'secondary_color',
        'description',
        'is_main_club',
    ];

    protected $casts = [
        'is_main_club' => 'boolean',
        'founded_year' => 'integer',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Relationships
    public function homeMatches(): HasMany
    {
        return $this->hasMany(FootballMatch::class, 'home_club_id');
    }

    public function awayMatches(): HasMany
    {
        return $this->hasMany(FootballMatch::class, 'away_club_id');
    }

    public function coachPeriods(): HasMany
    {
        return $this->hasMany(CoachPeriod::class);
    }

    public function transfersFrom(): HasMany
    {
        return $this->hasMany(PlayerTransfer::class, 'from_club_id');
    }

    public function transfersTo(): HasMany
    {
        return $this->hasMany(PlayerTransfer::class, 'to_club_id');
    }

    public function leagueTableEntries(): HasMany
    {
        return $this->hasMany(LeagueTableEntry::class);
    }

    // Scopes
    public function scopeMain($query)
    {
        return $query->where('is_main_club', true);
    }

    // Helpers
    public function getAllMatchesQuery()
    {
        return FootballMatch::where('home_club_id', $this->id)
            ->orWhere('away_club_id', $this->id);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path
            ? asset('storage/' . $this->logo_path)
            : asset('images/club-placeholder.svg');
    }
}
