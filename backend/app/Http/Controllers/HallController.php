<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hall;
use App\Models\Seat;
use App\Models\Cinema;
use Illuminate\Support\Facades\DB;

class HallController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Hall::with('cinema')->get()
        );
    }

    /**
     * Display a listing of halls of a specific cinema
     */
    public function hallsByCinema(Cinema $cinema)
    {
        return response()->json(
            $cinema->halls()->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'total_seats' => 'required|integer|min:1',
            'cinema_id' => 'required|exists:cinemas,id',
        ]);

        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'cinema_id'   => 'required|exists:cinemas,id',
                'name'        => 'required|string|max:100',
                'total_seats' => 'required|integer|min:1',
            ]);

            $hall = Hall::create($validated);

            // 2️⃣ Generate seats
            $this->generateSeats($hall);

            DB::commit();

            return response()->json([
                'message' => 'Hall created successfully with seats',
                'hall' => $hall->load('seats')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to create hall',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Auto-generate seats for a hall
     */
    private function generateSeats(Hall $hall)
    {
        $seatsPerRow = 10;
        $totalSeats = $hall->total_seats;

        $rows = ceil($totalSeats / $seatsPerRow);
        $seatCounter = 0;

        for ($rowIndex = 0; $rowIndex < $rows; $rowIndex++) {
            $rowLetter = chr(65 + $rowIndex); // A, B, C...

            for ($seatNumber = 1; $seatNumber <= $seatsPerRow; $seatNumber++) {
                if ($seatCounter >= $totalSeats) {
                    break;
                }

                Seat::create([
                    'row' => $rowLetter,
                    'seat_number' => $seatNumber,
                    'seat_type' => 'standard',
                    'hall_id' => $hall->id,
                ]);

                $seatCounter++;
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Hall $hall)
    {
        return response()->json(
            $hall->load(['cinema', 'seats', 'showtimes'])
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hall $hall)
    {
        $validated = $request->validate([
            'cinema_id'   => 'sometimes|required|exists:cinemas,id',
            'name'        => 'sometimes|required|string|max:100',
            'total_seats' => 'sometimes|required|integer|min:1',
        ]);

        $hall->update($validated);

        return response()->json($hall);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hall $hall)
    {
        if ($hall->showtimes()->exists()) {
            return response()->json([
                'message' => 'Cannot delete hall with existing showtimes'
            ], 409);
        }

        $hall->delete();

        return response()->json([
            'message' => 'Hall deleted successfully'
        ]);
    }

    public function seats(Hall $hall)
    {
        // Load seats related to this hall
        $seats = $hall->seats()->get();

        return response()->json($seats);
    }

}
