<?php

use App\Enums\UserRole;
use App\Http\Controllers\EventCheckoutController;
use App\Mail\EventRegistrationConfirmationMail;
use App\Models\Event;
use App\Models\EventAttendee;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('admin can create a paid event with description and price in cents', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $response = $this->actingAs($admin)->postJson(route('admin.events.store'), [
        'title' => 'Global Mobile Summit',
        'description' => 'Annual gathering for secondary mobile leaders.',
        'start_date' => now()->addDays(10)->toDateTimeString(),
        'event_type' => 'gma',
        'format' => 'physical',
        'has_seating_capacity' => true,
        'seating_capacity' => 50,
        'is_paid' => true,
        'price' => '49.99',
    ]);

    $response->assertOk()
        ->assertJsonPath('event.title', 'Global Mobile Summit')
        ->assertJsonPath('event.description', 'Annual gathering for secondary mobile leaders.')
        ->assertJsonPath('event.is_paid', true)
        ->assertJsonPath('event.price', 4999)
        ->assertJsonPath('event.formatted_price', '$49.99');

    $this->assertDatabaseHas('events', [
        'title' => 'Global Mobile Summit',
        'description' => 'Annual gathering for secondary mobile leaders.',
        'is_paid' => true,
        'price' => 4999,
    ]);
});

test('admin creating a paid event without a price fails validation', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $response = $this->actingAs($admin)->postJson(route('admin.events.store'), [
        'title' => 'Paid Event Missing Price',
        'start_date' => now()->addDays(5)->toDateTimeString(),
        'event_type' => 'gma',
        'format' => 'physical',
        'is_paid' => true,
    ]);

    expect($response->status())->toBeIn([302, 422]);
    $this->assertDatabaseMissing('events', [
        'title' => 'Paid Event Missing Price',
    ]);
});

test('member cannot bypass payment on paid event via free rsvp endpoint', function () {
    $plan = Plan::create([
        'name' => 'Individual',
        'slug' => 'individual',
        'price_monthly' => 5000,
    ]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $member = User::factory()->create([
        'role' => UserRole::Member,
        'plan_id' => $plan->id,
        'plan_subscribed_at' => now(),
    ]);

    $event = Event::create([
        'user_id' => $admin->id,
        'title' => 'VIP Gala',
        'description' => 'Exclusive dinner.',
        'start_date' => now()->addDays(7),
        'event_type' => 'gma',
        'is_paid' => true,
        'price' => 7500,
    ]);

    $response = $this->actingAs($member)->postJson(route('member.events.rsvp', $event));

    $response->assertStatus(422)
        ->assertJsonPath('requires_payment', true)
        ->assertJsonPath('checkout_url', route('member.events.checkout', $event));

    expect(EventAttendee::where('event_id', $event->id)->where('user_id', $member->id)->exists())->toBeFalse();
});

test('reserving seat from verified payment records paid attendee idempotently', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $member = User::factory()->create(['role' => UserRole::Member]);

    $event = Event::create([
        'user_id' => $admin->id,
        'title' => 'Paid Workshop',
        'description' => 'Hands-on diagnostics workshop.',
        'start_date' => now()->addDays(3),
        'event_type' => 'gma',
        'is_paid' => true,
        'price' => 2500,
    ]);

    EventCheckoutController::reserveSeatFromPayment($event->id, $member->id, 'pi_test_123', 2500);
    EventCheckoutController::reserveSeatFromPayment($event->id, $member->id, 'pi_test_123', 2500);

    expect(EventAttendee::where('event_id', $event->id)->where('user_id', $member->id)->count())->toBe(1);
    $this->assertDatabaseHas('event_attendees', [
        'event_id' => $event->id,
        'user_id' => $member->id,
        'status' => 'registered',
        'stripe_payment_intent' => 'pi_test_123',
        'amount_paid' => 2500,
        'payment_status' => 'paid',
    ]);
});

