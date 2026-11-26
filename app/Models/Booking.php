<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'status',
        'user_id',
        'service_id',
    ];

    // Get the user who made the booking
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Get the booked gym service
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
