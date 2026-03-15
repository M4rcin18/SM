<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Player extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    const POSITIONS = [
        'GK'  => 'Goalkeeper',
        'DEF' => 'Defender',
        'MID' => 'Midfielder',
        'FWD' => 'Forward',
    ];

    const STATUSES = [
        'active'   => 'Active',
        'inactive' => 'Inactive',
        'loan'     => 'On Loan',
    ];

    protected $fillable = [
        'full_name',
        'slug',
        'birth_date',
        'birth_place',
        'nationality',
        'nationality_code',
        'height',
        'position',
        'shirt_number',
        'status_in_club',
        'photo_path',
        'biography',
        'is_stal_mielec_legend',
    ];

    protected $casts = [
        'birth_date'           => 'date',
        'is_stal_mielec_legend' => 'boolean',
        'height'               => 'integer',
        'shirt_number'         => 'integer',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('full_name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Relationships
    public function transfers(): HasMany
    {
        return $this->hasMany(PlayerTransfer::class)->orderBy('transfer_date');
    }

    public function matchPlayers(): HasMany
    {
        return $this->hasMany(MatchPlayer::class);
    }

    public function matchEvents(): HasMany
    {
        return $this->hasMany(MatchEvent::class);
    }

    // Computed attributes
    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    public function getPositionLabelAttribute(): string
    {
        return self::POSITIONS[$this->position] ?? $this->position ?? 'Unknown';
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo_path
            ? asset('storage/' . $this->photo_path)
            : asset('images/player-placeholder.svg');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status_in_club', 'active');
    }

    public function scopePosition($query, string $position)
    {
        return $query->where('position', $position);
    }

    public function scopeLegends($query)
    {
        return $query->where('is_stal_mielec_legend', true);
    }
}
