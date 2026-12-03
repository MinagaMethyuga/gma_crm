<?php

namespace App\Http\Controllers;

use App\Mail\EventRegistrationConfirmationMail;
use App\Models\Event;
use App\Models\EventAttendee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
            'amountCents' => $event->price,
            'tierLabel' => 'GMA Member Ticket',
            'successRoute' => route('member.events.checkout.success', $event),
            'backRoute' => route('member.events'),
        ]);
    }

    public function publicShow(Request $request, Event $event)
    {
        if (! $event->is_public || ! $event->is_paid) {
            return redirect()->route('events');
        }

        $user = $request->user();
        $isMember = $user && $user->hasActiveMembership();

        if ($isMember) {
            $alreadyRegistered = EventAttendee::where('event_id', $event->id)
                ->where('user_id', $user->id)
                ->where('status', 'registered')
                ->exists();

            if ($alreadyRegistered) {
                return redirect()->route('events')
                    ->with('success', "You already have a reserved seat for '{$event->title}'.");
            }
        }

        $amountCents = $isMember
            ? (int) $event->price
            : (int) ($event->public_price ?: $event->price);

        if ($amountCents <= 0) {
            return redirect()->route('events');
        }

        if ($event->isFull()) {
            return redirect()->route('events')
                ->with('error', "Sorry, '{$event->title}' has reached its seating capacity.");
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $paymentIntent = PaymentIntent::create([
            'amount' => $amountCents,
            'currency' => 'usd',
            'metadata' => [
                'type' => 'event_ticket',
                'event_id' => (string) $event->id,
                'user_id' => (string) ($user?->id ?? 0),
                'tier' => $isMember ? 'member' : 'visitor',
            ],
            'description' => "Event Ticket: {$event->title}",
        ]);

        return view('events.pay', [
            'event' => $event,
            'clientSecret' => $paymentIntent->client_secret,
            'stripeKey' => config('services.stripe.key'),
            'user' => $user,
            'amountCents' => $amountCents,
            'tierLabel' => $isMember ? 'GMA Member Ticket' : 'General Visitor Ticket',
            'successRoute' => route('events.public.checkout.success', $event),
            'backRoute' => route('events'),
        ]);
    }

    public function publicSuccess(Request $request, Event $event)
    {
        if (! $event->is_public) {
            abort(404);
        }

        $paymentIntentId = $request->query('payment_intent');

        if (! $paymentIntentId || ! is_string($paymentIntentId)) {
            return redirect()->route('events')
                ->with('error', 'Missing payment confirmation. Please try again.');
        }

        $user = $request->user();
        $isMember = $user && $user->hasActiveMembership();
        $expectedAmount = $isMember
            ? (int) $event->price
            : (int) ($event->public_price ?: $event->price);

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
        } catch (\Throwable $e) {
            return redirect()->route('events')
                ->with('error', 'Unable to verify payment with Stripe. Please contact support.');
        }

        if (
            $paymentIntent->status !== 'succeeded'
            || (int) ($paymentIntent->metadata->event_id ?? 0) !== $event->id
            || (int) $paymentIntent->amount_received < $expectedAmount
        ) {
            return redirect()->route('events')
                ->with('error', 'Payment could not be verified for this event.');
        }

        $recipientEmail = null;
        $recipientName = 'Guest';

        if ($user) {
            self::reserveSeatFromPayment(
                $event->id,
                $user->id,
                $paymentIntent->id,
                (int) $paymentIntent->amount_received
            );
            $recipientEmail = $user->email;
            $recipientName = $user->name;
        } else {
            $guestName = trim((string) $request->query('guest_name', 'General Visitor'));
            $guestEmail = trim((string) $request->query('guest_email', ''));

            DB::transaction(function () use ($event, $paymentIntent, $guestName, $guestEmail) {
                Event::where('id', $event->id)->lockForUpdate()->first();

                EventAttendee::updateOrCreate(
                    [
                        'event_id' => $event->id,
                        'stripe_payment_intent' => $paymentIntent->id,
                    ],
                    [
                        'user_id' => null,
                        'guest_name' => $guestName ?: 'General Visitor',
                        'guest_email' => $guestEmail ?: null,
                        'status' => 'registered',
                        'registered_at' => now(),
                        'amount_paid' => (int) $paymentIntent->amount_received,
                        'payment_status' => 'paid',
                    ]
                );
            });

            $recipientEmail = $guestEmail;
            $recipientName = $guestName ?: 'General Visitor';
        }

        if ($recipientEmail && filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($recipientEmail)->send(
                    new EventRegistrationConfirmationMail($event, $recipientName, (int) $paymentIntent->amount_received)
                );
            } catch (\Throwable $e) {
                Log::warning('Failed to send event registration confirmation email', [
                    'event_id' => $event->id,
                    'email' => $recipientEmail,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $redirect = redirect()->route('events')
            ->with('success', "Payment successful! Your seat for '{$event->title}' has been reserved." . ($recipientEmail ? " Confirmation details have been emailed to {$recipientEmail}." : ''));

        if ($event->isVirtual() && $event->meeting_link) {
            $redirect->with('unlocked_meeting_link', $event->meeting_link)
                ->with('unlocked_event_title', $event->title);
        }

        return $redirect;
    }

    public function publicFreeRegister(Request $request, Event $event)
    {
        if (! $event->is_public || ($event->is_paid && $event->price > 0)) {
            abort(404);
        }

        $user = $request->user();

        if ($user) {
            $recipientName = $user->name;
            $recipientEmail = $user->email;
        } else {
            $validated = $request->validate([
                'guest_name' => ['required', 'string', 'max:255'],
                'guest_email' => ['required', 'email', 'max:255'],
            ]);
            $recipientName = $validated['guest_name'];
            $recipientEmail = $validated['guest_email'];
        }

        $full = false;

        DB::transaction(function () use ($event, $user, $recipientName, $recipientEmail, &$full) {
            $lockedEvent = Event::where('id', $event->id)->lockForUpdate()->first();

            $alreadyRegistered = $user
                ? EventAttendee::where('event_id', $lockedEvent->id)->where('user_id', $user->id)->where('status', 'registered')->exists()
                : EventAttendee::where('event_id', $lockedEvent->id)->where('guest_email', $recipientEmail)->where('status', 'registered')->exists();

            if ($alreadyRegistered) {
                return;
            }

            if ($lockedEvent->has_seating_capacity && $lockedEvent->seating_capacity !== null) {
                $registeredCount = EventAttendee::where('event_id', $lockedEvent->id)
                    ->where('status', 'registered')
                    ->count();

                if ($registeredCount >= $lockedEvent->seating_capacity) {
                    $full = true;

                    return;
                }
            }

            EventAttendee::create([
                'event_id' => $lockedEvent->id,
                'user_id' => $user?->id,
                'guest_name' => $user ? null : $recipientName,
                'guest_email' => $user ? null : $recipientEmail,
                'status' => 'registered',
                'registered_at' => now(),
                'payment_status' => 'free',
            ]);
        });

        if ($full) {
            return redirect()->route('events')
                ->with('error', "Sorry, '{$event->title}' has reached its seating capacity.");
        }

        try {
            Mail::to($recipientEmail)->send(
                new EventRegistrationConfirmationMail($event, $recipientName, null)
            );
        } catch (\Throwable $e) {
            Log::warning('Failed to send free event registration confirmation email', [
                'event_id' => $event->id,
                'email' => $recipientEmail,
                'error' => $e->getMessage(),
            ]);
        }

        $redirect = redirect()->route('events')
            ->with('success', "You're registered for '{$event->title}'! Confirmation details have been emailed to {$recipientEmail}.");

        if ($event->isVirtual() && $event->meeting_link) {
            $redirect->with('unlocked_meeting_link', $event->meeting_link)
                ->with('unlocked_event_title', $event->title);
        }

        return $redirect;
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
