<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Booking::with(['user', 'showtime'])
                ->orderBy('created_at', 'desc')
                ->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'showtime_id' => 'required|exists:showtimes,id',
        ]);

        // Check if pending booking already exists
        $existingBooking = Booking::where('user_id', $validated['user_id'])
            ->where('showtime_id', $validated['showtime_id'])
            ->where('status', 'pending')
            ->first();

        if ($existingBooking) {
            return response()->json([
                'message' => 'Pending booking already exists',
                'booking' => $existingBooking,
            ]);
        }

        // Create new booking
        $booking = Booking::create([
            'user_id'      => $validated['user_id'],
            'showtime_id'  => $validated['showtime_id'],
            'booking_time'=> Carbon::now(),
            'status'       => 'pending',
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => $booking,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $booking->load([
            'user',
            'showtime.movie',
            'showtime.hall.cinema',
            'bookedSeats.seat',
            'payment',
        ]);

        // 1. Expire old held seats
        foreach ($booking->bookedSeats as $seat) {
            if (
                $seat->status === 'held' &&
                $seat->isLockExpired()
            ) {
                $seat->update([
                    'status'     => 'available',
                    'booking_id' => null,
                    'locked_at'  => null,
                ]);
            }
        }

        // 2. Reload fresh data after cleanup
        $booking->load([
            'bookedSeats.seat',
        ]);

        // 3. Calculate total ONLY for valid seats
        $seatCount = $booking->bookedSeats
            ->where('status', '!=', 'available')
            ->count();

        $total = $seatCount * $booking->showtime->price;

        return response()->json([
            'booking' => $booking,
            'total'   => $total,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'sometimes|required|in:pending,confirmed,cancelled',
        ]);

        $booking->update($validated);

        return response()->json($booking);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        if ($booking->status === 'confirmed') {
            return response()->json([
                'message' => 'Cannot delete a confirmed booking'
            ], 409);
        }

        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted successfully'
        ]);
    }

    public function confirmPayment(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking already processed'
            ], 409);
        }

        // 1. confirm booking
        $booking->update([
            'status' => 'confirmed'
        ]);

        // 2. confirm seats
        foreach ($booking->bookedSeats as $seat) {
            $seat->update([
                'status' => 'booked',
                'locked_at' => null
            ]);

            // create ticket
            if (!$seat->ticket) {
                Ticket::create([
                    'booking_id'    => $booking->id,
                    'booked_seat_id'=> $seat->id,
                    'qr_code_data'  => Str::uuid(),
                    'issued_at'     => now(),
                    'status'        => 'valid',
                ]);
            }
        }

        return response()->json([
            'message' => 'Booking confirmed successfully',
            'booking' => $booking->fresh(['bookedSeats.seat'])
        ]);
    }
}
