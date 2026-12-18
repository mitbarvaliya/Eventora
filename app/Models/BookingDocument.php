<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingDocument extends Model
{
    protected $fillable = ['booking_id', 'title', 'file', 'uploaded_by'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
