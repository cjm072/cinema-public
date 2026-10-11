<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Showtime;

class ShowtimeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Showtime::with(['movie', 'hall.cinema'])->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id'   => 'required|exists:movies,id',
            'hall_id'    => 'required|exists:halls,id',
            'start_time' => 'required|date',
            'end_time'   => 'required|date|after:start_time',
            'price'      => 'required|numeric|min:0',
        ]);

        // Prevent overlapping showtimes in the same hall
        $overlapExists = Showtime::where('hall_id', $validated['hall_id'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                      ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                      ->orWhere(function ($q) use ($validated) {
                          $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                      });
            })
            ->exists();

        if ($overlapExists) {
            return response()->json([
                'message' => 'Showtime overlaps with an existing showtime in this hall'
            ], 409);
        }

        $showtime = Showtime::create($validated);

        return response()->json($showtime, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Showtime $showtime)
    {
        return response()->json(
            $showtime->load(['movie', 'hall.cinema', 'bookedSeats'])
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Showtime $showtime)
    {
        $validated = $request->validate([
            'movie_id'   => 'sometimes|required|exists:movies,id',
            'hall_id'    => 'sometimes|required|exists:halls,id',
            'start_time' => 'sometimes|required|date',
            'end_time'   => 'sometimes|required|date|after:start_time',
            'price'      => 'sometimes|required|numeric|min:0',
        ]);

        // Prevent overlap when updating
        if (isset($validated['hall_id'], $validated['start_time'], $validated['end_time'])) {
            $overlapExists = Showtime::where('hall_id', $validated['hall_id'])
                ->where('id', '!=', $showtime->id)
                ->where(function ($query) use ($validated) {
                    $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhere(function ($q) use ($validated) {
                              $q->where('start_time', '<=', $validated['start_time'])
                                ->where('end_time', '>=', $validated['end_time']);
                          });
                })
                ->exists();

            if ($overlapExists) {
                return response()->json([
                    'message' => 'Updated showtime overlaps with an existing showtime in this hall'
                ], 409);
            }
        }

        $showtime->update($validated);

        return response()->json($showtime);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Showtime $showtime)
    {
        if ($showtime->bookedSeats()->exists() || $showtime->bookings()->exists()) {
            return response()->json([
                'message' => 'Cannot delete showtime with existing bookings'
            ], 409);
        }

        $showtime->delete();

        return response()->json([
            'message' => 'Showtime deleted successfully'
        ]);
    }
}
