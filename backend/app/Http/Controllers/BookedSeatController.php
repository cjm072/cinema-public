<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookedSeat;
use Carbon\Carbon;
use App\Models\Seat;
use App\Models\Showtime;

class BookedSeatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $showtimeId)
    {
        $bookingId = $request->query('booking_id');

        if (!$bookingId) {
            return response()->json([
                'message' => 'booking_id is required'
            ], 400);
        }

        $now = Carbon::now();

        // Get all active seat holds & bookings for this showtime
        $bookedSeats = BookedSeat::where('showtime_id', $showtimeId)
            ->where(function ($query) use ($now) {
                $query->where('status', 'booked')
                      ->orWhere(function ($q) use ($now) {
                          $q->where('status', 'held')
                            ->where('locked_at', '>', $now->subMinutes(10));
                      });
            })
            ->with('seat')
            ->get();

        $lockedByMe = [];
        $locked = [];
        $confirmed = [];

        foreach ($bookedSeats as $bookedSeat) {
            if ($bookedSeat->status === 'booked') {
                $confirmed[] = $bookedSeat->seat;
            } elseif ($bookedSeat->booking_id == $bookingId) {
                $lockedByMe[] = $bookedSeat->seat;
            } else {
                $locked[] = $bookedSeat->seat;
            }
        }

        return response()->json([
            'locked_by_me' => $lockedByMe,
            'locked' => $locked,
            'confirmed' => $confirmed,
        ]);
    }

    /**
     * Lock or unlock a seat using row, seat_number, and showtime_id.
     */
    public function toggleLock(Request $request)
    {
        $validated = $request->validate([
            'booking_id'   => 'required|exists:bookings,id',
            'showtime_id'  => 'required|exists:showtimes,id',
            'row'          => 'required|string',
            'seat_number'  => 'required|integer',
        ]);

        $bookingId  = $validated['booking_id'];
        $showtimeId = $validated['showtime_id'];
        $row        = $validated['row'];
        $seatNumber = $validated['seat_number'];

        // 1. Get showtime
        $showtime = Showtime::findOrFail($showtimeId);

        // 2. Get seat
        $seat = Seat::where('hall_id', $showtime->hall_id)
            ->where('row', $row)
            ->where('seat_number', $seatNumber)
            ->firstOrFail();

        // 3. Always ensure a record exists
        $bookedSeat = BookedSeat::firstOrCreate(
            [
                'seat_id'     => $seat->id,
                'showtime_id' => $showtimeId,
            ],
            [
                'status'     => 'available',
                'booking_id' => null,
                'locked_at'  => null,
            ]
        );

        // 4. Auto-expire held seat
        if ($bookedSeat->status === 'held' && $bookedSeat->isLockExpired()) {
            $bookedSeat->update([
                'status'     => 'available',
                'booking_id' => null,
                'locked_at'  => null,
            ]);
        }

        // 5. Refresh model after possible update
        $bookedSeat->refresh();

        // =========================
        // STATE MACHINE
        // =========================

        // CASE 1: available → held (LOCK)
        if ($bookedSeat->status === 'available') {
            $bookedSeat->update([
                'status'     => 'held',
                'booking_id' => $bookingId,
                'locked_at'  => now(),
            ]);

            return response()->json([
                'status' => 'locked'
            ]);
        }

        // CASE 2: held by same booking → UNLOCK
        if (
            $bookedSeat->status === 'held' &&
            $bookedSeat->booking_id == $bookingId
        ) {
            $bookedSeat->update([
                'status'     => 'available',
                'booking_id' => null,
                'locked_at'  => null,
            ]);

            return response()->json([
                'status' => 'unlocked'
            ]);
        }

        // CASE 3: held by another user
        if (
            $bookedSeat->status === 'held' &&
            $bookedSeat->booking_id != $bookingId
        ) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Seat is locked by another user'
            ], 409);
        }

        // CASE 4: booked (final state)
        if ($bookedSeat->status === 'booked') {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Seat is already booked'
            ], 409);
        }

        return response()->json([
            'status' => 'unknown'
        ], 500);
    }
}