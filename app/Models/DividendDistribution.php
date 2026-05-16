<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DividendDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tx_hash',
        'total_eth_amount',
        'eth_price_at_time',
        'distributed_at',
        'claimed',
    ];

    protected $casts = [
        'distributed_at' => 'datetime',
        'claimed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
