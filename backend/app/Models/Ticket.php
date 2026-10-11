<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'booking_id',
        'booked_seat_id',
        'qr_code_data',
        'issued_at',
        'status',
    ];

    /**
     * A ticket belongs to one booked seat
     */
    public function bookedSeat()
    {
        return $this->belongsTo(BookedSeat::class);
    }

    /**
     * A ticket belongs to one booking
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Mark the ticket as used after scanning
     */
    public function markAsUsed()
    {
        $this->status = 'used';
        $this->save();
    }

    /**
     * Check if ticket is still valid
     */
    public function isValid()
    {
        return $this->status === 'valid';
    }
}
