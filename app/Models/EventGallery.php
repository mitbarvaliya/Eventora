<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventGallery extends Model
{
    protected $fillable = ['event_id', 'image', 'caption', 'tags', 'sort_order', 'is_approved', 'client_approved'];

    protected $casts = [
        'tags' => 'array',
        'is_approved' => 'boolean',
        'client_approved' => 'boolean',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
