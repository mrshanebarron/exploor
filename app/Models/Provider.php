<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    protected $guarded = [];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function quoteItems(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function getMarginAttribute(): float
    {
        if ($this->services->isEmpty()) return 0;
        $totalCost = $this->services->sum('cost_price');
        $totalSell = $this->services->sum('sell_price');
        return $totalCost > 0 ? round((($totalSell - $totalCost) / $totalCost) * 100, 1) : 0;
    }
}
