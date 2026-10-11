<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hall extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'name',
        'total_seats',
        'cinema_id',
    ];

    /**
     * A hall belongs to one cinema
     */
    public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }

    /**
     * A hall has many seats
     */
    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    /**
     * A hall has many showtimes
     */
    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}
