<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Attributes that can be mass-assigned
    protected $fillable = [
        'title',
        'image_url',
        'description',
        'isActive',
        'price',
    ];

    // Attribute type casting
    protected $casts = [
        'isActive' => 'boolean',
    ];

    // Get all bookings for this gym service
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

}
