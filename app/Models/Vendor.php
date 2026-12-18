<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = ['name', 'type', 'contact_person', 'phone', 'email', 'city', 'address', 'price_from', 'is_active', 'notes'];

    protected $casts = [
        'price_from' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function assignments()
    {
        return $this->hasMany(VendorAssignment::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'vendor_assignments')->withPivot(['role', 'status', 'assigned_date', 'notes'])->withTimestamps();
    }
}
