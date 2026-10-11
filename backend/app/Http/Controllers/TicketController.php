<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function userTickets(Request $request)
    {
        $user = $request->user();

        $tickets = Ticket::with([
                'booking.showtime.movie',
                'booking.showtime.hall.cinema',
                'bookedSeat.seat',
            ])
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get()
            ->groupBy('booking_id');

        $result = [];

        foreach ($tickets as $bookingId => $bookingTickets) {

            $firstTicket = $bookingTickets->first();

            $booking = $firstTicket->booking;

            $result[] = [
                'id' => $booking->id,

                'movie' => [
                    'title' => $booking->showtime->movie->title,
                    'poster_url' => $booking->showtime->movie->poster_url,
                ],

                'cinema' => $booking->showtime->hall->cinema->name,
                'hall' => $booking->showtime->hall->name,
                'date' => explode(' ', $booking->showtime->start_time)[0],
                'time' => explode(' ', $booking->showtime->start_time)[1],

                'tickets' => $bookingTickets->map(function ($ticket) {

                    return [
                        'id' => $ticket->id,
                        'status' => $ticket->status,

                        // frontend generates QR image
                        'qr_code_data' => $ticket->qr_code_data,

                        'seat' => [
                            'row' => $ticket->bookedSeat->seat->row,
                            'seat_number' => $ticket->bookedSeat->seat->seat_number,
                        ]
                    ];

                })->values()
            ];
        }

        return response()->json($result);
    }

    public function scanTicket(Request $request)
    {
        $request->validate([
            'qr_code_data' => 'required|string',
        ]);

        $ticket = Ticket::with([
                'booking.showtime.movie',
                'booking.showtime.hall.cinema',
                'bookedSeat.seat',
            ])
            ->where('qr_code_data', $request->qr_code_data)
            ->first();

        if (!$ticket) {
            return response()->json([
                'message' => 'Invalid ticket.'
            ], 404);
        }

        if ($ticket->status === 'used') {
            return response()->json([
                'message' => 'Ticket has already been used.'
            ], 409);
        }

        $ticket->status = 'used';
        $ticket->used_at = now();
        $ticket->save();

        return response()->json([
            'message' => 'Ticket verified successfully.',
            'ticket' => [
                'id' => $ticket->id,
                'movie' => $ticket->booking->showtime->movie->title,
                'cinema' => $ticket->booking->showtime->hall->cinema->name,
                'hall' => $ticket->booking->showtime->hall->name,
                'date' => explode(' ', $ticket->booking->showtime->start_time)[0],
                'time' => explode(' ', $ticket->booking->showtime->start_time)[1],
                'seat' => [
                    'row' => $ticket->bookedSeat->seat->row,
                    'seat_number' => $ticket->bookedSeat->seat->seat_number,
                ],
                'status' => $ticket->status,
            ]
        ]);
    }
}