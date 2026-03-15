<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerTransfer extends Model
{
    use HasFactory;

    const TYPES = [
        'permanent'     => 'Permanent Transfer',
        'loan'          => 'Loan',
        'loan_to_buy'   => 'Loan with Option to Buy',
        'free'          => 'Free Transfer',
        'end_of_contract' => 'End of Contract',
        'youth'         => 'Youth Academy',
    ];

    protected $fillable = [
        'player_id',
        'from_club_id',
        'to_club_id',
        'transfer_fee',
        'transfer_type',
        'transfer_date',
        'source',
        'notes',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'transfer_fee'  => 'decimal:2',
    ];

    // Relationships
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function fromClub(): BelongsTo
    {
        return $this->belongsTo(Club::class, 'from_club_id');
    }

    public function toClub(): BelongsTo
    {
        return $this->belongsTo(Club::class, 'to_club_id');
    }

    // Helpers
    public function getTransferTypeLabelAttribute(): string
    {
        return self::TYPES[$this->transfer_type] ?? $this->transfer_type;
    }

    public function getFormattedFeeAttribute(): string
    {
        if (!$this->transfer_fee || $this->transfer_fee == 0) {
            return match($this->transfer_type) {
                'free'           => 'Free transfer',
                'end_of_contract' => 'End of contract',
                'youth'          => 'Youth',
                default          => 'Undisclosed',
            };
        }

        if ($this->transfer_fee >= 1_000_000) {
            return '€' . number_format($this->transfer_fee / 1_000_000, 2) . 'M';
        }

        if ($this->transfer_fee >= 1_000) {
            return '€' . number_format($this->transfer_fee / 1_000, 1) . 'K';
        }

        return '€' . number_format($this->transfer_fee, 0);
    }
}
