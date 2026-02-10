<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteDay extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
    ];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class)->orderBy('sort_order');
    }

    public function getDayCostAttribute(): float
    {
        return $this->items->sum(fn ($item) => $item->cost_price * $item->quantity);
    }

    public function getDayPriceAttribute(): float
    {
        return $this->items->sum(fn ($item) => $item->sell_price * $item->quantity);
    }
}
