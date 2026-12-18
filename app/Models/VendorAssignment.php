<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorAssignment extends Model
{
    protected $fillable = ['booking_id', 'vendor_id', 'role', 'assigned_date', 'status', 'notes'];

    protected $casts = [
        'assigned_date' => 'date',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
