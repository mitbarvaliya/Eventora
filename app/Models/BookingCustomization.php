<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingCustomization extends Model
{
    protected $fillable = ['booking_id', 'guest_count', 'theme', 'colors', 'menu', 'decor', 'add_ons', 'estimate', 'notes'];

    protected $casts = [
        'colors' => 'array',
        'menu' => 'array',
        'decor' => 'array',
        'add_ons' => 'array',
        'estimate' => 'decimal:2',
        'guest_count' => 'integer',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
