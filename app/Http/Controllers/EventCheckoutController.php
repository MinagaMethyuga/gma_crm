<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventAttendee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class EventCheckoutController extends Controller
{
    public function show(Request $request, Event $event)
    {
        if (! $event->is_paid || ! $event->price || $event->price <= 0) {
            return redirect()->route('member.events');
        }

        $user = $request->user();

        $alreadyRegistered = EventAttendee::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->where('status', 'registered')
            ->exists();

        if ($alreadyRegistered) {
            return redirect()->route('member.events')
                ->with('success', "You already have a reserved seat for '{$event->title}'.");
        }

        if ($event->isFull()) {
            return redirect()->route('member.events')
                ->with('error', "Sorry, '{$event->title}' has reached its seating capacity.");
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $paymentIntent = PaymentIntent::create([
            'amount' => $event->price,
            'currency' => 'usd',
            'metadata' => [
                'type' => 'event_ticket',
                'event_id' => (string) $event->id,
                'user_id' => (string) $user->id,
            ],
            'description' => "Event Ticket: {$event->title}",
        ]);

        return view('events.pay', [
            'event' => $event,
            'clientSecret' => $paymentIntent->client_secret,
            'stripeKey' => config('services.stripe.key'),
            'user' => $user,
        ]);
    }

    public function success(Request $request, Event $event)
    {
        $paymentIntentId = $request->query('payment_intent');

        if (! $paymentIntentId || ! is_string($paymentIntentId)) {
            return redirect()->route('member.events')
                ->with('error', 'Missing payment confirmation. Please try again.');
        }

        $user = $request->user();

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
        } catch (\Throwable $e) {
            return redirect()->route('member.events')
                ->with('error', 'Unable to verify payment with Stripe. Please contact support.');
        }

        if (
            $paymentIntent->status !== 'succeeded'
            || (int) ($paymentIntent->metadata->event_id ?? 0) !== $event->id
            || (int) ($paymentIntent->metadata->user_id ?? 0) !== $user->id
            || (int) $paymentIntent->amount_received < (int) $event->price
        ) {
            return redirect()->route('member.events')
                ->with('error', 'Payment could not be verified for this event.');
        }

        self::reserveSeatFromPayment(
            $event->id,
            $user->id,
            $paymentIntent->id,
            (int) $paymentIntent->amount_received
        );

        return redirect()->route('member.events')
            ->with('success', "Payment successful! Your seat for '{$event->title}' has been reserved.");
    }

    public static function reserveSeatFromPayment(int $eventId, int $userId, string $paymentIntentId, int $amountPaid): EventAttendee
    {
        return DB::transaction(function () use ($eventId, $userId, $paymentIntentId, $amountPaid) {
            Event::where('id', $eventId)->lockForUpdate()->first();

            return EventAttendee::updateOrCreate(
                [
                    'event_id' => $eventId,
                    'user_id' => $userId,
                ],
                [
                    'status' => 'registered',
                    'registered_at' => now(),
                    'stripe_payment_intent' => $paymentIntentId,
                    'amount_paid' => $amountPaid,
                    'payment_status' => 'paid',
                ]
            );
        });
    }
}
