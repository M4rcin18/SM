<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoachPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'coach_id',
        'club_id',
        'start_date',
        'end_date',
        'role',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class);
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function getIsActiveAttribute(): bool
    {
        return is_null($this->end_date) || $this->end_date->isFuture();
    }

    public function getDurationAttribute(): string
    {
        $start = $this->start_date;
        $end   = $this->end_date ?? now();

        $years  = $start->diffInYears($end);
        $months = $start->copy()->addYears($years)->diffInMonths($end);

        if ($years > 0) {
            return $years . ' yr' . ($years > 1 ? 's' : '')
                . ($months > 0 ? ', ' . $months . ' mo' : '');
        }

        return $months . ' month' . ($months !== 1 ? 's' : '');
    }
}
