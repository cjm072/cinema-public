<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Showtime;

class ShowtimeController extends Controller
{
    /**
     * Display a listing of showtimes by cinema.
     */
    public function showtimesByCinema($cinemaId)
    {
        return response()->json(
            Showtime::with(['movie', 'hall.cinema'])
            ->whereHas('hall', function ($query) use ($cinemaId) {
                $query->where('cinema_id', $cinemaId);
            })->get()
        );
    }
}