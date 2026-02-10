<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItem extends Model
{
    protected $guarded = [];

    public function quoteDay(): BelongsTo
    {
        return $this->belongsTo(QuoteDay::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function getLineTotalAttribute(): float
    {
        return $this->sell_price * $this->quantity;
    }

    public function getLineCostAttribute(): float
    {
        return $this->cost_price * $this->quantity;
    }
}
