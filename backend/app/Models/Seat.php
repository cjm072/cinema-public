<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Seat extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'row',
        'seat_number',
        'seat_type',
        'hall_id',
    ];

    /**
     * A seat belongs to a hall
     */
    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }

    /**
     * A seat has many booked seats (per showtime)
     */
    public function bookedSeats()
    {
        return $this->hasMany(BookedSeat::class);
    }
}
