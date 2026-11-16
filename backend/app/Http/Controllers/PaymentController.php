<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Ticket;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $booking = Booking::with(['showtime', 'bookedSeats'])
            ->findOrFail($request->booking_id);

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking is not payable'
            ], 409);
        }

        // Calculate total price
        $pricePerSeat = $booking->showtime->price;
        $seatCount = $booking->bookedSeats->count();

        if ($seatCount === 0) {
            return response()->json([
                'message' => 'Booking has no seats'
            ], 400);
        }

        $amount = (int) round($pricePerSeat * $seatCount * 100);

        Stripe::setApiKey(config('services.stripe.secret'));

        // Check whether this booking already has a payment
        $payment = $booking->payment;

        if ($payment) {

            // Prevent creating another payment for a completed booking
            if ($payment->status === 'completed') {
                return response()->json([
                    'message' => 'This booking has already been paid'
                ], 409);
            }

            // Check whether an existing Stripe PaymentIntent can be reused
            if ($payment->stripe_payment_intent_id) {

                $existingIntent = PaymentIntent::retrieve(
                    $payment->stripe_payment_intent_id
                );

                // Check amount and currency
                if (
                    $existingIntent->amount !== $amount ||
                    strtolower($existingIntent->currency) !== 'myr'
                ) {
                    return response()->json([
                        'message' => 'Payment amount does not match the booking'
                    ], 409);
                }

                // Reuse the existing PaymentIntent if it can accept payment
                if (in_array($existingIntent->status, [
                    'requires_payment_method',
                    'requires_confirmation',
                    'requires_action',
                ])) {

                    // Reset payment status if a previous attempt failed
                    $payment->status = 'pending';
                    $payment->payment_time = null;
                    $payment->save();

                    return response()->json([
                        'client_secret' => $existingIntent->client_secret,
                    ]);
                }

                // Payment is already processing or succeeded.
                // Wait for the webhook to update the database.
                if (in_array($existingIntent->status, [
                    'processing',
                    'succeeded',
                ])) {
                    return response()->json([
                        'message' => 'Payment is already being processed'
                    ], 409);
                }
            }
        }

        // Create a new PaymentIntent if no reusable one exists
        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'myr',
            'automatic_payment_methods' => [
                'enabled' => true
            ],
            'metadata' => [
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
            ],
        ]);

        // Create or update the existing payment record
        Payment::updateOrCreate(
            [
                'booking_id' => $booking->id,
            ],
            [
                'amount' => $amount / 100,
                'method' => 'stripe',
                'status' => 'pending',
                'payment_time' => null,
                'stripe_payment_intent_id' => $paymentIntent->id,
            ]
        );

        return response()->json([
            'client_secret' => $paymentIntent->client_secret,
        ]);
    }


    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        // Verify that the request really came from Stripe
        try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                config('services.stripe.webhook_secret')
            );
        } catch (\UnexpectedValueException $e) {
            return response()->json([
                'message' => 'Invalid payload'
            ], 400);
        } catch (SignatureVerificationException $e) {
            return response()->json([
                'message' => 'Invalid Stripe signature'
            ], 400);
        }

        // Handle the event
        switch ($event->type) {
        
        case 'payment_intent.succeeded':

            $paymentIntent = $event->data->object;

            DB::transaction(function () use ($paymentIntent) {

                // Find and lock the payment record
                $payment = Payment::where(
                    'stripe_payment_intent_id',
                    $paymentIntent->id
                )->lockForUpdate()->first();

                if (!$payment || $payment->isCompleted()) {
                    return;
                }

                // Verify amount and currency
                $expectedAmount = (int) round(
                    (float) $payment->amount * 100
                );

                if (
                    $paymentIntent->amount_received !== $expectedAmount ||
                    strtolower($paymentIntent->currency) !== 'myr'
                ) {
                    return;
                }

                // Find the associated booking
                $booking = $payment->booking;

                if (!$booking) {
                    return;
                }

                // Mark payment as completed
                $payment->markCompleted();

                // Confirm booking
                $booking->status = 'confirmed';
                $booking->save();

                // Get all held or already-booked seats
                $bookedSeats = $booking->bookedSeats()
                    ->whereIn('status', ['held', 'booked'])
                    ->with('ticket')
                    ->get();

                foreach ($bookedSeats as $seat) {

                    // Mark seat as booked
                    $seat->update([
                        'status' => 'booked',
                        'locked_at' => null,
                    ]);

                    // Create ticket only if it doesn't already exist
                    if (!$seat->ticket) {
                        Ticket::create([
                            'booking_id' => $booking->id,
                            'booked_seat_id' => $seat->id,
                            'qr_code_data' => (string) Str::uuid(),
                            'issued_at' => now(),
                            'status' => 'valid',
                        ]);
                    }
                }
            });

            break;

            case 'payment_intent.payment_failed':

                $paymentIntent = $event->data->object;

                $payment = Payment::where(
                    'stripe_payment_intent_id',
                    $paymentIntent->id
                )->first();

                if ($payment && $payment->status === 'pending') {
                    $payment->markFailed();
                }

                break;
        }

        return response()->json([
            'message' => 'Webhook handled successfully'
        ], 200);
    }

    public function getPaymentStatus(Request $request, $bookingId)
    {
        $booking = Booking::where('user_id', $request->user()->id)
            ->with('payment')
            ->findOrFail($bookingId);

        if (!$booking->payment) {
            return response()->json([
                'status' => 'not_found',
                'booking_status' => $booking->status,
            ]);
        }

        return response()->json([
            'status' => $booking->payment->status,
            'booking_status' => $booking->status,
        ]);
    }
}
