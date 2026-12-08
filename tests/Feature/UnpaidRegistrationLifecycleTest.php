<?php

use App\Enums\UserRole;
use App\Mail\UnpaidRegistrationReminderMail;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('unpaid member receives 24h, 7d, and 13d reminders and is deleted on day 14', function () {
    Mail::fake();

    $user = User::factory()->create([
        'role' => UserRole::Member,
        'plan_id' => null,
        'created_at' => now(),
    ]);

    // Before 24h: no email
    $this->travel(12)->hours();
    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();
    Mail::assertNothingSent();

    // At 24h: Email 1 sent once
    $this->travel(13)->hours();
    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();
    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();

    Mail::assertSent(UnpaidRegistrationReminderMail::class, 1);
    Mail::assertSent(UnpaidRegistrationReminderMail::class, fn ($m) => $m->hasTo($user->email) && $m->viewName === 'emails.registration-reminder-1');
    expect($user->fresh()->registration_reminder_1_sent_at)->not->toBeNull();

    // At Day 7: Email 2 sent once
    $this->travel(6)->days();
    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();
    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();

    Mail::assertSent(UnpaidRegistrationReminderMail::class, 2);
    Mail::assertSent(UnpaidRegistrationReminderMail::class, fn ($m) => $m->hasTo($user->email) && $m->viewName === 'emails.registration-reminder-2');
    expect($user->fresh()->registration_reminder_2_sent_at)->not->toBeNull();

    // At Day 13: Email 3 (final 24h warning) sent once
    $this->travel(6)->days();
    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();
    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();

    Mail::assertSent(UnpaidRegistrationReminderMail::class, 3);
    Mail::assertSent(UnpaidRegistrationReminderMail::class, fn ($m) => $m->hasTo($user->email) && $m->viewName === 'emails.registration-reminder-3');
    expect(User::find($user->id))->not->toBeNull();

    // At Day 14 (24h after Email 3): Account deleted
    $this->travel(25)->hours();
    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();

    expect(User::find($user->id))->toBeNull();
});

test('admins and paid members are never emailed or deleted', function () {
    Mail::fake();

    $plan = Plan::create([
        'name' => 'Professional',
        'slug' => 'professional-lifecycle',
        'price_monthly' => 5000,
    ]);

    $admin = User::factory()->create([
        'role' => UserRole::Admin,
        'plan_id' => null,
        'created_at' => now()->subDays(20),
    ]);

    $paidMember = User::factory()->create([
        'role' => UserRole::Member,
        'plan_id' => $plan->id,
        'plan_subscribed_at' => now()->subDays(19),
        'created_at' => now()->subDays(20),
    ]);

    $this->artisan('users:process-unpaid-registrations')->assertSuccessful();

    Mail::assertNothingSent();
    expect(User::find($admin->id))->not->toBeNull();
    expect(User::find($paidMember->id))->not->toBeNull();
});
