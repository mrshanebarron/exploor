<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Quote extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'sent_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(QuoteDay::class)->orderBy('day_number');
    }

    public function reservation(): HasOne
    {
        return $this->hasOne(Reservation::class);
    }

    public function recalculateTotals(): void
    {
        $totalCost = 0;
        $totalPrice = 0;

        foreach ($this->days as $day) {
            foreach ($day->items as $item) {
                $totalCost += $item->cost_price * $item->quantity;
                $totalPrice += $item->sell_price * $item->quantity;
            }
        }

        $margin = $totalCost > 0 ? round((($totalPrice - $totalCost) / $totalCost) * 100, 2) : 0;

        $this->update([
            'total_cost' => $totalCost,
            'total_price' => $totalPrice,
            'margin_percent' => $margin,
        ]);
    }

    public function getDurationAttribute(): int
    {
        return $this->days->count();
    }

    public static function generateReference(): string
    {
        $year = date('Y');
        $latest = static::whereYear('created_at', $year)->max('id') ?? 0;
        return 'EXP-' . $year . '-' . str_pad($latest + 1, 4, '0', STR_PAD_LEFT);
    }
}
