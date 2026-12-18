<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    protected $fillable = [
        'reference', 'event_id', 'name', 'email', 'phone', 'event_type',
        'event_date', 'guests', 'city', 'message', 'status', 'admin_note',
    ];

    protected $casts = ['event_date' => 'date', 'guests' => 'integer'];

    public static array $statuses = ['new', 'contacted', 'confirmed', 'cancelled'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
