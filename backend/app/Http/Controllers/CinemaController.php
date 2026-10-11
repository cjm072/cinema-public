<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Ticket;
use Carbon\Carbon;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();

        return response()->json($cinemas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postcode' => [
                'required',
                'string',
                'size:5', // must be exactly 5 characters
                'regex:/^[0-9]{5}$/' // only digits
            ],
        ]);

        // Create cinema
        $cinema = Cinema::create($validated);

        return response()->json($cinema, 201); // 201 = Created
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        return response()->json($cinema);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema)
    {
        // Validate input (sometimes = optional)
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'street' => 'sometimes|required|string|max:255',
            'city' => 'sometimes|required|string|max:100',
            'state' => 'sometimes|required|string|max:100',
            'postcode' => [
                'sometimes',
                'required',
                'string',
                'size:5',                // must be exactly 5 characters
                'regex:/^[0-9]{5}$/'     // only digits
            ],
        ]);

        // Update cinema
        $cinema->update($validated);

        return response()->json($cinema);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cinema $cinema)
    {
        $cinema->delete();

        return response()->json([
            'message' => 'Cinema deleted successfully.'
        ]);
    }

    public function dashboard(Cinema $cinema)
    {
        return response()->json([
            'movies' => Movie::count(),

            'halls' => $cinema->halls()->count(),

            'showtimes_today' => $cinema->halls()
                ->join('showtimes', 'halls.id', '=', 'showtimes.hall_id')
                ->whereDate('showtimes.start_time', Carbon::today())
                ->count(),
            
            'tickets_sold_today' => Ticket::whereHas('booking.showtime.hall', function ($query) use ($cinema) {
                    $query->where('cinema_id', $cinema->id);
                })
                ->whereDate('used_at', Carbon::today())
                ->count(),
        ]);
    }
}
