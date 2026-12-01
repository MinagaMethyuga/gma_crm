<?php

namespace App\Http\Controllers;

use App\Enums\TeamRole;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Team;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Exception\UnexpectedValueException;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sigHeader,
                config('services.stripe.webhook_secret')
            );
        } catch (SignatureVerificationException|UnexpectedValueException $e) {
            return response('Invalid signature', 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $paymentIntent = $event->data->object;

            if (($paymentIntent->metadata->type ?? null) === 'event_ticket') {
                $eventId = (int) ($paymentIntent->metadata->event_id ?? 0);
                $userId = (int) ($paymentIntent->metadata->user_id ?? 0);

                if ($eventId > 0 && $userId > 0) {
                    EventCheckoutController::reserveSeatFromPayment(
                        $eventId,
                        $userId,
                        $paymentIntent->id,
                        (int) ($paymentIntent->amount_received ?? $paymentIntent->amount ?? 0)
                    );
                }

                return response('OK', 200);
            }

            $orderId = $paymentIntent->metadata->order_id ?? null;

            if ($orderId) {
                $order = Order::find($orderId);

                if ($order) {
                    if ($order->status === 'paid') {
                        return response('OK', 200);
                    }

                    $order->update([
                        'status' => 'paid',
                        'stripe_payment_intent' => $paymentIntent->id,
                    ]);

                    $plan = Plan::find($order->plan_id);
                    $isCorporate = $plan && in_array($plan->slug, ['business', 'executive']);

                    if ($isCorporate && $order->user) {
                        $team = null;
                        if ($order->team_id) {
                            $team = Team::find($order->team_id);
                        } else {
                            $team = $order->user->currentTeam;
                            if (! $team) {
                                $team = Team::create([
                                    'name' => $order->user->company_name ?? $order->user->name."'s Team",
                                    'is_personal' => false,
                                ]);
                                $order->user->teams()->attach($team, ['role' => TeamRole::Owner]);
                                $order->user->update(['current_team_id' => $team->id]);
                            }
                            $order->update(['team_id' => $team->id]);
                        }

                        if ($team) {
                            $maxSeats = $plan->slug === 'executive' ? 15 : 5;
                            $team->update([
                                'plan_id' => $order->plan_id,
                                'plan_subscribed_at' => now(),
                                'max_seats' => $maxSeats,
                                'subscription_status' => 'active',
                                'stripe_checkout_session_id' => $paymentIntent->id,
                            ]);
                        }
                    } elseif ($order->user) {
                        $order->user->update([
                            'plan_id' => $order->plan_id,
                            'plan_subscribed_at' => now(),
                        ]);
                    }
                }
            }
        }

        return response('OK', 200);
    }
}
