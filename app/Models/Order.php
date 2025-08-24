<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'queue_number',
        'status',
        'paid_at',
        'wash_started_at',
        'completed_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'wash_started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
    
    // Setiap Order pasti dimiliki oleh satu Car
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}