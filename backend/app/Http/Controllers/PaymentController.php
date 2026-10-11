<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Booking;

class PaymentController extends Controller
{
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $booking = Booking::with('bookedSeats.showtime')->findOrFail($request->booking_id);

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking is not payable'
            ], 409);
        }

        // Calculate total price
        $pricePerSeat = $booking->showtime->price;
        $seatCount = $booking->bookedSeats()->count();
        $amount = $pricePerSeat * $seatCount * 100; // cents

        Stripe::setApiKey(config('services.stripe.secret'));

        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'myr',
            'automatic_payment_methods' => ['enabled' => true],
            'metadata' => [
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
            ],
        ]);

        return response()->json([
            'client_secret' => $paymentIntent->client_secret,
        ]);
    }
}
