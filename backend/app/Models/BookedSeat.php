<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class BookedSeat extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'seat_id',
        'showtime_id',
        'booking_id',
        'status',
        'locked_at',
    ];

    /**
     * A booked seat belongs to a seat
     */
    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    /**
     * A booked seat belongs to a showtime
     */
    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }

    /**
     * A booked seat has one ticket
     */
    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }

    /**
     * A booked seat belongs to a booking (nullable)
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Check if seat lock has expired
     */
    public function isLockExpired($minutes = 10)
    {
        if ($this->status !== 'held' || !$this->locked_at) {
            return false;
        }

        return Carbon::parse($this->locked_at)->addMinutes($minutes)->isPast();
    }

    /**
     * Mark seat as booked (after successful payment)
     */
    public function markAsBooked()
    {
        $this->status = 'booked';
        $this->locked_at = null;
        $this->save();
    }

    /**
     * Release a held seat (if payment fails or lock expired)
     */
    public function release()
    {
        $this->delete();
    }
}
