<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Coach extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    protected $fillable = [
        'full_name',
        'slug',
        'birth_date',
        'birth_place',
        'nationality',
        'nationality_code',
        'photo_path',
        'biography',
    ];

    protected $casts = [
        'birth_date' => 'date',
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

    public function periods(): HasMany
    {
        return $this->hasMany(CoachPeriod::class)->orderBy('start_date');
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo_path
            ? asset('storage/' . $this->photo_path)
            : asset('images/coach-placeholder.svg');
    }
}
