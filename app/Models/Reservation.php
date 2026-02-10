<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $guarded = [];

    protected $casts = [
        'payment_due_date' => 'date',
        'confirmed_at' => 'datetime',
    ];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateReference(): string
    {
        $year = date('Y');
        $latest = static::whereYear('created_at', $year)->max('id') ?? 0;
        return 'RES-' . $year . '-' . str_pad($latest + 1, 4, '0', STR_PAD_LEFT);
    }
}