test('paid virtual event meeting link is hidden until member completes payment', function () {
    $plan = Plan::create([
        'name' => 'Individual',
        'slug' => 'individual-virtual',
        'price_monthly' => 5000,
    ]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $member = User::factory()->create([
        'role' => UserRole::Member,
        'plan_id' => $plan->id,
        'plan_subscribed_at' => now(),
    ]);

    $secretMeetingUrl = 'https://zoom.us/j/99887766554';

    $this->actingAs($admin)->postJson(route('admin.events.store'), [
        'title' => 'Virtual Paid Masterclass',
        'description' => 'Live Zoom masterclass.',
        'start_date' => now()->addDays(4)->toDateTimeString(),
        'event_type' => 'gma',
        'format' => 'virtual',
        'meeting_link' => $secretMeetingUrl,
        'is_paid' => true,
        'price' => '29.00',
    ])->assertOk();

    $event = Event::where('title', 'Virtual Paid Masterclass')->firstOrFail();

    // Before payment: hidden from model check and HTML
    expect($event->canViewMeetingLink($member))->toBeFalse();
    $this->actingAs($member)->get(route('member.events'))
        ->assertOk()
        ->assertDontSee($secretMeetingUrl);

    // After verified payment: unlocked
    EventCheckoutController::reserveSeatFromPayment($event->id, $member->id, 'pi_virtual_123', 2900);

    expect($event->canViewMeetingLink($member))->toBeTrue();
    $this->actingAs($member)->get(route('member.events'))
        ->assertOk()
        ->assertSee($secretMeetingUrl);
});

test('public paid events support member and visitor prices and appear on public events page while private events stay hidden', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $this->actingAs($admin)->postJson(route('admin.events.store'), [
        'title' => 'GMA Public Summit',
        'description' => 'Open to members and general visitors.',
        'start_date' => now()->addDays(12)->toDateTimeString(),
        'event_type' => 'gma',
        'format' => 'physical',
        'address' => 'Dubai World Trade Center',
        'is_public' => true,
        'is_paid' => true,
        'price' => '49.00',
        'public_price' => '99.00',
    ])->assertOk()
        ->assertJsonPath('event.is_public', true)
        ->assertJsonPath('event.price', 4900)
        ->assertJsonPath('event.public_price', 9900);

    Event::create([
        'user_id' => $admin->id,
        'title' => 'Members Only Roundtable',
        'start_date' => now()->addDays(14),
        'event_type' => 'gma',
        'format' => 'physical',
        'is_public' => false,
    ]);

    $this->get(route('events'))
        ->assertOk()
        ->assertSee('GMA Public Summit')
        ->assertSee('$49.00')
        ->assertSee('$99.00')
        ->assertDontSee('Members Only Roundtable');
});

test('non-member registering for a public virtual event receives confirmation email with meeting link', function () {
    Mail::fake();

    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $meetingLink = 'https://zoom.us/j/1234567890';

    $event = Event::create([
        'user_id' => $admin->id,
        'title' => 'Open Virtual Briefing',
        'description' => 'Live Q&A on secondary mobile trends.',
        'start_date' => now()->addDays(6),
        'event_type' => 'gma',
        'format' => 'virtual',
        'meeting_link' => $meetingLink,
        'is_public' => true,
        'is_paid' => false,
    ]);

    $this->post(route('events.public.register', $event), [
        'guest_name' => 'Alex Rivera',
        'guest_email' => 'alex@example.com',
    ])->assertRedirect(route('events'));

    $this->assertDatabaseHas('event_attendees', [
        'event_id' => $event->id,
        'user_id' => null,
        'guest_name' => 'Alex Rivera',
        'guest_email' => 'alex@example.com',
        'status' => 'registered',
        'payment_status' => 'free',
    ]);

    Mail::assertSent(EventRegistrationConfirmationMail::class, function (EventRegistrationConfirmationMail $mail) use ($event, $meetingLink) {
        return $mail->hasTo('alex@example.com')
            && $mail->event->id === $event->id
            && str_contains($mail->render(), $meetingLink)
            && str_contains($mail->render(), 'Open Virtual Briefing');
    });
});
