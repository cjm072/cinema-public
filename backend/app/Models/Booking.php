<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'user_id',
        'showtime_id',
        'booking_time',
        'status',
    ];

    /**
     * A booking belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * A booking belongs to a showtime
     */
    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }

    /**
     * A booking has many booked seats
     */
    public function bookedSeats()
    {
        return $this->hasMany(BookedSeat::class);
    }

    /**
     * A booking has many tickets
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * A booking has one payment
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
