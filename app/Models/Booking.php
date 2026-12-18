<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'reference', 'portal_token', 'user_id', 'event_id', 'inquiry_id', 'package_id',
        'customer_name', 'email', 'phone', 'event_date', 'event_time', 'venue', 'city', 'guests',
        'base_price', 'customization_price', 'total_price', 'payment_status', 'payment_reference',
        'paid_at', 'status', 'approval_status', 'notes',
    ];

    protected $casts = [
        'event_date' => 'date',
        'paid_at' => 'datetime',
        'base_price' => 'decimal:2',
        'customization_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'guests' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function customization()
    {
        return $this->hasOne(BookingCustomization::class);
    }

    public function tasks()
    {
        return $this->hasMany(BookingTask::class)->orderBy('sort_order')->orderBy('id');
    }

    public function documents()
    {
        return $this->hasMany(BookingDocument::class)->latest();
    }

    public function messages()
    {
        return $this->hasMany(BookingMessage::class)->orderBy('id');
    }

    public function approvals()
    {
        return $this->hasMany(BookingApproval::class)->latest();
    }

    public function assignments()
    {
        return $this->hasMany(VendorAssignment::class);
    }

    public function vendors()
    {
        return $this->belongsToMany(Vendor::class, 'vendor_assignments')->withPivot(['role', 'status', 'assigned_date', 'notes'])->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function notifications()
    {
        return $this->morphMany(AppNotification::class, 'notifiable');
    }

    public function getRouteKeyName(): string
    {
        return 'portal_token';
    }

    public static function isDateBlocked($date, ?string $venue = null, ?int $ignoreId = null): bool
    {
        $booked = static::whereDate('event_date', $date)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->when(filled($venue), fn ($query) => $query->where(function ($q) use ($venue) {
                $q->whereNull('venue')->orWhere('venue', $venue);
            }))
            ->exists();

        if ($booked) {
            return true;
        }

        return AvailabilityBlock::whereDate('date', $date)
            ->when(filled($venue), fn ($query) => $query->where(function ($q) use ($venue) {
                $q->whereNull('venue')->orWhere('venue', $venue);
            }))
            ->exists();
    }

    public function portalUrl(): string
    {
        return url('/portal/'.$this->portal_token);
    }
}
