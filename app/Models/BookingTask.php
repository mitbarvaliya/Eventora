<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingTask extends Model
{
    protected $fillable = ['booking_id', 'title', 'description', 'due_date', 'status', 'sort_order'];

    protected $casts = [
        'due_date' => 'date',
        'sort_order' => 'integer',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
