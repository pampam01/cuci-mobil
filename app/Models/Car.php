<?php

// app/Models/Car.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Car extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'plate_number', 'type'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}