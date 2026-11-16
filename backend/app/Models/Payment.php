<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'booking_id',
        'amount',
        'method',
        'status',
        'payment_time',
        'stripe_payment_intent_id',
    ];

    protected $dates = [
        'payment_time',
        'created_at',
        'updated_at',
    ];

    /**
     * A payment belongs to a booking
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Mark payment as completed
     */
    public function markCompleted()
    {
        $this->status = 'completed';
        $this->payment_time = now();
        $this->save();
    }

    /**
     * Mark payment as failed
     */
    public function markFailed()
    {
        $this->status = 'failed';
        $this->payment_time = now();
        $this->save();
    }

    /**
     * Check if payment is completed
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }
}
