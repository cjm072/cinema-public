<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Showtime extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'movie_id',
        'hall_id',
        'start_time',
        'end_time',
        'price',
    ];

    /**
     * A showtime belongs to one movie
     */
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    /**
     * A showtime belongs to one hall
     */
    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }

    /**
     * A showtime has many booked seats
     */
    public function bookedSeats()
    {
        return $this->hasMany(BookedSeat::class);
    }

    /**
     * A showtime has many bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // /**
    //  * Optionally: get the cinema through hall
    //  */
    // public function cinema()
    // {
    //     return $this->hall->cinema();
    // }
}
