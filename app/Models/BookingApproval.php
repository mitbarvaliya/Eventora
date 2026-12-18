<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingApproval extends Model
{
    protected $fillable = ['booking_id', 'title', 'description', 'status', 'decision_note', 'decided_at'];

    protected $casts = [
        'decided_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
